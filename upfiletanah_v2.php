<?php require_once __DIR__ . '/env.php';
// Spout 3 emits PHP 8.1+ return-type deprecations; keep them out of the AJAX response (still logged).
error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
ini_set('display_errors', '0');
require 'vendor/autoload.php';

use Box\Spout\Reader\Common\Creator\ReaderEntityFactory;
use Office365\Runtime\Auth\UserCredentials;
use Office365\SharePoint\ClientContext;
use Office365\SharePoint\File;
use Office365\SharePoint\Folder;

include "assets/func.php";
global $conn_sql_amecs_trans;
session_start();
$username=$_SESSION['userid'];
//$sessfile=session_id();
//$sessfile=bin2hex(random_bytes(16));
//$userCC="ID01001710";
$userCC = $_SESSION["usercc"];
$userCC_Class=1;
$userPC=substr($userCC, 0, 7);
//$userPC="-";
$userEC=substr($userCC, 0, 4);

// Credentials and paths

$doc_folder="P:/ATTACHMENT/DA";
$doc_folderx="\\\\INT-APPS02\\ATTACHMENT\\DA";

$user = env('SHARE_USER');
$pass = env('SHARE_PASS');
$networkShare = "\\\\int-nas01\\Document Archive";
// $networkShare = "\\\\IntilandSBYNAS\Document Archive";
$mapCmd = 'net use Z: "' . $networkShare . '" /user:' . $user . ' "' . $pass . '"';
exec($mapCmd, $mapOutput, $mapResult);

	function numToB26($num)
	{
		//$num++; // Uncomment to use "Excel"-mapping, e.g. 1=A instead of 0=A
		$b26 = '';
		do {
			$val = ($num % 26) ?: 26;
			$num = ($num - $val) / 26;
			$b26 = chr($val + 64).($b26 ?: '');
		} while (0 < $num);
		return $b26;
	}

	// Header sudah ada di Trx_Land_Header: timpa kolom yang berbeda dengan nilai baru dari Excel
	// (lewat Template_Upload_Header). Nilai kosong / '-' tidak menimpa data lama. Master (ST_*) tidak
	// disentuh - SLI yang tidak ada di master sudah ditolak oleh validasi checkSLI sebelum sampai sini.
	// Tiap kolom yang berubah dicatat sebagai baris baru di Trx_DA_Audit_Trail.
	// Return array [kolom => [lama, baru]]; throw Exception bila gagal.
	function updateLandHeaderFromTmp($rowtmp, $idfolder, $username, $userEC, $userPC, $userCC){
		global $conn_sql_amecs_trans, $app_name;
		$conn=$conn_sql_amecs_trans;
		$stcur=$conn->prepare("select * from dbo.Trx_Land_Header where Doc_Type='TNH' and Land_Folder=?");
		$stcur->execute(array($idfolder));
		$cur=$stcur->fetch(PDO::FETCH_ASSOC);
		if(!$cur){
			return array();
		}
		$cols=array_keys($cur);
		// Posisi kolom mengikuti insert Trx_Land_Header di bawah; pastikan struktur tabel belum berubah.
		if(count($cols)<49 || $cols[1]!=='Land_Folder' || $cols[19]!=='Land_SLI' || $cols[21]!=='Land_Street' || $cols[23]!=='Land_Desa'){
			throw new Exception('Struktur Trx_Land_Header tidak sesuai urutan upload, update header dibatalkan');
		}
		// posisi kolom Trx_Land_Header => kolom Template_Upload_Header
		$map=array(8=>'Tmp_Doc_Group',9=>'Tmp_Doc_Group_Name',10=>'Tmp_DIN',11=>'Tmp_EC_Loc',12=>'Tmp_PC_Loc',13=>'Tmp_Desc',
			14=>'Tmp_Loc_File',15=>'Tmp_Floor_File',16=>'Tmp_Cabinet_File',17=>'Tmp_Drawer_File',18=>'Tmp_Folder_No_File',19=>'Tmp_SLI',
			21=>'Tmp_Street',23=>'Tmp_Desa',24=>'Tmp_Kec',25=>'Tmp_Kel',26=>'Tmp_City_Kab',27=>'Tmp_City_Kab_Name',28=>'Tmp_RT',
			29=>'Tmp_RW',30=>'Tmp_Province',31=>'Tmp_Blok',32=>'Tmp_Area',33=>'Tmp_Field_Map_No',34=>'Tmp_PIC_Owner',
			36=>'Tmp_Issued_Date',37=>'Tmp_Expired_Date',41=>'Tmp_Level',43=>'Tmp_Folder_Ref',44=>'Tmp_Class',45=>'Tmp_Group',
			46=>'Tmp_Model',47=>'Tmp_Loc_Doc',48=>'Tmp_Doc_No_DKM');
		$changes=array();
		foreach($map as $i=>$tcol){
			$new=isset($rowtmp[$tcol]) ? trim((string)$rowtmp[$tcol]) : '';
			$new=preg_replace('/[\x00-\x1F\x7F\xA0]/u','',$new);
			$old=($cur[$cols[$i]]===null) ? '' : trim((string)$cur[$cols[$i]]);
			if($i===36 || $i===37){
				$new=substr($new,0,10);
				$old=substr($old,0,10);
				if($new==='1900-01-01'){
					$new='';
				}
			}
			if($i===32){
				if((float)$new==0){
					$new='';
				}
				$same=((float)$new==(float)$old);
			}
			else{
				$same=($new===$old);
			}
			if($new==='' || $new==='-' || $same){
				continue;
			}
			$changes[$cols[$i]]=array($old,$new);
		}
		if(empty($changes)){
			return $changes;
		}
		$set=array();
		$params=array();
		foreach($changes as $c=>$v){
			$set[]="[".$c."]=?";
			$params[]=$v[1];
		}
		$set[]="UU=?";
		$params[]=$username;
		$set[]="DTU=GETDATE()";
		$params[]=$idfolder;
		$stupd=$conn->prepare("update dbo.Trx_Land_Header set ".implode(',',$set)." where Doc_Type='TNH' and Land_Folder=?");
		$stupd->execute($params);

		// AUDIT TRAIL: satu baris baru per kolom yang berubah
		$atCols=array();
		foreach($conn->query("SELECT COLUMN_NAME,CHARACTER_MAXIMUM_LENGTH FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Trx_DA_Audit_Trail'")->fetchAll(PDO::FETCH_ASSOC) as $r){
			$atCols[$r['COLUMN_NAME']]=(int)$r['CHARACTER_MAXIMUM_LENGTH'];
		}
		$stseq=$conn->prepare("SELECT ISNULL(MAX(AT_Seqn),0) FROM dbo.Trx_DA_Audit_Trail WHERE Doc_Type='TNH' AND Flow_Type='DOC' AND Doc_Code=?");
		$stseq->execute(array($idfolder));
		$seqn=(int)$stseq->fetchColumn();
		if(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
			$AT_Host=$_SERVER['HTTP_X_FORWARDED_FOR'];
		}
		else if(!empty($_SERVER['REMOTE_ADDR'])){
			$AT_Host=$_SERVER['REMOTE_ADDR'];
		}
		else{
			$AT_Host=gethostbyname(gethostname());
		}
		foreach($changes as $c=>$v){
			$seqn++;
			$desc="Upload Update ".$c.": '".$v[0]."' -> '".$v[1]."'";
			if(isset($atCols['AT_Desc']) && $atCols['AT_Desc']>0 && strlen($desc)>$atCols['AT_Desc']){
				$desc=substr($desc,0,$atCols['AT_Desc']);
			}
			$atvalues=array('Doc_Type'=>'TNH','Flow_Type'=>'DOC','Doc_Code'=>$idfolder,'AT_Seqn'=>$seqn,'EC_Data'=>$userEC,'PC_Data'=>$userPC,'CC_Data'=>$userCC,'Class_CC_Data'=>'1','Land_Loc'=>'JKT01','Land_EC_Loc'=>$rowtmp['Tmp_EC_Loc'],'Land_PC_Loc'=>$rowtmp['Tmp_PC_Loc'],'AT_User'=>$username,'AT_DB_Name'=>isset($app_name)?$app_name:'','AT_Table_Name'=>'Trx_Land_Header','AT_Host'=>$AT_Host,'AT_Desc'=>$desc,'AT_Action'=>'U','Sts_Record'=>'A','UE'=>$username,'UU'=>$username);
			$names=array();
			$marks=array();
			$atparams=array();
			foreach($atvalues as $cn=>$cv){
				if(isset($atCols[$cn])){
					$names[]=$cn;
					$marks[]='?';
					$atparams[]=$cv;
				}
			}
			foreach(array('AT_Date','DTE','DTU') as $cn){
				if(isset($atCols[$cn])){
					$names[]=$cn;
					$marks[]='GETDATE()';
				}
			}
			$conn->prepare("INSERT INTO [dbo].[Trx_DA_Audit_Trail] (".implode(',',$names).") VALUES (".implode(',',$marks).")")->execute($atparams);
		}
		return $changes;
	}

	// Catat error validasi satu baris/cell dari sheet Data Pendukung ke Template_Log_Error
	// dan ke $detailList, supaya error apapun selalu muncul di table-error - bukan cuma
	// dihitung ke $numerror lalu hilang begitu saja saat report akhir dibangun.
	function logDPRowError($idfolder, $dgroupx, $dtypex, $groupcode, $detailcode, $rownum, $cellnum, $errordesc, $user, $fileseqn, $xlsfile){
		global $detailList;
		$safeErrordesc = str_replace("'", "''", $errordesc);
		$sqllogerr="INSERT INTO dbo.Template_Log_Error values ('TNH', '".$xlsfile."', $fileseqn, 'Data Pendukung','".$rownum."','".$cellnum."', GETDATE(), '".$idfolder."', 'DOC', '".$groupcode."','".$detailcode."', '".$safeErrordesc."', 'D', 'A', '$user', GETDATE(), '$user', GETDATE())";
		runSQL_srv_amecs_trans($sqllogerr);
		$detailList[]=array(
			'folder' => $idfolder,
			'type' => 'Detail',
			'group' => $dgroupx.($dtypex!=='' ? ' / '.$dtypex : ''),
			'file' => '-',
			'status' => 'Gagal',
			'error' => $errordesc.' (Cell '.$cellnum.')'
		);
	}

	if($_FILES){
		$targetDir = "uploads/";
		//$targetDir = "P:\\\\Template\\";
		$targetFile = $targetDir . basename($_FILES["file"]["name"]);
		if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
			echo "The file ". basename( $_FILES["file"]["name"]). " has been uploaded.";
		} {
			echo "Sorry, there was an error uploading your file.";
		}
	}
	if(isset($_POST['filename'])){
		// $username = env('SP_USER');
		// $password = env('SP_PASS');
		// $credentials = new UserCredentials($username, $password);
		//$path = "uploads/Data Center Migration Template.xlsx";
		$xlsfile=$_POST['filename'];
		$sessfile=$_POST['prfile'];
		$path = "uploads/".$_POST['filename'];
		// open the file						
		$reader = ReaderEntityFactory::createXLSXReader();
		$reader->open($path);
		$data=array();
		$arrfolder=array();
		$arr_content=array();
		$colketmaster=array();
		$collinkpath = 0;
		$arrcompare=array(array());
		$ref=array(array());
		$filename=array(array());
		$log="";
		$logcell="";
		$llog="";
		$headerSqlByFolder=array();
		$tmpName=array();
		$da_loc='JKT01';
		// $da_loc='SBY01';
		$fileseqn="";
		$filesWrittenThisRun=array();
		$totalExcelFileRows=0;
		// Bersihkan sisa staging (Template_Upload_Header/Detail/Detail_Bridge) milik user & tanggal
		// yang sama sebelum mulai, supaya hitungan Excel vs staging table pada run ini akurat.
		foreach(array('Template_Upload_Detail_Bridge','Template_Upload_Detail','Template_Upload_Header') as $cleanupTbl){
			try{
				runSQL_srv_amecs("DELETE FROM dbo.".$cleanupTbl." WHERE UE='".$user."' AND CONVERT(date,DTE)=CONVERT(date,GETDATE())");
			}
			catch(Exception $e){
				file_put_contents("uploads/cleanup_error.txt", "[".$cleanupTbl."] ".$e->getMessage()."\n", FILE_APPEND | LOCK_EX);
			}
		}
			dbconnect_sql_amecs_trans();
		$conn_sql_amecs_trans->beginTransaction();
			try {
		// check template is Data Tanah
		foreach ($reader->getSheetIterator() as $sheet) {
			//$sheetName[]=$sheet->getName();
			array_push($tmpName,$sheet->getName());
		}
		if (in_array("Data Tanah", $tmpName)){
		
			$skippedfolder=array();
			$headerUpdateLog=array();
			$difffolder=array();
			$listfolder=array();
			$detailList=array();
			$errordate=0;
			$errornum=0;
			$errortext=0;
			$errorfile=0;
			$errorsli=0;
			$errorPT=0;
			$errorPC=0;
			$errorprovince=0;
			$errorcitykab=0;
			$errorkecamatan=0;
			$errorkelurahan=0;
			$errormandatory=0;
			$errorDPHeader=0;
			$errorDPDetail=0;
			$errorDPColumn=0;
			$errordef=array();
			$errordp=array();
			foreach ($reader->getSheetIterator() as $sheet) {
				if($sheet->getName()=="Data Tanah"){
					$ii=0;
					$rowsi=iterator_to_array($sheet->getRowIterator(), false);
					$jm=count($rowsi)-1;
					$sqlins="";
					$numerror=0;
					//$skippedfolder=array();

					// PRE-VALIDATION: cek ID Folder (Land_Folder) duplikat di sheet Data Tanah
					// sebelum diproses. Duplikat menyebabkan flag error per-folder tertimpa oleh
					// baris berikutnya untuk folder yang sama, sehingga kegagalan validasi jadi
					// tidak terlihat di laporan padahal counter error global tetap membatalkan
					// seluruh transaksi. Cek ini menghentikan proses lebih awal dan menampilkan
					// folder duplikat secara eksplisit di table-error.
					$folderRowMapChk=array();
					$iiChk=0;
					foreach ($rowsi as $rowChk) {
						$iiChk++;
						if($iiChk==1){
							continue;
						}
						$cellsChkRaw=$rowChk->getCells();
						$cellsChk = is_array($cellsChkRaw) ? $cellsChkRaw : iterator_to_array($cellsChkRaw, false);
						$firstValChk = strtoupper(trim(str_replace(array("\r","\n"), ' ', (string)($cellsChk[0]->getValue() ?? ''))));
						$secondValChk = strtoupper(trim(str_replace(array("\r","\n"), ' ', (string)($cellsChk[1]->getValue() ?? ''))));
						if((strpos($firstValChk, 'ID') === 0) && (strpos($secondValChk, 'NO. DIN') !== false)){
							continue; // baris header yang berulang, bukan data
						}
						$folderIdChk = trim((string)($cellsChk[0]->getValue() ?? ''));
						if($folderIdChk===''){
							continue;
						}
						$folderRowMapChk[$folderIdChk][] = $iiChk;
					}
					$duplicateFoldersChk=array();
					foreach($folderRowMapChk as $fidChk=>$rowsFoundChk){
						if(count($rowsFoundChk)>1){
							$duplicateFoldersChk[]=array(
								'folder' => $fidChk,
								'rows' => $rowsFoundChk
							);
						}
					}
					if(count($duplicateFoldersChk)>0){
						$folderDetailDup=array();
						$detailListDup=array();
						foreach($duplicateFoldersChk as $dupItemChk){
							$errMsgChk='ID Folder duplikat di sheet Data Tanah pada baris: '.implode(', ',$dupItemChk['rows']);
							$folderDetailDup[]=array(
								'folder' => $dupItemChk['folder'],
								'status' => 'Gagal',
								'file_success' => 0,
								'file_failed' => 0,
								'error' => $errMsgChk,
								'headerError' => $errMsgChk,
								'detailError' => ''
							);
							$detailListDup[]=array(
								'folder' => $dupItemChk['folder'],
								'type' => 'Header',
								'group' => '-',
								'file' => '-',
								'status' => 'Gagal',
								'error' => $errMsgChk
							);
						}
						$arr_content['percent'] = 100;
						$arr_content['message'] = "Upload dibatalkan - ditemukan ID Folder duplikat di sheet Data Tanah, semua perubahan telah di-rollback.<br>";
						$arr_content['summary']=array(
							'total_folder' => count($rowsi)-1,
							'total_processed' => 0,
							'total_skipped' => 0,
							'total_error_folder' => count($duplicateFoldersChk),
							'total_file_success' => 0,
							'total_file_failed' => 0,
							'folders' => $folderDetailDup,
							'details' => $detailListDup,
							'total_duplicate_folder' => count($duplicateFoldersChk),
							'duplicates' => $folderDetailDup
						);
						file_put_contents("uploads/" . $sessfile . ".txt", json_encode($arr_content));
						if($conn_sql_amecs_trans->inTransaction()){
							$conn_sql_amecs_trans->rollBack();
						}
						dbclose_sql_amecs_trans();
						$reader->close();
						echo $log;
						return;
					}

					foreach ($rowsi as $row) {
						$ii++;
						$yy=0;					
						
						if($ii==1){
							$coldescdt=array();
							foreach ($row->getCells() as $cell) {
								$yy++;
								$data[$ii][$yy]=$cell->getValue();
								$coldescdt[$yy]=$data[$ii][$yy];
								if(strstr($data[$ii][$yy], "Link")){
									$collinkpath = $yy;
								}
								else if(strstr($data[$ii][$yy], "Dokumen")){
									$colorigdoc = $yy;
								}
							}
						}
						else if($ii>=2){
							$rowCellsRaw = $row->getCells();
							$rowCells = is_array($rowCellsRaw) ? $rowCellsRaw : iterator_to_array($rowCellsRaw, false);
							$firstCellVal = strtoupper(trim(str_replace(array("\r", "\n"), ' ', (string)($rowCells[0]->getValue() ?? ''))));
							$secondCellVal = strtoupper(trim(str_replace(array("\r", "\n"), ' ', (string)($rowCells[1]->getValue() ?? ''))));
							if((strpos($firstCellVal, 'ID') === 0) && (strpos($secondCellVal, 'NO. DIN') !== false)){
								$coldescdt=array();
								$yy=0;
								foreach ($rowCells as $cell) {
									$yy++;
									$data[$ii][$yy]=$cell->getValue();
									$coldescdt[$yy]=$data[$ii][$yy];
									if(strstr($data[$ii][$yy], "Link")){
										$collinkpath = $yy;
									}
									else if(strstr($data[$ii][$yy], "Dokumen")){
										$colorigdoc = $yy;
									}
								}
								continue;
							}
							/*Excel Column : 1. ID 2. No. DIN 3. No. Peta Bidang 4. No Dokumen 5. No. SLI 6. Lokasi Dokumen 7. Tanggal Terbit 8. Tanggal Masa Berlaku Habis
							9. PT. 10. Proyek 11. Provinsi 12. Kota/Kabupaten 13. Kota/Kabupaten Name 14. Kecamatan 15. Desa 16. Kelurahan 17. Blok 18. Luas (m²) 19. Induk */
							/*DB Column : 1. Doc_Type 2. Tmp_Folder 3. Tmp_DIN 4. Tmp_Field_Map_No 5. Tmp_Doc_No 6. Tmp_SLI 7. Tmp_Loc_Doc 8. Tmp_Issued_Date 9. Tmp_Expired_Date
							10. Tmp_EC_Loc 11. Tmp_PC_Loc 12. Tmp_EC_Owner 13. Tmp_PC_Owner 14. Tmp_Province 15. Tmp_City_Kab 16. Tmp_City_Kab_Name 17. Tmp_Kec 18. Tmp_Desa
							19. Tmp_Kel 20. Tmp_RT 21. Tmp_RW 22. Tmp_Blok 23. Tmp_Area 24. Tmp_Desc 25. Tmp_Loc_File 26. Tmp_Floor_File 27. Tmp_Board_File 28. Tmp_Rack_File
							29. Tmp_Folder_No_File 30. Tmp_Street 31. Tmp_Doc_Type 32. Tmp_Folder_Ref 33. Tmp_PIC_Owner 34. Tmp_Cat 35. Tmp_Level 36. Tmp_Class 37. Tmp_Group
							38. Tmp_Model 39. Sts_Record 40. UE 41. DTE 42. UU 43. DTU */
							$sql="insert into dbo.Template_Upload_Header values('TNH',";
							$sqlins.="insert into dbo.Template_Upload_Header values('TNH',";
							foreach ($rowCells as $cell) {
								$yy++;
								$xx=$ii+1;
								$data[$ii][$yy]=$cell->getValue();
								if($yy==1){
									$arrfolder[$data[$ii][$yy]]=array();
									//$ss="'".$data[$ii][$yy]."','DOC',";//without '$userEC','$userPC','$userCC','$userCC_Class'
									$ss="'".$data[$ii][$yy]."','$userEC','$userPC','$userCC','$userCC_Class','DOC',";
									$stemp='';
									$stemp1='';
									$stemp2='';
									$idfolder=$data[$ii][$yy];
									$arrfolder[$idfolder]['allow_dash_desa']=0;
									$newDir = $idfolder = $data[$ii][$yy];
									array_push($listfolder,$data[$ii][$yy]);
								}
								else if($yy==2){
									$ss="'".$data[$ii][$yy]."',";
									$nodin=$data[$ii][$yy];
								}
								else if($yy==3){
									if($data[$ii][$yy]<>''){
										$ss="'".$data[$ii][$yy]."',";
										$nopetabidang=$data[$ii][$yy];
									}
									else{
										$ss="'-',";
										$nopetabidang='-';
									}
								}
								else if($yy==4){
									$ss="'001','Tanah','".$data[$ii][$yy]."',";
									$docno=$data[$ii][$yy];
								}
								else if($yy==5){
									$SLI=strtoupper($data[$ii][$yy]);
									if($SLI<>'-'){
										$floorsli = substr($SLI, 0, 2);
										$cabinetsli = substr($SLI, 2, 3);
										$drawersli = substr($SLI, 5, 1);
										$foldersli = substr($SLI, 6, 3);
										if(checkSLI($floorsli,$cabinetsli,$drawersli,$foldersli)=="OK"){
											$errordef[$idfolder]['errorsli']=0;
										}
										else{
											$errordef[$idfolder]['errorsli']=1;
											$errordef[$idfolder]['cellnumsli']=numToB26($yy).$xx;
											$numerror++;
										}
									}
									else{
										$floorsli = $SLI;
										$cabinetsli = $SLI;
										$drawersli = $SLI;
										$foldersli = $SLI;
										$errordef[$idfolder]['errorsli']=0;
									}
									$ss="'".$SLI."',";									
								}else if($yy==6){
									$ss="'".$data[$ii][$yy]."',";
									$docloc=$data[$ii][$yy];

								}else if($yy==7){
									$ss="";
								}

								// INI YANG HARUS DIUBAH DATETIME
								else if(($yy==8) || ($yy==9)){
									if ($data[$ii][$yy] instanceof DateTime){
										if($yy==8){
											$ss="'".$data[$ii][$yy]->format('Y-m-d H:i:s')."','-',";
											$errordef[$idfolder]['errordate']=0;
											$tglterbit=$data[$ii][$yy]->format('Y-m-d H:i:s');
										}
										else if($yy==9){
											$ss="'".$data[$ii][$yy]->format('Y-m-d H:i:s')."',";
											$errordef[$idfolder]['errordate']=0;
											$tglmsber=$data[$ii][$yy]->format('Y-m-d H:i:s');
										}
									}
									else{	
										$value = $data[$ii][$yy];
										$value = trim($value);
										$value = preg_replace('/[\x00-\x1F\x7F\xA0]/u', '', $value);								
										if(($value === '-' OR $value === '' OR $value === ' ')){											
											if($yy==8){
												$ss="NULL,'-',";
												$tglterbit='1900-01-01 00:00:00';
												// if(isset($arrfolder[$idfolder]['logcell'])){
												// 	$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
												// }
												// else{
												// 	$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
												// }
											}
											if($yy==9){
												$ss="NULL,";
												$tglmsber='1900-01-01 00:00:00';
												// if(isset($arrfolder[$idfolder]['logcell'])){
												// 	$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
												// }
												// else{
												// 	$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
												// }
											}
											// $ss = "NULL, ". "'". $data[$ii][$yy] ."', ";
											// $tglterbit='1900-01-01 00:00:00';
											// $errordate++;
											// $errordef[$idfolder]['errordate']=1;
											// $errordef[$idfolder]['cellnumdate']=numToB26($yy).$xx;
											// $numerror++;
											$errordef[$idfolder]['errordate']=0;
										}
										else{
											if($yy==8){
												$ss="NULL,'-',";
												//$tglterbit='01/01/1900'->format('Y-m-d H:i:s');
												$tglterbit='1900-01-01 00:00:00';
											}
											else if($yy==9){
												$ss="NULL,";
												//$tglmsber='01/01/1900'->format('Y-m-d H:i:s');
												$tglmsber='1900-01-01 00:00:00';
											}
											$errordef[$idfolder]['errordate']=0;
										}
									}
								}
								// INI YANG HARUS DIUBAH DATETIME
								else{
									if($data[$ii][$yy]<>''){
										if ($data[$ii][$yy] instanceof DateTime){
											if(isset($arrfolder[$idfolder]['logcell'])){
												$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' adalah datetime, seharusnya format text sesuai ketentuan.<br>';
											}
											else{
												$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' adalah datetime, seharusnya format text sesuai ketentuan.<br>';
											}
											$ss="'-',";
											$errortext++;
											$errordef[$idfolder]['errortext']=1;
											$errordef[$idfolder]['cellnumtext']=numToB26($yy).$xx;
											$numerror++;
										}
										else{
											$errordef[$idfolder]['errortext']=0;
											if($yy==10){
												if(get_EC(trim($data[$ii][$yy]))==''){
													$errorPT++;
													$errordef[$idfolder]['errorPT']=1;
													$errordef[$idfolder]['cellnumPT']=numToB26($yy).$xx;
													if(isset($arrfolder[$idfolder]['logcell'])){
														$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data PT tidak ditemukan<br>';
													}
													else{
														$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data PT tidak ditemukan<br>';
													}
													//$ss="'-',";
													$kodePT='-';												
												}
												else{
													$kodePT=get_EC(trim($data[$ii][$yy]));
													//$ss="'".$kodePT."',";
													//$t1="'".$namaPT."',";
													$errordef[$idfolder]['errorPT']=0;
												}
												$ss="'".$kodePT."',";
												$t1="'".$kodePT."',";
											}
											else if($yy==11){
												/* $namaPC=get_PC(trim($data[$ii][$yy]));
												$ss="'".$namaPC."',";
												$t2="'".$namaPC."',"; */
												$namaPC=get_PC(trim($data[$ii][$yy]));
												// echo "<br>GET PC : ".$namaPC."<br>";
												if($data[$ii][$yy]=='-'){
													$kodePC='-';
													if(!isset($errordef[$idfolder]['errorPC']) || $errordef[$idfolder]['errorPC']<1){
														$errordef[$idfolder]['errorPC']=0;
													}
												}
												else{
													if(get_PC(trim($data[$ii][$yy]))==''){
														$errorPC++;
														$errordef[$idfolder]['errorPC']=1;
														$errordef[$idfolder]['cellnumPC']=numToB26($yy).$xx;
														$numerror++;
														// echo "kesini error PC<br>";
														if(isset($arrfolder[$idfolder]['logcell'])){
															$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Proyek tidak ditemukan<br>';
														}
														else{
															$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Proyek tidak ditemukan<br>';
														}
														//$ss="'-',";
														$kodePC='-';
													}
													else{
														$kodePC=get_PC(trim($data[$ii][$yy]));
														if(!isset($errordef[$idfolder]['errorPC']) || $errordef[$idfolder]['errorPC']<1){
															$errordef[$idfolder]['errorPC']=0;
														}
													}
												}
												$ss="'".$kodePC."',";
												$t2="'".$kodePC."',";
											}
											else if($yy==12){
												//$ss=$t1.$t2."'".$data[$ii][$yy]."',"; //old - kolom EC_Owner,PC_Owner blm geser
												$ss="'".$data[$ii][$yy]."',"; //new kolom EC_Owner,PC_Owner geser depan
												$province=trim($data[$ii][$yy]);
												// echo "PROVINSI : ".$province."<br>";
												if(checkProvince($province)==0){
													$errorprovince++;
													$errordef[$idfolder]['errorprovince']=1;
													$errordef[$idfolder]['cellnumprovince']=numToB26($yy).$xx;
													$numerror++;
													// echo "error provinsi<br>";
													if(isset($arrfolder[$idfolder]['logcell'])){
														$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Provinsi tidak ditemukan<br>';
													}
													else{
														$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Provinsi tidak ditemukan<br>';
													}
												}
												else{
													// echo "kesini benar <br>";
													$errordef[$idfolder]['errorprovince']=0;
												}
											}
											else if($yy==13){
												$ss="'".$data[$ii][$yy]."',";
											}
											else if($yy==14){
												//$ss="'Kot','".$data[$ii][$yy]."',";
												$ss="'".$data[$ii][$yy]."',";
												$citykab=trim($data[$ii][13]);
												$citykabname=trim($data[$ii][$yy]);
												if(checkCityKab($province,$citykab,$citykabname)==0){
													$errorcitykab++;
													$errordef[$idfolder]['errorcitykab']=1;
													$errordef[$idfolder]['cellnumcitykab']=numToB26($yy).$xx;
													$numerror++;
													// echo "error Kecamatan $citykabname<br>";
													if(isset($arrfolder[$idfolder]['logcell'])){
														$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Kota/Kabupaten tidak ditemukan<br>';
													}
													else{
														$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Kota/Kabupaten tidak ditemukan<br>';
													}
												}
												else{
													$errordef[$idfolder]['errorcitykab']=0;
												}
											}
											else if($yy==15){
												$kecamatanRaw=trim((string)$data[$ii][$yy]);
												$kecamatanRaw=preg_replace('/[\x00-\x1F\x7F\xA0]/u', '', $kecamatanRaw);
												$isPlaceholderKecamatan = ($kecamatanRaw==='' || $kecamatanRaw==='-' || $kecamatanRaw==='–' || $kecamatanRaw==='—');
												$kecamatan=($isPlaceholderKecamatan ? '-' : $kecamatanRaw);
												//$ss="'Kot','".$data[$ii][$yy]."',";
												$ss="'".str_replace("'", "''", $kecamatan)."',";
												if($isPlaceholderKecamatan){
													$errordef[$idfolder]['errorkecamatan']=0;
												}
												else if(checkKecamatan($province,$citykab,$citykabname,$kecamatan)==0){
													$errorkecamatan++;
													$errordef[$idfolder]['errorkecamatan']=1;
													$errordef[$idfolder]['cellnumkecamatan']=numToB26($yy).$xx;
													$numerror++;
													// echo "error Kecamatan $kecamatan<br>";
													if(isset($arrfolder[$idfolder]['logcell'])){
														$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Kecamatan tidak ditemukan<br>';
													}
													else{
														$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Kecamatan tidak ditemukan<br>';
													}
												}
												else{
													$errordef[$idfolder]['errorkecamatan']=0;
												}
											}
											// INI YANG HARUS
											else if($yy==16){//Desa
												$desaRaw=trim((string)$data[$ii][$yy]);
												$desaRaw=preg_replace('/[\x00-\x1F\x7F\xA0]/u', '', $desaRaw);
												$isPlaceholderDesa = ($desaRaw==='' || $desaRaw==='-' || $desaRaw==='–' || $desaRaw==='—');
												//$ss="'Kot','".$data[$ii][$yy]."',";
												$ss=($isPlaceholderDesa ? "'-'," : "'".str_replace("'", "''", $desaRaw)."',");
												$kelurahan=$desaRaw;
											$kelurahan=preg_replace('/[\x00-\x1F\x7F\xA0]/u', '', $kelurahan);
											$isPlaceholderKelurahan = ($kelurahan==='' || $kelurahan==='-' || $kelurahan==='–' || $kelurahan==='—');
											// echo "ss : $ss <br>";
											// echo "kelurahan : $kelurahan <br>";
											    $kelurahanResult = checkQueryKelurahan($province,$citykab,$citykabname,$kecamatan,$kelurahan);
											// For debugging, show the result
											//  echo "Query checkDesa for $kelurahan: <br><pre>$kelurahanResult</pre><br>";

											// BYPASS
											// $kelurahanResult = checkKelurahan($province, $citykab, $citykabname, $kecamatan, $kelurahan);
											// if (
											// 	is_null($kelurahanResult) ||
											// 	$kelurahanResult === false ||
											// 	$kelurahanResult === '' ||
											// 	(is_string($kelurahanResult) && trim($kelurahanResult) === '')
											// ) {
											// 	// Validation: checkKelurahan returned null, undefined, or blank
											// 	$errorkelurahan++;
											// 	$errordef[$idfolder]['errorkelurahan'] = 1;
											// 	$errordef[$idfolder]['cellnumkelurahan'] = numToB26($yy) . $xx;
											// 	$numerror++;
											// 	if (isset($arrfolder[$idfolder]['logcell'])) {
											// 		$arrfolder[$idfolder]['logcell'] .= 'Kolom ' . $coldescdt[$yy] . ' - Cell ' . numToB26($yy) . $xx . ' : Data Kelurahan/Desa tidak ditemukan<br>';
											// 	} else {
											// 		$arrfolder[$idfolder]['logcell'] = 'Kolom ' . $coldescdt[$yy] . ' - Cell ' . numToB26($yy) . $xx . ' : Data Kelurahan/Desa tidak ditemukan<br>';
											// 	}
											// } else {
											// 	$errordef[$idfolder]['errorkelurahan'] = 0;
											// }
											// BYPASS

											if($isPlaceholderKelurahan){
												$arrfolder[$idfolder]['allow_dash_desa']=1;
												$errordef[$idfolder]['errorkelurahan']=0;
											}
											else if(checkKelurahan($province,$citykab,$citykabname,$kecamatan,$kelurahan)==0){
												$errorkelurahan++;
												$errordef[$idfolder]['errorkelurahan']=1;
												$errordef[$idfolder]['cellnumkelurahan']=numToB26($yy).$xx;
												$numerror++;
												// $arrfolder[$idfolder]['logcell']='';
												// echo "Query checkDesa for $kelurahan: <br><pre>$kelurahanResult</pre><br>";
												// echo "error Desa = 1 <br>";
												// echo "error Desa $kelurahan<br>";
												// echo "error Desa++ $errorkelurahan<br>";
												// echo 'Kesini '.numToB26($yy).$xx.'<br>';
												// echo "ini arr " . ($arrfolder[$idfolder]['logcell'] ?? '') . "<br>";
												if(isset($arrfolder[$idfolder]['logcell'])){
													// $arrfolder[$idfolder]['logcell']= '';
													$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Kelurahan/Desa tidak ditemukan<br>';
												}
												else{
													// $arrfolder[$idfolder]['logcell'] = '';
													$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Kelurahan/Desa tidak ditemukan<br>';
												}
													
												// $arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Kelurahan/Desa tidak ditemukan<br>';
											}
											else{
												$errordef[$idfolder]['errorkelurahan']=0;
												// echo "error Desa = 0 <br>";
											}
											}
											// INI YANG HARUS DIUBAH DATETIME
											else if($yy==17){//kelurahan
												/*if($data[$ii][$yy]<>''){
													$ss="'".$data[$ii][$yy]."','-','-',";
												}
												else{
													$ss="'-','-','-',";
												}*/
												$kelurahanRaw=trim((string)$data[$ii][$yy]);
												$kelurahanRaw=preg_replace('/[\x00-\x1F\x7F\xA0]/u', '', $kelurahanRaw);
												$isPlaceholderKelurahanQ = ($kelurahanRaw==='' || $kelurahanRaw==='-' || $kelurahanRaw==='–' || $kelurahanRaw==='—');
												$kelurahan=($isPlaceholderKelurahanQ ? '-' : $kelurahanRaw);
												if($data[$ii][15]<>''){
													// echo 'kesini data 15 tidak sama dengan null<br>';
													$ss="'".str_replace("'", "''", $kelurahan)."','-','-','-',";
												}
												else{
													//$ss="'-','-','-',";
													$ss="'".str_replace("'", "''", $kelurahan)."','".str_replace("'", "''", $kelurahan)."','-','".str_replace("'", "''", $kelurahan)."',";
												}
												//$ss="'".$data[$ii][$yy]."','-','-',";
												$kelurahanResult = checkQueryKelurahan($province,$citykab,$citykabname,$kecamatan,$kelurahan);
											// For debugging, show the result
											//  echo "Query checkKelurahan for $kelurahan: <br><pre>$kelurahanResult</pre><br>";
												if($isPlaceholderKelurahanQ){
													$errordef[$idfolder]['errorkelurahan']=0;
												}
												else if(checkKelurahan($province,$citykab,$citykabname,$kecamatan,$kelurahan)==0){
													$errorkelurahan++;
													$errordef[$idfolder]['errorkelurahan']=1;
													$errordef[$idfolder]['cellnumkelurahan']=numToB26($yy).$xx;
													$numerror++;
													// echo "error kelurahan = 1 <br>";
													if(isset($arrfolder[$idfolder]['logcell'])){
														$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Kelurahan/Desa tidak ditemukan<br>';
													}
													else{
														$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Kelurahan/Desa tidak ditemukan<br>';
													}
												}
												else{
													$errordef[$idfolder]['errorkelurahan']=0;
													// echo "error Kelurahan = 0 <br>";
												}
											}
											else if($yy==18){//BLOK
												$blokRaw=trim((string)$data[$ii][$yy]);
												$blokRaw=preg_replace('/[\x00-\x1F\x7F\xA0]/u', '', $blokRaw);
												$blok=($blokRaw==='' ? '-' : $blokRaw);
												$ss="'".str_replace("'", "''", $blok)."',";
											}
											else if($yy==19){//AREA (LUASAN)
												//$ss="'".$data[$ii][$yy]."',";
												$ss="'".$data[$ii][$yy]."',";
												$areawide=$data[$ii][$yy];
												if (is_string($data[$ii][$yy])){
													if(isset($arrfolder[$idfolder]['logcell'])){
														$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' adalah text, seharusnya format number sesuai ketentuan.<br>';
													}
													else{
														$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' adalah text, seharusnya format number sesuai ketentuan.<br>';
													}
													$errornum++;
													$errordef[$idfolder]['errornum']=1;
													$errordef[$idfolder]['cellnumnum']=numToB26($yy).$xx;
													$numerror++;
												}
												else{
													$errordef[$idfolder]['errornum']=0;
												}
											}
											else if($yy==20){//INDUK
												$ss='';
												if($data[$ii][$yy]=='N'){
													//$ss="'-','-','-','-','-',0,'-','PR','-','-','-','-','-','-','-','A','$user',GETDATE(),'$user',GETDATE()";
													//$ss="'-','-','-','-','-',0,'-','PR',";
													//$ss.="'-','-','-','-','-','-','-','".$provinceorig."','A','$user',GETDATE(),'$user',GETDATE()";
													// INI REMARKS
													$stemp1="'".$data[$ii][7]."','JKT01','".$floorsli."','".$cabinetsli."','".$drawersli."','".$foldersli."','-','PR','-','-','-','-','-','-','-','-','$xlsfile','A','$username',GETDATE(),'$username',GETDATE()";
													
												}
												else{
													//$ss="'-','-','-','-','-',0,'-','IN','-','-','-','-','-','-','-','A','$username',GETDATE(),'$username',GETDATE()";
													//$ss="'-','-','-','-','-',0,'-','IN',";
													//$ss.="'-','-','-','-','-','-','-','".$provinceorig."','A','$username',GETDATE(),'$username',GETDATE()";
													$stemp1="'".$data[$ii][7]."','JKT01','".$floorsli."','".$cabinetsli."','".$drawersli."','".$foldersli."','-','IN','-','-','-','-','-','-','-','-','$xlsfile','A','$username',GETDATE(),'$username',GETDATE()";
												}
												//$stemp1="'-','-','-','-','-','-','-','-','A','$user',GETDATE(),'$user',GETDATE()";
												$errordef[$idfolder]['errorprovinceasal']=0;
											}
											else if($yy==21){//PROVINSI ASAL
												$ss='';
												$provinceorig=$data[$ii][$yy];
												/* if($data[$ii][19]=='N'){
													//$ss="'-','-','-','-','-',0,'-','PR','-','-','-','-','-','-','-','A','$user',GETDATE(),'$user',GETDATE()";
													//$ss="'-','-','-','-','-',0,'-','PR',";
													//$ss.="'-','-','-','-','-','-','-','".$provinceorig."','A','$user',GETDATE(),'$user',GETDATE()";
													$stemp2="'-','JKT01','".$floorsli."','".$cabinetsli."','".$drawersli."','".$foldersli."','-','PR','-','-','-','-','-','-','-','".$provinceorig."','A','$user',GETDATE(),'$user',GETDATE()";
													
												}
												else{
													//$ss="'-','-','-','-','-',0,'-','IN','-','-','-','-','-','-','-','A','$user',GETDATE(),'$user',GETDATE()";
													//$ss="'-','-','-','-','-',0,'-','IN',";
													//$ss.="'-','-','-','-','-','-','-','".$provinceorig."','A','$user',GETDATE(),'$user',GETDATE()";
													$stemp2="'-','JKT01','".$floorsli."','".$cabinetsli."','".$drawersli."','".$foldersli."','-','IN','-','-','-','-','-','-','-','".$provinceorig."','A','$user',GETDATE(),'$user',GETDATE()";
												} */
												//$stemp2="'-','-','-','-','-','-','-','".$provinceorig."','A','$user',GETDATE(),'$user',GETDATE()";
												//$ss="'-','-','-','-','-','-','-','".$provinceorig."','A','$user',GETDATE(),'$user',GETDATE()";
												if($provinceorig<>'-'){
													if(checkProvince($provinceorig)==0){
														$errorprovince++;
														$errordef[$idfolder]['errorprovinceasal']=1;
														$errordef[$idfolder]['cellnumprovinceasal']=numToB26($yy).$xx;
														$numerror++;
														if(isset($arrfolder[$idfolder]['logcell'])){
															$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Provinsi Asal tidak ditemukan<br>';
														}
														else{
															$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Provinsi Asal tidak ditemukan<br>';
														}
														$provinceorig='-';
													}
													else{
														$errordef[$idfolder]['errorprovinceasal']=0;
													}
												}
												else{
													$provinceorig='-';
													$errordef[$idfolder]['errorprovinceasal']=0;
												}
												if($data[$ii][20]=='N'){
													//$ss="'-','-','-','-','-',0,'-','PR','-','-','-','-','-','-','-','A','$user',GETDATE(),'$user',GETDATE()";
													//$ss="'-','-','-','-','-',0,'-','PR',";
													//$ss.="'-','-','-','-','-','-','-','".$provinceorig."','A','$user',GETDATE(),'$user',GETDATE()";
													$stemp2="'-','JKT01','".$floorsli."','".$cabinetsli."','".$drawersli."','".$foldersli."','-','PR','-','-','-','-','-','-','-','".$provinceorig."','$xlsfile','A','$username',GETDATE(),'$username',GETDATE()";
													
												}
												else{
													//$ss="'-','-','-','-','-',0,'-','IN','-','-','-','-','-','-','-','A','$user',GETDATE(),'$user',GETDATE()";
													//$ss="'-','-','-','-','-',0,'-','IN',";
													//$ss.="'-','-','-','-','-','-','-','".$provinceorig."','A','$user',GETDATE(),'$user',GETDATE()";
													$stemp2="'-','JKT01','".$floorsli."','".$cabinetsli."','".$drawersli."','".$foldersli."','-','IN','-','-','-','-','-','-','-','".$provinceorig."','$xlsfile','A','$username',GETDATE(),'$username',GETDATE()";
												}
											}										
											else if($yy<21){
												$ss="'".$data[$ii][$yy]."',";
											}
										}
									}
									else{
										$xx=$ii+1;
										if($yy==10){
											//$ss="'-',";
											$kodePT='-';
											$t1="'-',";
											$errordef[$idfolder]['errorPT']=1;
											$errordef[$idfolder]['cellnumPT']=numToB26($yy).$xx;
											$numerror++;
										}
										else if($yy==11){
											$ss="'-',";
											$kodePC='-';
											$t2="'-',";											
											if(!isset($errordef[$idfolder]['errorPC']) || $errordef[$idfolder]['errorPC']<1){
												$errordef[$idfolder]['errorPC']=0;
											}
										}
										/* if($yy==11){
											$ss="";
											$provinceorig="-";
										} */
										else if($yy==13){
											//$ss="'',";
											$ss="";
										}
										// LINK LOCAL
										else if($yy == $collinkpath){ //Link Address - Column P => $y == 16 - Link Address
											// echo"kesini";
													$ss = "";
													$src_path = $data[$ii][$yy];
													if(!file_exists($src_path) OR strpos(strtolower($src_path), "pdf") == false){
														$arrfolder[$idfolder]['failed']++;
														$errorfile++;
														$errordef[$idfolder]['errorfile'] = 1;
														$errordef[$idfolder]['cellnumfile'] = numToB26($yy).($ii);
														$numerror++;
													}else{
														$errordef[$idfolder]['errorfile'] = 0;
														$targetDir1 = $doc_folder;
														if(!is_dir($targetDir1)) @mkdir($targetDir1, 0755, true);
														$targetDir2 = $doc_folder .'/'. $userCC.'_TEMP';
														if(!is_dir($targetDir2)) @mkdir($targetDir2, 0755, true);
														$fileContent = $targetDir = $doc_folder .'/'. $userCC.'_TEMP/'. $newDir .'/';
														if(!is_dir($targetDir)) @mkdir($targetDir, 0755, true);
														$targetFilePath = $targetDir . $fileDir;
														// Membaca isi file sumber
														$fileContent = file_get_contents($src_path);
														if ($fileContent === false) {
															$arrfolder[$idfolder]['failed']++;
															$errorfile++;
															$errordef[$idfolder]['errorfile'] = 1;
															$errordef[$idfolder]['cellnumfile'] = numToB26($yy).($ii);
															$numerror++;
														    // echo "Gagal membaca file di: " . $src_path;
														} else {
														    // Menulis konten yang dibaca ke file target
														    if (file_put_contents($targetFilePath, $fileContent)) {
														        // echo "File berhasil disalin.";
														        array_push($filesWrittenThisRun, $targetFilePath);
														    } else {
																$arrfolder[$idfolder]['failed']++;
																$errorfile++;
																$errordef[$idfolder]['errorfile'] = 1;
																$errordef[$idfolder]['cellnumfile'] = numToB26($yy).($ii);
																$numerror++;
														        //echo "Gagal menulis konten ke: " . $targetFilePath;
														    }
														}
													}
													// $sdet = "'". $src_path ."',". $origdoc ."'N', '$xlsfile', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE()";
												}
										// LINK LOCAL
										else if($yy==15){
											//$ss="'',";
											$ss="";
											$errordef[$idfolder]['errorkecamatan']=1;
											$errordef[$idfolder]['cellnumkecamatan']=numToB26($yy).$xx;
											$numerror++;
										}
										else if($yy==16){//empty desa
											$ss="";
										}
										else if($yy==17){//empty kelurahan
											if($data[$ii][16]==""){
												$ss="'','-','-',";
												$errordef[$idfolder]['errorkelurahan']=1;
												$errordef[$idfolder]['cellnumkelurahan']=numToB26($yy).$xx;
												$numerror++;
											}
											else{
												$ss="'".$data[$ii][16]."','-','-',";
												$errordef[$idfolder]['errorkelurahan']=0;
											}
										}
										else if($yy==18){//empty blok
											$ss="'-',";
											$blok='-';
										}									
										else if($yy==19){//Luasan 0 / empty
											$ss=$data[$ii][18]."0,";
											$errordef[$idfolder]['errornum']=0;
										}
										else if($yy<20){
											$ss="'-',";
										}
									}
								}
								if(($yy==21)&&($stemp2<>'')){
									$stemp=$stemp2;
									//$ss.=$stemp;
								}
								else if(($yy==20)&&($stemp1<>'')){
									$stemp=$stemp1;
									//$ss.=$stemp;
								}
								if($yy<=22){
									$sql.=$ss;
									$sqlins.=$ss;
								}
								$arrfolder[$idfolder]['numfile']=0;
								$arrfolder[$idfolder]['success']=0;
								$arrfolder[$idfolder]['failed']=0;
								$arrfolder[$idfolder]['processed']=0;
								$arrfolder[$idfolder]['notprocessed']=0;
							}
							$sql.=$stemp;
							$sqlins.=$stemp;
							$sqlins = rtrim($sqlins, "'-',");
							$sql = rtrim($sql, "'-',");
							$sqlins.=");\n";
							$sql.=");\n";
							$headerVals=array();
							preg_match_all("/'(?:''|[^'])*'|NULL|GETDATE\(\)/", $sql, $headerVals);
							$headerValCount=count($headerVals[0]);
							if($headerValCount===50){
								// Missing slot is Tmp_Blok in some sparse rows; inject default '-' at position 28 (1-based).
								array_splice($headerVals[0], 27, 0, "'-'");
								$headerValCount=51;
							}
							if($headerValCount===51){
								// Tmp_Desa (position 24, 1-based) cannot be NULL in current schema.
								if(strtoupper($headerVals[0][23])==='NULL'){
									$headerVals[0][23]="'-'";
								}
								$sql="insert into dbo.Template_Upload_Header values(".implode(",", $headerVals[0]).");\n";
							}
							$headerSqlByFolder[$idfolder]=$sql;
							// echo $sqlins;
							//file_put_contents("uploads/sqlins.txt", $sql, FILE_APPEND | LOCK_EX);
							//if(($errordate<>1)&&($errortext<>1)&&($errornum<>1)&&($errorPT<>1)&&($errorprovince<>1)&&($errorcitykab<>1)&&($errorkecamatan<>1)&&($errorkelurahan<>1)){
							//if(($errordate<1)&&($errortext<1)&&($errornum<1)&&($errorPT<1)&&($errorprovince<1)&&($errorcitykab<1)&&($errorkecamatan<1)&&($errorkelurahan<1)){
							// INI YANG HARUS DIUBAH
							// echo "<br>".$errordef[$idfolder]['errorkelurahan']."<br>";
							// if(($errordef[$idfolder]['errordate']<1)&&($errordef[$idfolder]['errortext']<1)&&($errordef[$idfolder]['errornum']<1)&&($errordef[$idfolder]['errorPT']<1)&&($errordef[$idfolder]['errorPC']<1)&&($errordef[$idfolder]['errorsli']<1)&&($errordef[$idfolder]['errorprovince']<1)&&($errordef[$idfolder]['errorcitykab']<1)&&($errordef[$idfolder]['errorkecamatan']<1)&&($errordef[$idfolder]['errorkelurahan']<1)&&($errordef[$idfolder]['errorprovinceasal']<1)){
							if(($errordef[$idfolder]['errordate']<1)&&($errordef[$idfolder]['errortext']<1)&&($errordef[$idfolder]['errornum']<1)&&($errordef[$idfolder]['errorPT']<1)&&($errordef[$idfolder]['errorPC']<1)&&($errordef[$idfolder]['errorsli']<1)&&($errordef[$idfolder]['errorprovince']<1)&&($errordef[$idfolder]['errorcitykab']<1)&&($errordef[$idfolder]['errorkecamatan']<1)&&(($errordef[$idfolder]['errorkelurahan']<1)||(!empty($arrfolder[$idfolder]['allow_dash_desa'])))&&($errordef[$idfolder]['errorprovinceasal']<1)){
								$sqlcheckheader="select count(*) as jum from dbo.Template_Upload_Header where Doc_Type='TNH' and Tmp_Folder='".$idfolder."'";
								// INI YANG HARUS DIUBAH
								// echo $sqlcheckheader."<br>";
								// echo $sql."<br>";
								// INI YANG HARUS DIUBAH
								$rescheckheader=runSQL_srv_amecs_trans($sqlcheckheader);
								$rowcheckheader=$rescheckheader->fetch( PDO::FETCH_ASSOC );
								if($rowcheckheader['jum']==0){
									//file_put_contents("uploads/sqlins.txt", $sql, FILE_APPEND | LOCK_EX);
									try{
										// INI TEMPLATE HEADER
										// echo '<pre>' . htmlspecialchars($sql) . '</pre>';
										runSQL_srv_amecs($sql);
										//$statement = $conn_sql_amecs_trans->prepare($sql);
										//$statement->execute();
									}
									catch(Exception $e) {
										//$log.='Error : '.$e->getMessage().'<br>';
										//$log.='Kesalahan data header tanah di ID : '.$idfolder.'<br>';
										array_push($skippedfolder,$idfolder);
										//$errordef[$idfolder]['errorheader']="Error :  ".$e->getMessage()." -- QRY = ".$sql;
										$errordef[$idfolder]['errorheader']='Template_Upload_Header insert failed for '.$idfolder.': '.$e->getMessage();
										file_put_contents("uploads/header_error.txt", "[DataTanah] ".$errordef[$idfolder]['errorheader']."\nSQL: ".$sql."\n", FILE_APPEND | LOCK_EX);
									}
									// Header sudah ada di Trx_Land_Header itu bukan error - lewati insert header
									// dan tetap lanjut proses detail/bridge untuk folder ini (ditangani ulang di
									// pengecekan Trx_Land_Header sebelum insert final, lihat $rowchecklandheader di bawah).
									/* $sqlchecklandheader="select count(*) as jumlandheader from dbo.Trx_Land_Header where Doc_Type='TNH' and Land_Folder='".$idfolder."'";
									$reschecklandheader=runSQL_srv_amecs_trans($sqlchecklandheader);
									$rowchecklandheader=$reschecklandheader->fetch( PDO::FETCH_ASSOC );
									$sqlinslandheader="insert into dbo.Trx_Land_Header values";
									$sqlinslandheader.="('TNH','".$idfolder."','DOC','".$da_loc."','001','Tanah',";
									$sqlinslandheader.="'".$nodin."','".$kodePT."','".$kodePC."','".$kodePT."','".$kodePC."',";
									$sqlinslandheader.="'-','".$da_loc."','".$floorsli."','".$cabinetsli."','".$drawersli."',";
									$sqlinslandheader.="'".$foldersli."','".$SLI."',GETDATE(),'-','-','".$kelurahan."',";
									$sqlinslandheader.="'".$kecamatan."','".$kelurahan."','".$citykab."','".$citykabname."','-',";
									$sqlinslandheader.="'-','".$province."','".$blok."','".$areawide."','".$nopetabidang."','-',";
									$sqlinslandheader.="'-','".$tglterbit."','".$tglmsber."','-','-','-','-','-','-',";;
									$sqlinslandheader.="'-','-','-','".$docloc."','".$docno."',";
									$sqlinslandheader.="'A','$user',GETDATE(),'$user',GETDATE());";					
									if($rowchecklandheader['jumlandheader']==0){
										file_put_contents("uploads/sqllandheader.txt", $sqlinslandheader."\n", FILE_APPEND | LOCK_EX);
										try{
											runSQL_srv_amecs_trans($sqlinslandheader);
											//$statement = $conn_sql_amecs_trans->prepare($sqlinslandheader);
											//$statement->execute();
										}
										catch(Exception $e) {
											//$log.='Error : '.$e->getMessage().'<br>';
											//$log.='Kesalahan data header tanah di ID : '.$idfolder.'<br>';
											//array_push($skippedfolder,$idfolder);
										}
									} */
								}
								//runSQL_srv_amecs_trans($sql);
								//file_put_contents("uploads/sqlins.txt", $sql."-".$errorprovince."-".$errorcitykab."-".$errorkecamatan."-".$errorkelurahan, FILE_APPEND | LOCK_EX);							
							}						
							else{
								$ertxt = "FOLDER=$idfolder | ErDate=".(isset($errordef[$idfolder]['errordate'])?$errordef[$idfolder]['errordate']:'?')
									.' ErTxt='.(isset($errordef[$idfolder]['errortext'])?$errordef[$idfolder]['errortext']:'?')
									.' ErNum='.(isset($errordef[$idfolder]['errornum'])?$errordef[$idfolder]['errornum']:'?')
									.' ErPT='.(isset($errordef[$idfolder]['errorPT'])?$errordef[$idfolder]['errorPT']:'?')
									.' ErPC='.(isset($errordef[$idfolder]['errorPC'])?$errordef[$idfolder]['errorPC']:'?')
									.' ErSLI='.(isset($errordef[$idfolder]['errorsli'])?$errordef[$idfolder]['errorsli']:'?')
									.' ErProv='.(isset($errordef[$idfolder]['errorprovince'])?$errordef[$idfolder]['errorprovince']:'?')
									.' ErKoKab='.(isset($errordef[$idfolder]['errorcitykab'])?$errordef[$idfolder]['errorcitykab']:'?')
									.' ErKec='.(isset($errordef[$idfolder]['errorkecamatan'])?$errordef[$idfolder]['errorkecamatan']:'?')
									.' ErKel='.(isset($errordef[$idfolder]['errorkelurahan'])?$errordef[$idfolder]['errorkelurahan']:'?')
									.' ErProvAsal='.(isset($errordef[$idfolder]['errorprovinceasal'])?$errordef[$idfolder]['errorprovinceasal']:'?');
								file_put_contents("uploads/debug_errordef.txt", $ertxt."\n", FILE_APPEND | LOCK_EX);
								array_push($skippedfolder,$idfolder);
							}
							$arr_content['percent'] = "0";
							$arr_content['message'] = "Processing...<br>";
							$itemp=$ii-1;
							$pct = intval(($itemp)/$jm * 100);
							if($pct<100){
								$arr_content['percent'] = $pct;
								$arr_content['message'] .= "Inserting Data Tanah... ".$itemp." of ".$jm."(".$pct."%)";						
							//$arr_content['message'] .= $i-1 . " row(s) processed from ".$jum." total rows";
							}
							/* else{
								$arr_content['percent'] = 100;
								$arr_content['message'] = "Done<br>";
							} */
							//file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));
							file_put_contents("uploads/" . $sessfile . ".txt", json_encode($arr_content));
							/*
							try{
								if(($errordate<>1)&&($errortext<>1)&&($errornum<>1)){
									runSQL_srv_amecs_trans($sql);
								}
							}
							catch(Exception $e) {
								$log.='Error : '.$e->getMessage().'<br>';
							}*/						
						}
					}
					/*
					$arr_content['percent'] = "0";
					$arr_content['message'] = "Inserting Data Tanah...";
					file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));*/
					//INSERT INTO dbo.Template_Log_Status values ('PRB', 'test.xlsx', 'Summary', 1, 'DOC', '2024-11-21 13:30:19.000', 5, 0, 'C', 'A', 'username', '2024-11-21 13:30:52.000', 'username', '2024-11-21 13:30:55.000');
					$numrows=count($arrfolder);
					$sqcntfile="select count(*) as jumlog from dbo.Template_Log_Status where Doc_Type='TNH' and Tmp_File_Name='".$_POST['filename']."' and Tmp_Sheet_Name='Data Tanah'";
					$rescntfile=runSQL_srv_amecs_trans($sqcntfile);
					$rowcntfile=$rescntfile->fetch( PDO::FETCH_ASSOC );
					$fileseqn=$rowcntfile['jumlog']+1;
					if($numerror>0){
						$stupl='F';
					}
					else{
						$stupl='C';
					}
					$sqllogst="INSERT INTO dbo.Template_Log_Status values ('TNH', '".$_POST['filename']."', 'Data Tanah', $fileseqn, 'DOC', GETDATE(), $numrows, $numerror, '$stupl', 'A', '$user', GETDATE(), '$user', GETDATE())";
					runSQL_srv_amecs_trans($sqllogst);
					$docgroup='BPS';
					$doctype='001';
					foreach(array_keys($arrfolder) as $idfolder){
						foreach(array_keys($errordef[$idfolder]) as $errornya){
							if((strpos($errornya, 'error')!== false)&&($errordef[$idfolder][$errornya]>0)){
								$varcell=str_replace('error', 'cellnum', $errornya);
								$cellnum=$errordef[$idfolder][$varcell];
								$rownum=filter_var($cellnum, FILTER_SANITIZE_NUMBER_INT);
								$errordesc=$msg[$errornya];
								//$log.='Error : '.$errornya.', Sheet Data Tanah, cell : '.$errordef[$idfolder][$varcell].'<br>';
								//$log.='Error : '.$errornya.'<br>';
								//('TNH', 'test.xlsx', 1, 'Data Tanah', 3, 'C29', '2025-02-28 17:51:06', 'T.ID01.00001', 'DOC', 'DKM', '001', 'errordesc', 'H', 'A', 'system', '2025-02-28 17:51:36', 'system', '2025-02-28 17:51:39')
								$sqllogerr="INSERT INTO dbo.Template_Log_Error values ('TNH', '".$_POST['filename']."', $fileseqn, 'Data Tanah','".$rownum."','".$cellnum."', GETDATE(), '".$idfolder."', 'DOC', '".$docgroup."','".$doctype."', '".$errordesc."', 'H', 'A', '$user', GETDATE(), '$user', GETDATE())";
								runSQL_srv_amecs_trans($sqllogerr);
								//file_put_contents("uploads/" . session_id() . ".txt", $sqllogerr."\n");
							}
						}
					}
				}			
				else if($sheet->getName()=="Data Pendukung"){
					$i=0;
					$rows=iterator_to_array($sheet->getRowIterator(), false);
					$jum=count($rows)-1;				
					$errordateDP=0;
					$errornumDP=0;
					$errortextDP=0;
					$errorfileDP=0;
					$coltext=array();
					$colnum=array();
					$coldate=array();
					$colref=array();
					$colset=array();
					$collinkpath=0;
					$colorigdoc=0;
					$numcolexcel=0;
					$numerrorDataTanah=$numerror;
					$numerror=0;
					$groupcode='';
					$detailcode='';
					$totalExcelFileRows=0;
					foreach ($rows as $rowx) {
						//$numcolexcel=0;
						foreach ($rowx->getCells() as $cell) {
							$numcolexcel++;
						}
					}
					
					foreach ($rows as $row) {
						//var_dump($row);
						$i++;
						//echo $i."<br>";					
						$y=0;
						$percent = intval(($i-1)/$jum * 100);
						//$arr_content['percent'] = $percent;
						$arr_content['message'] = "Inserting Data Tanah... done<br>";
						if($percent<100){
							$arr_content['message'] .= "Reading Data Pendukung... <br>";
							$arr_content['message'] .= $i-1 . " row(s) processed from ".$jum." total rows";
						}
						else if($percent>=100){
							$arr_content['message'] .= "Reading Data Pendukung... done<br>";
							//$arr_content['message'].= "Processing Data and Downloading File... (0%)<br>";
						}
						
						
						if($i==1){
							$coldesc=array();
							foreach ($row->getCells() as $cell) {
								$y++;
								$data[$i][$y]=$cell->getValue();							
								$coldesc[$y]=$data[$i][$y];
								//if($y<$numcolexcel){
									if(strstr($data[$i][$y],"Keterangan")){
										if(strpos($data[$i][$y],'TEXT')){
											array_push($coltext,$y);
										}
										else if(strpos($data[$i][$y],'DATE')){
											array_push($coldate,$y);
										}
										else if(strpos($data[$i][$y],'NUMBER')){
											array_push($colnum,$y);
										}
									}
								//}
								//else{
									else if(strstr($data[$i][$y],"Link")){
										$collinkpath=$y;
										// echo "ini collinkpath: ".$collinkpath;
									}
									else if(strstr($data[$i][$y],"Dokumen")){
										$colorigdoc=$y;
									}
								//}
							}
							$ta=0;
							$tb=0;
							$tc=0;
							foreach($coltext as $index){
								$ta++;
								$txt='KT'.$ta;
								$colsetup='Tmp_Col_Varchar'.$ta;
								$colref[$txt]=$index;
								$colset[$colsetup]=$index;
							}
							foreach($coldate as $index){
								$tb++;
								$txt='KD'.$tb;
								$colsetup='Tmp_Col_Datetime'.$tb;
								$colref[$txt]=$index;
								$colset[$colsetup]=$index;
							}
							foreach($colnum as $index){
								$tc++;
								$txt='KN'.$tc;
								$colsetup='Tmp_Col_Numeric'.$tc;
								$colref[$txt]=$index;
								$colset[$colsetup]=$index;
							}
							//file_put_contents("uploads/coldesc.txt", 'Kolom date ada di urutan : '.print_r($coldate,true)."\n", FILE_APPEND | LOCK_EX);
							//file_put_contents("uploads/coldesc.txt", 'Kolom number ada di urutan : '.print_r($colnum,true)."\n", FILE_APPEND | LOCK_EX);
							//file_put_contents("uploads/coldesc.txt", 'Kolom Link Address ada di urutan : '.$collinkpath."\n", FILE_APPEND | LOCK_EX);

						}					
						
						else if($i>=2){
							//file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));
							file_put_contents("uploads/" . $sessfile . ".txt", json_encode($arr_content));
							$arrtxt = array_fill(0,20, "");
							$arrdate = array_fill(0,10, "");
							$arrnum = array_fill(0,10, "");
							$arrint = array_fill(0,10, "");
							$newfilename='-';
							$src_path='';
							$tmpFilePath='';
							$origdoc="'CP', ";
							foreach ($row->getCells() as $cell) {
								$y++;
								//echo $y." - ";
								//print_r($cell->getValue());
								$data[$i][$y]=$cell->getValue();
								if (!$data[$i][$y] instanceof DateTime){
									$data[$i][$y]=str_replace("'", "", $data[$i][$y]);
								}
								//file_put_contents("uploads/testlog.txt", $skippedfolder, FILE_APPEND | LOCK_EX);
								if ($y == 3 && strpos($data[$i][3], "/") !== false) {
									$data[$i][3] = str_replace("/", " - ", $data[$i][3]);
								}
								//if(!in_array($data[$i][1], $skippedfolder, true)) {
									$cnttxt = @array_count_values($arrtxt);
									$cntdate = @array_count_values($arrdate);
									$cntnum = @array_count_values($arrnum);
									if($y==1){//ID Folder
										$idfolder=$data[$i][$y];
										$sidfolder="'TNH','".$data[$i][$y]."','DOC',";
										if(!in_array($idfolder, $listfolder, true)){
											$errordef[$idfolder]['error_diff_folder']=1;
											array_push($difffolder,$idfolder);
											$errordescDiffFolder='ID Folder pada Data Pendukung tidak ditemukan di sheet Data Tanah';
											logDPRowError($idfolder, 'ID Folder Tidak Cocok', '', '', '', $i, numToB26($y).$i, $errordescDiffFolder, $user, $fileseqn, $_POST['filename']);
											$numerror++;
										}
										else{
											$errordef[$idfolder]['error_diff_folder']=0;
										}
									}
									
									else if($y==2){//Group
										$data[$i][$y]=str_replace("_"," ",$data[$i][$y]);
										$dgroupx=trim($data[$i][$y]);
										$groupcode=get_DPHeader_Code(trim($data[$i][$y]));
										if($groupcode==''){
											$errorDPHeader++;
											$safeGroupNameHdr=str_replace("'","",$dgroupx);
											$errordescGroup='Data Master Group tidak ditemukan (Group: '.$safeGroupNameHdr.')';
											$errordef[$idfolder]['errordpgroup']=$errordescGroup;
											$cellnumGroup=numToB26($y).$i;
											$sqllogerrGroup="INSERT INTO dbo.Template_Log_Error values ('TNH', '".$_POST['filename']."', $fileseqn, 'Data Pendukung','".$i."','".$cellnumGroup."', GETDATE(), '".$idfolder."', 'DOC', '','', '".$errordescGroup."', 'D', 'A', '$user', GETDATE(), '$user', GETDATE())";
											runSQL_srv_amecs_trans($sqllogerrGroup);
											$numerror++;
										}
										else{
											$errordef[$idfolder]['errordpgroup']=0;
										}
										//$sgroup="'".$data[$i][$y]."', ";
										$sgroup="'".$groupcode."', ";
									}
									else if($y==3){//Type
										$data[$i][$y]=str_replace("-", "/",$data[$i][$y]);
										$data[$i][$y]=str_replace(" / ", "/",$data[$i][$y]);
										$dtypex=trim($data[$i][$y]);
										// echo "<br>INI YANG HARUSNYA ADA : ".$data[$i][$y]."<br>";
										$detailcode=get_DPDetail_Code($groupcode,trim($data[$i][$y]));
										if($detailcode==''){
											$errorDPDetail++;
											$safeGroupNameDtl=str_replace("'","",$dgroupx);
											$safeTypeNameDtl=str_replace("'","",$dtypex);
											$errordescDetail='Data Master Type tidak ditemukan (Group: '.$safeGroupNameDtl.', Type: '.$safeTypeNameDtl.')';
											$errordef[$idfolder]['errordpdetail']=$errordescDetail;
											$cellnumDetail=numToB26($y).$i;
											$sqllogerrDetail="INSERT INTO dbo.Template_Log_Error values ('TNH', '".$_POST['filename']."', $fileseqn, 'Data Pendukung','".$i."','".$cellnumDetail."', GETDATE(), '".$idfolder."', 'DOC', '".$groupcode."','', '".$errordescDetail."', 'D', 'A', '$user', GETDATE(), '$user', GETDATE())";
											runSQL_srv_amecs_trans($sqllogerrDetail);
											$numerror++;
										}
										else{
											$errordef[$idfolder]['errordpdetail']=0;
										}
										//$stype="'".$data[$i][$y]."', ";
										$stype="'".$detailcode."', ";
										$darrx=$dgroupx.'-'.$dtypex;
										$sarrx=$groupcode.'-'.$detailcode;
										//$newfilename=get_rename_format('TNH',$groupcode,$detailcode);									
										//$dpgroupndetail=$data[$i][2].'-'.$data[$i][3];
										$dpgroupndetail=$groupcode.'-'.$detailcode;
										//$arrcompare[$dpgroupndetail]=[];
										//$ref[$dpgroupndetail]=[];
										$ref[$darrx]=[];
										$arrcompare[$darrx]=[];
										$resdpcol=get_DP_Column('TNH',$groupcode,$detailcode);
										while($rowdpcol=$resdpcol->fetch( PDO::FETCH_ASSOC )){
											array_push($ref[$darrx],$rowdpcol['Col_Setup']);
										}
										if(($groupcode<>'')&&($detailcode<>'')&&empty($ref[$darrx])){
											$errorDPColumn++;
											$safeGroupName=str_replace("'","",$dgroupx);
											$safeTypeName=str_replace("'","",$dtypex);
											$errordesc=$msg['errordpcolumn']." (Group: ".$safeGroupName." [".$groupcode."], Type: ".$safeTypeName." [".$detailcode."])";
											$errordef[$idfolder]['errordpcolumn']=$errordesc;
											$cellnum=numToB26($y).$i;
											$rownum=$i;
											$sqllogerr="INSERT INTO dbo.Template_Log_Error values ('TNH', '".$_POST['filename']."', $fileseqn, 'Data Pendukung','".$rownum."','".$cellnum."', GETDATE(), '".$idfolder."', 'DOC', '".$groupcode."','".$detailcode."', '".$errordesc."', 'D', 'A', '$user', GETDATE(), '$user', GETDATE())";
											runSQL_srv_amecs_trans($sqllogerr);
											$numerror++;
										}
										else{
											$errordef[$idfolder]['errordpcolumn']=0;
										}
										// Use ALL configured columns (not just Col_Attach='Y') to decide which
										// Keterangan cells get captured — Col_Attach only flags which field feeds
										// the attached file's rename format; supplementary fields (Col_Attach='N',
										// e.g. Owner_Doc_Name/Area_Wide/Issued_Date) still need their values read
										// here or they end up permanently NULL in Trx_Land_Detail.
										$resallcol=get_All_DP_Column('TNH',$groupcode,$detailcode);
										while($rowallcol=$resallcol->fetch( PDO::FETCH_ASSOC )){
											if(isset($colset[$rowallcol['Col_Setup']])){
												array_push($arrcompare[$darrx],$colset[$rowallcol['Col_Setup']]);
											}
										}
										//$log.=print_r(array_keys($ref[$darrx]),true);
										//$log.=print_r(array_keys($arrcompare[$darrx]),true);
										//$log.=print_r($colset,true);
										if (!isset($errordp[$idfolder][$dpgroupndetail][$i]['errortext'])){
											$errordp[$idfolder][$dpgroupndetail][$i]['errortext']=0;
										}
										if (!isset($errordp[$idfolder][$dpgroupndetail][$i]['errordate'])){
											$errordp[$idfolder][$dpgroupndetail][$i]['errordate']=0;
										}
										if (!isset($errordp[$idfolder][$dpgroupndetail][$i]['errornum'])){
											$errordp[$idfolder][$dpgroupndetail][$i]['errornum']=0;
										}
									}
									// INI LINK LOCAL
									else if($y == $collinkpath){ //Link Address - Column P => $y == 16 - Link Address
										// echo"kesini";
										$src_path = trim((string)$data[$i][$y]);
										// Strip file:/// or file:// URL prefix from Excel hyperlinks
										if (stripos($src_path, 'file:///') === 0) {
											$src_path = substr($src_path, 8);
										} elseif (stripos($src_path, 'file://') === 0) {
											$src_path = substr($src_path, 7);
										}
										$src_path = urldecode($src_path);
										$src_path = str_replace('/', '\\', $src_path);
										$q=explode("?",$src_path);
										$filenames=basename($q[0]);
										$info = new SplFileInfo($filenames);
										$fileext=$info->getExtension();
										$filenamereal = $info->getBasename('.'.$info->getExtension());
										$appenddate = date('ymd-His');								
										$masterDataMissing=false;
										if (isset($data[$i][$collinkpath])) {
											// echo "<br>Group Code : ".$groupcode."<br>";
											// echo "<br>Detail Code : ".$detailcode."<br>";
											$newfilename=get_rename_format('TNH',$groupcode,$detailcode);
											// echo "<br>New File Name : ".$newfilename."<br>";
											$newname=$newfilename;
											if($newfilename===null || $newfilename===''){
												$masterDataMissing=true;
											}
											else if($newfilename=='-'){
												$filenamenew = $filenamereal.'.'.$info->getExtension();
											}
											else{
												if(preg_match_all('/{(.*?)}/', $newfilename, $tmptxt)){
													foreach($tmptxt[1] as $intxt){
														$newfilename=findReplaceBrace($newfilename, $intxt, $data[$i][$colref[$intxt]]);
														
													}
													$filenamenew=$newfilename;
												}
												else{
													$filenamenew=$newfilename;
												}
												$filenamenew = $filenamenew.'.'.$info->getExtension();
											}
											$filenamenew=preg_replace('/[\\\\\/:*?"<>|]+/', '-', $filenamenew);
										}
										// echo $groupcode." - ".$detailcode."<br>";
										// echo $filenamenew."<br>";
											$ss = "";
											// $src_path = $data[$i][$y];
											file_put_contents("uploads/srcpath_debug.txt", "Row $i: src_path=[".$src_path."] exists=".var_export(file_exists($src_path),true)."\n", FILE_APPEND | LOCK_EX);
											if($masterDataMissing){
												$arrfolder[$idfolder]['failed']++;
												$safeGroupName=str_replace("'","",$dgroupx);
												$safeTypeName=str_replace("'","",$dtypex);
												$errordesc=$msg['errordpcolumn']." (Group: ".$safeGroupName." [".$groupcode."], Type: ".$safeTypeName." [".$detailcode."])";
												$errordef[$idfolder]['errordpcolumn'] = $errordesc;
												$cellnum=numToB26($y).$i;
												$rownum=$i;
												$sqllogerr="INSERT INTO dbo.Template_Log_Error values ('TNH', '".$_POST['filename']."', $fileseqn, 'Data Pendukung','".$rownum."','".$cellnum."', GETDATE(), '".$idfolder."', 'DOC', '".$groupcode."','".$detailcode."', '".$errordesc."', 'D', 'A', '$user', GETDATE(), '$user', GETDATE())";
												runSQL_srv_amecs_trans($sqllogerr);
												$detailList[]=array(
													'folder' => $idfolder,
													'type' => 'Detail',
													'group' => $dgroupx.($dtypex!=='' ? ' / '.$dtypex : ''),
													'file' => '-',
													'status' => 'Gagal',
													'error' => $errordesc
												);
												$errorDPColumn++;
												$numerror++;
											}
											else if(!file_exists($src_path) OR strpos(strtolower($src_path), "pdf") == false){
												$arrfolder[$idfolder]['failed']++;
												$errorfile++;
												$errordef[$idfolder]['errorfile'] = 1;
												$errordef[$idfolder]['cellnumfile'] = numToB26($y).($i);
												logDPRowError($idfolder, $dgroupx, $dtypex, $groupcode, $detailcode, $i, numToB26($y).($i), 'File tidak ditemukan atau bukan PDF: '.$src_path, $user, $fileseqn, $_POST['filename']);
												$numerror++;
											}else{
												// echo "kesini";
												$errordef[$idfolder]['errorfile'] = 0;
												$fileName = basename($src_path); 
												$info = new SplFileInfo($fileName);
												$fileNameNoExt = $info->getBasename('.' . $info->getExtension());
												$targetDir1 = $doc_folderx;
												if(!is_dir($targetDir1)) @mkdir($targetDir1, 0755, true);
												$targetDir2 = $doc_folderx .'\\'. $userCC.'_TEMP';
												if(!is_dir($targetDir2)) @mkdir($targetDir2, 0755, true);
												$fileContent = $targetDir = $targetDir2 .'\\'. $data[$i][1] .'\\';
												if(!is_dir($targetDir)) @mkdir($targetDir, 0755, true);
												$targetFilePath = $targetDir.$filenamenew;
												// echo "fileContent : ".$fileContent."<br>";
												// echo "targetFilePath : ".$targetFilePath."<br>";
												// Membaca isi file sumber
												$fileContent = file_get_contents($src_path);
												if ($fileContent === false) {
													$arrfolder[$idfolder]['failed']++;
													$errorfile++;
													$errordef[$idfolder]['errorfile'] = 1;
													$errordef[$idfolder]['cellnumfile'] = numToB26($y).($i);
													logDPRowError($idfolder, $dgroupx, $dtypex, $groupcode, $detailcode, $i, numToB26($y).($i), 'Gagal membaca file sumber: '.$src_path, $user, $fileseqn, $_POST['filename']);
													$numerror++;
													//echo "Gagal membaca file di: " . $src_path;
												} else {
													// echo "kesiniygbener";
													// Menulis konten yang dibaca ke file target
													if (file_exists($targetFilePath)) {
														$path_parts = pathinfo($filenamenew);
														$filenamenew = $path_parts['filename'] . "_2." . $path_parts['extension'];
														$targetFilePath = $targetDir . $filenamenew;
													}
													if (file_put_contents($targetFilePath, $fileContent)) {
														// echo "File berhasil disalin.";
														$tmpFilePath = $targetFilePath;
														array_push($filesWrittenThisRun, $targetFilePath);
														$totalExcelFileRows++;
													} else {
														$arrfolder[$idfolder]['failed']++;
														$errorfile++;
														$errordef[$idfolder]['errorfile'] = 1;
														$errordef[$idfolder]['cellnumfile'] = numToB26($y).($i);
														logDPRowError($idfolder, $dgroupx, $dtypex, $groupcode, $detailcode, $i, numToB26($y).($i), 'Gagal menyalin file ke staging: '.$targetFilePath, $user, $fileseqn, $_POST['filename']);
														$numerror++;
														//echo "Gagal menulis konten ke: " . $targetFilePath;
													}
												}
											}
										// $sdet = "'". $src_path ."',". $origdoc ."'N', '$xlsfile', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE()";
									}
									else if(in_array($y,$arrcompare[$darrx])){
										if($data[$i][$y]==""){
											$data[$i][$y]='NULL';
											$errordp[$idfolder][$dpgroupndetail][$i]['errortext']=0;
											$errordp[$idfolder][$dpgroupndetail][$i]['errordate']=0;
											$errordp[$idfolder][$dpgroupndetail][$i]['errornum']=0;
										}
										else{
											if(in_array($y,$coltext)){    	
											   if($data[$i][$y]==""){
												   $data[$i][$y]='NULL';
												   $errordp[$idfolder][$dpgroupndetail][$i]['errortext']=0;
											   }
											   else{
												   $data[$i][$y]=str_replace("'","",$data[$i][$y]);
												   if ($data[$i][$y] instanceof DateTime){
														if(isset($arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc'])){
															$arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc'].='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah tanggal, seharusnya format text sesuai ketentuan.<br>';
														}
														else{
															$arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc']='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah tanggal, seharusnya format text sesuai ketentuan.<br>';
														}
														$ddt=explode("-",$dpgroupndetail);
														logDPRowError($idfolder, $dgroupx, $dtypex, $ddt[0], $ddt[1], $i, numToB26($y).$i, $msg['errortext'], $user, $fileseqn, $_POST['filename']);
														$errordp[$idfolder][$dpgroupndetail][$i]['errortext']=1;
														$numerror++;
														$errortextDP++;
												   }
												   else{
													   $key = array_search($y, $colref);
													   $var=preg_replace('/[^0-9]/', '', $key);
													   $arrtxt[$var-1]="'".$data[$i][$y]."'";
													   $errordp[$idfolder][$dpgroupndetail][$i]['errortext']=0;
												   }
											   }
											}
											else if(in_array($y,$coldate)){    	
											   $errordp[$idfolder][$dpgroupndetail][$i]['errordate']=0;
											   if($data[$i][$y]=="") {
													$data[$i][$y]='NULL';
													$errordp[$idfolder][$dpgroupndetail][$i]['errordate']=0;
											   }
											   else {
												   if ($data[$i][$y] instanceof DateTime){
													   $data[$i][$y]=$data[$i][$y]->format('Y-m-d H:i:s');
													   $key = array_search($y, $colref);
													   $var=preg_replace('/[^0-9]/', '', $key);
													   $arrdate[$var-1]="'".$data[$i][$y]."'";
													   $errordp[$idfolder][$dpgroupndetail][$i]['errordate']=0;
												   }
												   else{
													   if ((is_string($data[$i][$y]))&&($data[$i][$y]<>'-')){
															//if(isset($arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'])){
															if(isset($arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc'])){	
																//$arrfolder[$idfolder]['logcelltype'].='Data Pendukung : '.$data[$i][2].' - '.$data[$i][3]."<br>";
																//$arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'].='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
																$arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'].='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah text ('.$dpgroupndetail.'), seharusnya format tanggal sesuai ketentuan.<br>';
																//$errordesc='errordate';
																$errordesc=$msg['errordate'];
																$cellnum=numToB26($y).$i;
																$rownum=$i;
																$ddt=explode("-",$dpgroupndetail);
																$docgroup=$ddt[0];
																$doctype=$ddt[1];
																$sqllogerr="INSERT INTO dbo.Template_Log_Error values ('TNH', '".$_POST['filename']."', $fileseqn, 'Data Pendukung','".$rownum."','".$cellnum."', GETDATE(), '".$idfolder."', 'DOC', '".$docgroup."','".$doctype."', '".$errordesc."', 'D', 'A', '$user', GETDATE(), '$user', GETDATE())";
																runSQL_srv_amecs_trans($sqllogerr);
															}
															else{
																//$arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc']='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
																$arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc']='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah text ('.$dpgroupndetail.'), seharusnya format tanggal sesuai ketentuan.<br>';
																//$errordesc='errordate';
																$errordesc=$msg['errordate'];
																$cellnum=numToB26($y).$i;
																$rownum=$i;
																$ddt=explode("-",$dpgroupndetail);
																$docgroup=$ddt[0];
																$doctype=$ddt[1];
																$sqllogerr="INSERT INTO dbo.Template_Log_Error values ('TNH', '".$_POST['filename']."', $fileseqn, 'Data Pendukung','".$rownum."','".$cellnum."', GETDATE(), '".$idfolder."', 'DOC', '".$docgroup."','".$doctype."', '".$errordesc."', 'D', 'A', '$user', GETDATE(), '$user', GETDATE())";
																runSQL_srv_amecs_trans($sqllogerr);
															}
															$ddtHelper=explode("-",$dpgroupndetail);
															logDPRowError($idfolder, $dgroupx, $dtypex, $ddtHelper[0], $ddtHelper[1], $i, numToB26($y).$i, $msg['errordate'], $user, $fileseqn, $_POST['filename']);
															$errordateDP++;
															$errordp[$idfolder][$dpgroupndetail][$i]['errordate']=1;
															$numerror++;
													   }
													   else if (is_numeric($data[$i][$y])){
															if(isset($arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'])){
																//$arrfolder[$idfolder]['logcelltype'].='Data Pendukung : '.$data[$i][2].' - '.$data[$i][3]."<br>";
																$arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc'].='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah number, seharusnya format tanggal sesuai ketentuan.<br>';
																//$errordesc='errordate';
																$errordesc=$msg['errordate'];
																$cellnum=numToB26($y).$i;
																$rownum=$i;
																$ddt=explode("-",$dpgroupndetail);
																$docgroup=$ddt[0];
																$doctype=$ddt[1];
																$sqllogerr="INSERT INTO dbo.Template_Log_Error values ('TNH', '".$_POST['filename']."', $fileseqn, 'Data Pendukung','".$rownum."','".$cellnum."', GETDATE(), '".$idfolder."', 'DOC', '".$docgroup."','".$doctype."', '".$errordesc."', 'D', 'A', '$user', GETDATE(), '$user', GETDATE())";
																runSQL_srv_amecs_trans($sqllogerr);
															}
															else{
																$arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc']='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah number, seharusnya format tanggal sesuai ketentuan.<br>';
																//$errordesc='errordate';
																$errordesc=$msg['errordate'];
																$cellnum=numToB26($y).$i;
																$rownum=$i;
																$ddt=explode("-",$dpgroupndetail);
																$docgroup=$ddt[0];
																$doctype=$ddt[1];
																$sqllogerr="INSERT INTO dbo.Template_Log_Error values ('TNH', '".$_POST['filename']."', $fileseqn, 'Data Pendukung','".$rownum."','".$cellnum."', GETDATE(), '".$idfolder."', 'DOC', '".$docgroup."','".$doctype."', '".$errordesc."', 'D', 'A', '$user', GETDATE(), '$user', GETDATE())";
																runSQL_srv_amecs_trans($sqllogerr);
															}
															$ddtHelper=explode("-",$dpgroupndetail);
															logDPRowError($idfolder, $dgroupx, $dtypex, $ddtHelper[0], $ddtHelper[1], $i, numToB26($y).$i, $msg['errordate'], $user, $fileseqn, $_POST['filename']);
															$errordateDP++;
															$errordp[$idfolder][$dpgroupndetail][$i]['errordate']=1;
															$numerror++;
													   }
												   }
											   }
											}
											else if(in_array($y,$colnum)){    	
											   /* if(($data[$i][$y]=="")||($data[$i][$y]=="-")){ 
													$data[$i][$y]='NULL';
													$errordp[$idfolder][$dpgroupndetail][$i]['errornum']=1;
											   }
											   else{
												   if (is_string($data[$i][$y])){
														$data[$i][$y]=floatval($data[$i][$y]);
														$arrnum[$var-1]="'".$data[$i][$y]."'";
														$errordp[$idfolder][$dpgroupndetail][$i]['errornum']=0;
												   }
												   else if ($data[$i][$y] instanceof DateTime){
														//if(isset($arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'])){
														if(isset($arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc'])){
															//$arrfolder[$idfolder]['logcelltype'].='Data Pendukung : '.$data[$i][2].' - '.$data[$i][3]."<br>";
															//$arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'].='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah tanggal, seharusnya format number sesuai ketentuan.<br>';
															$arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc'].='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah tanggal, seharusnya format number sesuai ketentuan.<br>';
														}
														else{
															//$arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc']='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah tanggal, seharusnya format number sesuai ketentuan.<br>';
															$arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc']='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah tanggal, seharusnya format number sesuai ketentuan.<br>';
														}
														$errornumDP++;
														$errordp[$idfolder][$dpgroupndetail][$i]['errornum']=1;
												   }
												   else if (is_numeric($data[$i][$y])){
														$key = array_search($y, $colref);
														$var=preg_replace('/[^0-9]/', '', $key);
														$arrnum[$var-1]="'".$data[$i][$y]."'";
														$errordp[$idfolder][$dpgroupndetail][$i]['errornum']=0;
												   }
											   } */
											   $errordp[$idfolder][$dpgroupndetail][$i]['errornum']=0;
											   if(($data[$i][$y]=="")||($data[$i][$y]=="-")){ 
													$data[$i][$y]='NULL';
													$errordp[$idfolder][$dpgroupndetail][$i]['errornum']=1;
													//$numerror++;
											   }
											   else{
												   if ($data[$i][$y] instanceof DateTime){
														//if(isset($arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'])){
														if(isset($arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc'])){
															//$arrfolder[$idfolder]['logcelltype'].='Data Pendukung : '.$data[$i][2].' - '.$data[$i][3]."<br>";
															//$arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'].='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah tanggal, seharusnya format number sesuai ketentuan.<br>';
															$arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc'].='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah tanggal, seharusnya format number sesuai ketentuan.<br>';
															//$errordesc='errornum';
															$errordesc=$msg['errornum'];
															$cellnum=numToB26($y).$i;
															$rownum=$i;
															$ddt=explode("-",$dpgroupndetail);
															$docgroup=$ddt[0];
															$doctype=$ddt[1];
															$sqllogerr="INSERT INTO dbo.Template_Log_Error values ('TNH', '".$_POST['filename']."', $fileseqn, 'Data Pendukung','".$rownum."','".$cellnum."', GETDATE(), '".$idfolder."', 'DOC', '".$docgroup."','".$doctype."', '".$errordesc."', 'D', 'A', '$user', GETDATE(), '$user', GETDATE())";
															runSQL_srv_amecs_trans($sqllogerr);
														}
														else{
															//$arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc']='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah tanggal, seharusnya format number sesuai ketentuan.<br>';
															$arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc']='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah tanggal, seharusnya format number sesuai ketentuan.<br>';
															//$errordesc='errornum';
															$errordesc=$msg['errornum'];
															$cellnum=numToB26($y).$i;
															$rownum=$i;
															$ddt=explode("-",$dpgroupndetail);
															$docgroup=$ddt[0];
															$doctype=$ddt[1];
															$sqllogerr="INSERT INTO dbo.Template_Log_Error values ('TNH', '".$_POST['filename']."', $fileseqn, 'Data Pendukung','".$rownum."','".$cellnum."', GETDATE(), '".$idfolder."', 'DOC', '".$docgroup."','".$doctype."', '".$errordesc."', 'D', 'A', '$user', GETDATE(), '$user', GETDATE())";
															runSQL_srv_amecs_trans($sqllogerr);
														}
														$ddtHelper=explode("-",$dpgroupndetail);
														logDPRowError($idfolder, $dgroupx, $dtypex, $ddtHelper[0], $ddtHelper[1], $i, numToB26($y).$i, $msg['errornum'], $user, $fileseqn, $_POST['filename']);
														$errornumDP++;
														$errordp[$idfolder][$dpgroupndetail][$i]['errornum']=1;
														$numerror++;
												   }
												   /* else if (is_numeric($data[$i][$y])){
														$key = array_search($y, $colref);
														$var=preg_replace('/[^0-9]/', '', $key);
														$arrnum[$var-1]="'".$data[$i][$y]."'";
														$errordp[$idfolder][$dpgroupndetail][$i]['errornum']=0;
												   } */
												   else{
														$data[$i][$y]=floatval($data[$i][$y]);
														$key = array_search($y, $colref);
														$var=preg_replace('/[^0-9]/', '', $key);
														$arrnum[$var-1]="'".$data[$i][$y]."'";
														$errordp[$idfolder][$dpgroupndetail][$i]['errornum']=0;
														//file_put_contents("uploads/coldesc.txt", 'Kolom number ada di urutan : '.print_r($colnum,true)." dan isinya : ".$arrnum[$var-1]."\n", FILE_APPEND | LOCK_EX);
												   }
											   }
											}
											/* else{
												if (!isset($errordp[$idfolder][$dpgroupndetail][$i]['errortext'])){
													$errordp[$idfolder][$dpgroupndetail][$i]['errortext']=0;
												}
												if (!isset($errordp[$idfolder][$dpgroupndetail][$i]['errordate'])){
													$errordp[$idfolder][$dpgroupndetail][$i]['errordate']=0;
												}
												if (!isset($errordp[$idfolder][$dpgroupndetail][$i]['errornum'])){
													$errordp[$idfolder][$dpgroupndetail][$i]['errornum']=0;
												}
											} */
										}
									}
									else if($y==$colorigdoc){
										if($data[$i][$y]=='Y'){
											$origdoc='OR';
										}
										else{
											$origdoc='CP';
										}
										$origdoc="'".$origdoc."', ";
									}
									
									
								//}
							}
							//$arrfolder[$idfolder]['processed']++;
							$arrtxt = array_replace($arrtxt,array_fill_keys(array_keys($arrtxt, "'NULL'"),'NULL'));
							$arrdate = array_replace($arrdate,array_fill_keys(array_keys($arrdate, "'NULL'"),'NULL'));
							$arrint = array_replace($arrint,array_fill_keys(array_keys($arrint, "'NULL'"),'NULL'));
							$arrnum = array_replace($arrnum,array_fill_keys(array_keys($arrnum, ""),'NULL'));
							$arrtxt = array_replace($arrtxt,array_fill_keys(array_keys($arrtxt, ""),'NULL'));
							$arrdate = array_replace($arrdate,array_fill_keys(array_keys($arrdate, ""),'NULL'));
							$arrint = array_replace($arrint,array_fill_keys(array_keys($arrint, ""),'NULL'));
							$arrnum = array_replace($arrnum,array_fill_keys(array_keys($arrnum, ""),'NULL'));
							$stxt=implode(", ",$arrtxt);
							$sdate=implode(", ",$arrdate);
							$sint=implode(", ",$arrint);
							$snum=implode(", ",$arrnum);
							$scc="'$userEC','$userPC','$userCC',";
							$sqlket=$stxt.", ".$sint.", ".$snum.", ".$sdate;
							$sqlinsdesc="'N','$xlsfile','A','$user',GETDATE(),'$user',GETDATE()";		
														
							$sqlgetcountseqn = "SELECT ISNULL(MAX(Detail_Seqn),0) as maxseqn FROM (";
							$sqlgetcountseqn .= " SELECT Detail_Seqn FROM dbo.Template_Upload_Detail";
							$sqlgetcountseqn .= " WHERE Doc_Type='TNH' AND Tmp_Folder='$idfolder' AND Tmp_EC_Owner='$userEC' AND Tmp_PC_Owner='$userPC' AND Tmp_CC_Owner='$userCC' AND Tmp_Class_CC_Owner='$userCC_Class'";
							$sqlgetcountseqn .= " AND DP_Group_Code='$groupcode' AND DP_Detail_Code='$detailcode'";
							$sqlgetcountseqn .= " UNION ALL";
							$sqlgetcountseqn .= " SELECT Detail_Seqn FROM dbo.Trx_Land_Detail";
							$sqlgetcountseqn .= " WHERE Doc_Type='TNH' AND Land_Folder='$idfolder' AND Land_EC_Owner='$userEC' AND Land_PC_Owner='$userPC' AND Land_CC_Owner='$userCC' AND Land_Class_CC_Owner='$userCC_Class'";
							$sqlgetcountseqn .= " AND DP_Group_Code='$groupcode' AND DP_Detail_Code='$detailcode'";
							$sqlgetcountseqn .= ") seqsrc";
							$rescountseqn = runSQL_srv_amecs_trans($sqlgetcountseqn);
							$rowcountseqn = $rescountseqn->fetch(PDO::FETCH_ASSOC);
							$seqn = ((int)$rowcountseqn['maxseqn']) + 1;
							//$sqlall=$i."-".$sidfolder."-".$sgroup."-".$stype."-".$dpgroupndetail;
							$sqlall="insert into dbo.Template_Upload_Detail_Bridge values";
							//$sqlall.="(".$sidfolder.$sgroup.$stype.$sqlket.",".$ssrc_path.$origdoc.$sqlinsdesc.");"; ////without EC_Owner,PC_Owner,CC_Owner, 
							$bridgeLinkPath = ($tmpFilePath<>'' ? $tmpFilePath : ($src_path<>'' ? str_replace("'", "", $src_path) : $networkShare));
							$bridgeLinkPath = str_replace("'", "", $bridgeLinkPath);
							$docAuthVal = trim($origdoc, " ,'\"");
							$sqltmpdetailins="insert into dbo.Template_Upload_Detail values";
							$sqltmpdetailins.="('TNH','".$idfolder."','$userEC','$userPC','$userCC','$userCC_Class','".$groupcode."','".$detailcode."',";
							$sqltmpdetailins.=$seqn.",'DOC',".$sqlket.",'".$bridgeLinkPath."','".$docAuthVal."','A','$user',GETDATE(),'$user',GETDATE());";
							$sqlall.="(".$sidfolder.$sgroup.$stype.$seqn.", ".$scc.$sqlket.",'".$bridgeLinkPath."',".$origdoc.$sqlinsdesc.");";
							//if(($errordef[$idfolder]['error_diff_folder']<1)&&($errordef[$idfolder]['errordpgroup']<1)&&($errordef[$idfolder]['errordpdetail']<1)&&($errordp[$idfolder][$dpgroupndetail][$i]['errordate']<1)&&($errordp[$idfolder][$dpgroupndetail][$i]['errortext']<1)&&($errordp[$idfolder][$dpgroupndetail][$i]['errornum']<1)&&($errordp[$idfolder][$dpgroupndetail][$i]['errorfile']<1)){
							if(($errordef[$idfolder]['error_diff_folder']<1)){
								if(isset($errordef[$idfolder]['errorPC']) && (int)$errordef[$idfolder]['errorPC']>0){
									if(!in_array($idfolder, $skippedfolder, true)){
										array_push($skippedfolder,$idfolder);
									}
									$errordef[$idfolder]['errorheader']='Skip insert untuk '.$idfolder.' karena Data Proyek tidak ditemukan.';
									continue;
								}
								$sqlcheckheaderdp="select count(*) as jum from dbo.Template_Upload_Header where Doc_Type='TNH' and Tmp_Folder='".$idfolder."'";
								$rescheckheaderdp=runSQL_srv_amecs_trans($sqlcheckheaderdp);
								$rowcheckheaderdp=$rescheckheaderdp->fetch(PDO::FETCH_ASSOC);
								if((int)$rowcheckheaderdp['jum']<1){
									if(isset($headerSqlByFolder[$idfolder]) && trim($headerSqlByFolder[$idfolder])!==''){
										try{
											runSQL_srv_amecs($headerSqlByFolder[$idfolder]);
										}
										catch(Exception $e){
											array_push($skippedfolder,$idfolder);
											$errordef[$idfolder]['errorheader']='Template_Upload_Header insert failed for '.$idfolder.': '.$e->getMessage();
											file_put_contents("uploads/header_error.txt", "[DataPendukung] ".$errordef[$idfolder]['errorheader']."\nSQL: ".$headerSqlByFolder[$idfolder]."\n", FILE_APPEND | LOCK_EX);
											continue;
										}
										$rescheckheaderdp=runSQL_srv_amecs_trans($sqlcheckheaderdp);
										$rowcheckheaderdp=$rescheckheaderdp->fetch(PDO::FETCH_ASSOC);
									}
								}
								if((int)$rowcheckheaderdp['jum']<1){
									array_push($skippedfolder,$idfolder);
									$errordef[$idfolder]['errorheader']='Template_Upload_Header missing for '.$idfolder.'. Detail/Bridge skipped.';
									continue;
								}
								//runSQL_srv_amecs_trans($sqlall);
								//if(!in_array($data[$i][1], $skippedfolder, true)) {
									$sqlcheckdetailbrdg="select count(*) as jum from dbo.Template_Upload_Detail_Bridge where Doc_Type='TNH' and Tmp_Folder='".$idfolder."'";
									//$sqlcheckdetailbrdg.=" and Flow_Type='UPL' and DP_Group_Code='".$groupcode."' and DP_Detail_Code='".$detailcode."' and Tmp_Col_Varchar1=".$arrtxt[0]." and Tmp_Col_Varchar2=".$arrtxt[1];
									if($arrtxt[0]=='NULL'){
										if($arrtxt[1]=='NULL'){
											$sqlcheckdetailbrdg.=" and Flow_Type='DOC' and DP_Group_Code='".$groupcode."' and DP_Detail_Code='".$detailcode."' and Tmp_Col_Varchar1 is NULL and Tmp_Col_Varchar2 is NULL";
										}
										else{
											$sqlcheckdetailbrdg.=" and Flow_Type='DOC' and DP_Group_Code='".$groupcode."' and DP_Detail_Code='".$detailcode."' and Tmp_Col_Varchar1 is NULL and Tmp_Col_Varchar2=".$arrtxt[1];
										}
									}
									else{
										if($arrtxt[1]=='NULL'){
											$sqlcheckdetailbrdg.=" and Flow_Type='DOC' and DP_Group_Code='".$groupcode."' and DP_Detail_Code='".$detailcode."' and Tmp_Col_Varchar1=".$arrtxt[0]." and Tmp_Col_Varchar2 is NULL";
										}
										else{
											$sqlcheckdetailbrdg.=" and Flow_Type='DOC' and DP_Group_Code='".$groupcode."' and DP_Detail_Code='".$detailcode."' and Tmp_Col_Varchar1=".$arrtxt[0]." and Tmp_Col_Varchar2=".$arrtxt[1];
										}
									}
									//$sqlcheckdetailbrdg.=" and Flow_Type='UPL' and DP_Group_Code='".$groupcode."' and DP_Detail_Code='".$detailcode."' and Tmp_Col_Varchar1=".$arrtxt[0]." and Tmp_Col_Varchar2=".$arrtxt[1];
									$rescheckdetailbrdg=runSQL_srv_amecs_trans($sqlcheckdetailbrdg);
									//$querybrdg = $conn_sql_amecs_trans->prepare($sqlcheckdetailbrdg);
									//$querybrdg->execute();
									$rowcheckdetailbrdg=$rescheckdetailbrdg->fetch( PDO::FETCH_ASSOC );
									//file_put_contents("uploads/sqldetail.txt", $sqlall."\n", FILE_APPEND | LOCK_EX);

									// INI UNTUK CEK DUPLICATE DETAIL
									
									// if($rowcheckdetailbrdg['jum']==0){
										//file_put_contents("uploads/sqldetail.txt", $sqlall."\n", FILE_APPEND | LOCK_EX);
										// try{							
											// echo '<pre>' . htmlspecialchars($sqlall) . '</pre>';
											if(($groupcode=='')||($detailcode=='')){
												// Group/Type for this row never resolved (flagged via errordpgroup/
												// errordpdetail above, which now also count toward $numerror) - skip
												// the bridge insert for this row only, but record it in $detailList
												// so it's visible in the error table instead of vanishing silently.
												// Do NOT push $idfolder into $skippedfolder here: doing so would
												// exclude every OTHER valid row of this same folder from the final
												// Trx_Land_Detail/Attach promotion later.
												$unresolvedDesc = ($groupcode=='') ? $errordef[$idfolder]['errordpgroup'] : $errordef[$idfolder]['errordpdetail'];
												$detailList[]=array(
													'folder' => $idfolder,
													'type' => 'Detail',
													'group' => $dgroupx.($dtypex!=='' ? ' / '.$dtypex : ''),
													'file' => '-',
													'status' => 'Gagal',
													'error' => $unresolvedDesc
												);
											}
											else{
												try {
													runSQL_srv_amecs($sqltmpdetailins);
													runSQL_srv_amecs($sqlall);
												} catch(Exception $e) {
													file_put_contents("uploads/bridge_error.txt", "Row $i: ".$e->getMessage()."\nSQL: $sqlall\n", FILE_APPEND | LOCK_EX);
													$errordef[$idfolder]['errorbridge'] = 'Detail/Bridge insert failed row '.$i.': '.$e->getMessage();
													$numerror++;
												}
											}
											//$statement2 = $conn_sql_amecs_trans->prepare($sqlall);
											//$statement2->execute();
									// 	}
									// 	catch(Exception $e) {
									// 		//$log.='Error Row '.$i.' : '.$e->getMessage().'<br>';
									// 		//$log.='Kesalahan data pendukung di baris '.$i.'<br>';
									// 		array_push($skippedfolder,$idfolder);
									// 		$errordef[$idfolder]['errorheader']='Error : '.$e->getMessage()." -- QRY = ".$sqlall;
									// 	}
									// }
									// INI UNTUK CEK DUPLICATE DETAIL
								//}
							}						
						}
					}
					$numrows=$jum;
					/* $sqcntfile="select count(*) as jumlog from dbo.Template_Log_Status where Doc_Type='TNH' and Tmp_File_Name='".$_POST['filename']."' and Tmp_Sheet_Name='Data Pendukung'";
					$rescntfile=runSQL_srv_amecs_trans($sqcntfile);
					$rowcntfile=$rescntfile->fetch( PDO::FETCH_ASSOC );
					$fileseqn=$rowcntfile['jumlog']+1; */
					// Validasi jumlah: baris Data Pendukung di Excel harus sama dengan jumlah yang
					// benar-benar tersimpan di Template_Upload_Detail untuk run ini (UE+DTE hari ini).
					$sqlcountstageddetail="select count(*) as jum from dbo.Template_Upload_Detail where UE='".$user."' and CONVERT(date,DTE)=CONVERT(date,GETDATE())";
					$rescountstageddetail=runSQL_srv_amecs_trans($sqlcountstageddetail);
					$rowcountstageddetail=$rescountstageddetail->fetch(PDO::FETCH_ASSOC);
					$countStagedDetail=(int)$rowcountstageddetail['jum'];
					if($countStagedDetail !== $jum){
						$errordef['GLOBAL']['errorcountdetail']='Jumlah baris Data Pendukung di Excel ('.$jum.') tidak sama dengan jumlah data di Template_Upload_Detail ('.$countStagedDetail.').';
						$detailList[]=array('folder'=>'-','type'=>'Detail','group'=>'-','file'=>'-','status'=>'Gagal','error'=>$errordef['GLOBAL']['errorcountdetail']);
						$numerror++;
					}
					if($numerror>0){
						$stupl='F';
					}
					else{
						$stupl='C';
					}
					$sqllogst="INSERT INTO dbo.Template_Log_Status values ('TNH', '".$_POST['filename']."', 'Data Pendukung', $fileseqn, 'DOC', GETDATE(), $numrows, $numerror, '$stupl', 'A', '$user', GETDATE(), '$user', GETDATE())";
					runSQL_srv_amecs_trans($sqllogst);
				}			
				//dbclose_sql_amecs_trans();
			}
			/* $log.='File yang diproses  : '.$_POST['filename'].'<br>';
			$log.='Tanggal diproses  : '.date('d-M-Y H:i').'<br>';
			$log.='Total Folder : '.count($listfolder).'<br>';
			$proc = count($arrfolder) - count($skippedfolder);
			//$log.='Jumlah Folder yang diproses : '.$proc.'<br>';
			//$log.='Jumlah Folder yang diskip : '.count($skippedfolder).'<br><br>';
			foreach(array_keys($arrfolder) as $idfolder){
				if((is_array($arrfolder[$idfolder]))&&(!in_array($idfolder, $skippedfolder, true))&&(in_array($idfolder, $listfolder, true))){
					if(!isset($arrfolder[$idfolder]['success'])){
						$arrfolder[$idfolder]['success']=0;
					}
					$log.='ID Folder : '.$idfolder.'<br>';
					$log.='Total File : '.$arrfolder[$idfolder]['numfile'].'<br>';
					$log.='Downloaded File : '.$arrfolder[$idfolder]['success'].'<br>';
					$log.='Failed Download : '.$arrfolder[$idfolder]['failed'].'<br><br>';
					//$log.='Error Log : <br>'.$arrfolder[$idfolder]['logcelltype'].'<br><br>';
					//$log.='Error Log : <br>';
					foreach(array_keys($arrfolder[$idfolder]) as $idgroup){
						if(is_array($arrfolder[$idfolder][$idgroup])){
							foreach(array_keys($arrfolder[$idfolder][$idgroup]) as $idtype){
								//$log.= 'Data error : '.$idgroup.'-'.$idtype.'<br>';
								$log.= 'Data error : '.$idgroup.'<br>';
								$log.=$arrfolder[$idfolder][$idgroup][$idtype]['logcelldesc'];
							}
							$log.='<br>';
						}
					}
					$log.='<br>';
				}
			}
			$log.='Folder yang bermasalah : <br>';
			foreach(array_keys($arrfolder) as $idfolder){
				if(in_array($idfolder, $skippedfolder, true)){
					$log.='ID Folder : '.$idfolder.'<br>';
					foreach(array_keys($errordef[$idfolder]) as $errornya){
						if($errordef[$idfolder][$errornya]>0){
							$log.='Error : '.$errornya.'<br>';
						}
						if($errornya=='errordup'){
							$log.='Error : '.$errordef[$idfolder]['errordup'].'<br>';
						}
						if($errornya=='errorheader'){
							$log.='Error : '.$errordef[$idfolder]['errorheader'].'<br>';
						}
					}
				}
				
			}
			foreach(array_keys($difffolder) as $idfolder){
				$log.='ID Folder : '.$difffolder[$idfolder].'<br>';
				$log.='Error : Beda ID Folder dengan Data Header<br>';			
			} */
		// echo "kesini";die;
		// INI YANG ERROR ($errordateDP<1)&&
		// INI YANG HARUS DIUBAH
		// if(($errordate<1)&&($errornum<1)&&($errorsli<1)&&($errorPT<1)&&($errorPC<1)&&($errorprovince<1)&&($errorcitykab<1)&&($errorkecamatan<1)&&($errorkelurahan<1)&&($errormandatory<1)&&($errordateDP<1)&&($errornumDP<1)&&($errortextDP<1)&&($errorfileDP<1)&&($errorDPHeader<1)&&($errorDPDetail<1)&&($errorDPColumn<1)){
		if(($errormandatory<1)){
			// echo "<br>MASUK KESINI<br>";die;
		// if(($errorsli<1)&&($errorPT<1)&&($errorPC<1)&&($errorprovince<1)&&($errorcitykab<1)&&($errorkecamatan<1)&&($errorkelurahan<1)&&($errormandatory<1)&&($errordateDP<1)&&($errornumDP<1)&&($errortextDP<1)&&($errorfileDP<1)&&($errorDPHeader<1)&&($errorDPDetail<1)&&($errorDPColumn<1)){
		// if(($errordate<1)){
				// echo "kesini awal";die;
				//$conn_sql_amecs_trans->commit();
				//dbclose_sql_amecs_trans();
				//$arr_content['percent'] = 100;
				//$arr_content['message'] = "Done<br>";
				//insert into land header from tmp header, and tmp_detail from bridge
					
				//$arr_content['message']. = "Processing Data and Downloading File..<br>";				
				$processfolders=array_values(array_diff($listfolder, $skippedfolder));
				if(empty($processfolders)){
					$processfolders=array('__NO_VALID_FOLDER__');
				}
				$allfolder=array();
				$sqlcntheader="select count(*) as jumtmpheader from dbo.Template_Upload_Header where Tmp_Folder in(";
				foreach ($processfolders as $key=>$item)
				{
					$allfolder[$key]="'".$item."'";
				}
				$sqlcntheader.=implode(",",$allfolder);
				$sqlcntheader.=") and Tmp_File_Name='$xlsfile'";
				$rescntheader=runSQL_srv_amecs_trans($sqlcntheader);				
				$rowcntheader=$rescntheader->fetch( PDO::FETCH_ASSOC );
				$cntheader=$rowcntheader['jumtmpheader'];
				$initjum=1;
				$allfolder=array();
				$sqltmpheader="select * from dbo.Template_Upload_Header where Tmp_Folder in(";
				foreach ($processfolders as $key=>$item)
				{
					$allfolder[$key]="'".$item."'";
				}
				$sqltmpheader.=implode(",",$allfolder);
				$sqltmpheader.=") and Tmp_File_Name='$xlsfile'";
				//$log.=$sqltmpheaders.'<br>';
				//$sqltmpheader="select * from dbo.Template_Upload_Header where Doc_Type='TNH'";
				$restmpheader=runSQL_srv_amecs_trans($sqltmpheader);
				//$i=1;
				// echo "<b>Template Header:</b> <br>".$sqltmpheader."<br>";
				while($rowtmpheader=$restmpheader->fetch( PDO::FETCH_ASSOC )){
						$pct = min(99, intval($initjum/$cntheader * 100));
						$arr_content['percent'] = $pct;
						//$i=1;
						$sqlchecklandheader="select count(*) as jumlandheader from dbo.Trx_Land_Header where Doc_Type='TNH' and Land_Folder='".$rowtmpheader['Tmp_Folder']."'";
						// echo "<b>Check Land Header:</b> <br>".$sqlchecklandheader."<br>";
						$reschecklandheader=runSQL_srv_amecs_trans($sqlchecklandheader);					
						$rowchecklandheader=$reschecklandheader->fetch( PDO::FETCH_ASSOC );
						$sqlinslandheader="insert into dbo.Trx_Land_Header values";
						//$sqlinslandheader.="('TNH','".$rowtmpheader['Tmp_Folder']."','".$rowtmpheader['Flow_Type']."','$da_loc','".$rowtmpheader['Tmp_Doc_Group']."','".$rowtmpheader['Tmp_Doc_Group_Name']."',"; //without EC_Owner,PC_Owner,CC_Owner, CC_Class
						$sqlinslandheader.="('TNH','".$rowtmpheader['Tmp_Folder']."','$userEC','$userPC','$userCC','$userCC_Class','".$rowtmpheader['Flow_Type']."','JKT01','".$rowtmpheader['Tmp_Doc_Group']."','".$rowtmpheader['Tmp_Doc_Group_Name']."',";
						//$sqlinslandheader.="'".$rowtmpheader['Tmp_DIN']."','".$rowtmpheader['Tmp_EC_Owner']."','".$rowtmpheader['Tmp_PC_Owner']."','".$rowtmpheader['Tmp_EC_Loc']."','".$rowtmpheader['Tmp_PC_Loc']."',";//without '$userEC','$userPC','$userCC','$userCC_Class'
						$sqlinslandheader.="'".$rowtmpheader['Tmp_DIN']."','".$rowtmpheader['Tmp_EC_Loc']."','".$rowtmpheader['Tmp_PC_Loc']."',";
						$sqlinslandheader.="'".$rowtmpheader['Tmp_Desc']."','".$rowtmpheader['Tmp_Loc_File']."','".$rowtmpheader['Tmp_Floor_File']."','".$rowtmpheader['Tmp_Cabinet_File']."','".$rowtmpheader['Tmp_Drawer_File']."',";
											$tmpDesa=trim((string)$rowtmpheader['Tmp_Desa']);
											$tmpDesa=preg_replace('/[\x00-\x1F\x7F\xA0]/u', '', $tmpDesa);
											$isPlaceholderTmpDesa = ($tmpDesa==='' || $tmpDesa==='-' || $tmpDesa==='–' || $tmpDesa==='—');
											$landDesaSql = ($isPlaceholderTmpDesa ? "NULL" : "'".str_replace("'", "''", $tmpDesa)."'");
											$sqlinslandheader.="'".$rowtmpheader['Tmp_Folder_No_File']."','".$rowtmpheader['Tmp_SLI']."','".$rowtmpheader['DTE']."','".$rowtmpheader['Tmp_Street']."','-',".$landDesaSql.",";
						$sqlinslandheader.="'".$rowtmpheader['Tmp_Kec']."','".$rowtmpheader['Tmp_Kel']."','".$rowtmpheader['Tmp_City_Kab']."','".$rowtmpheader['Tmp_City_Kab_Name']."','".$rowtmpheader['Tmp_RT']."',";
						$sqlinslandheader.="'".$rowtmpheader['Tmp_RW']."','".$rowtmpheader['Tmp_Province']."','".$rowtmpheader['Tmp_Blok']."','".$rowtmpheader['Tmp_Area']."','".$rowtmpheader['Tmp_Field_Map_No']."','".$rowtmpheader['Tmp_PIC_Owner']."',";
						$sqlinslandheader.="'-','".$rowtmpheader['Tmp_Issued_Date']."','".$rowtmpheader['Tmp_Expired_Date']."','-','-','-','".$rowtmpheader['Tmp_Level']."','-','".$rowtmpheader['Tmp_Folder_Ref']."',";
						$sqlinslandheader.="'".$rowtmpheader['Tmp_Class']."','".$rowtmpheader['Tmp_Group']."','".$rowtmpheader['Tmp_Model']."','".$rowtmpheader['Tmp_Loc_Doc']."','".$rowtmpheader['Tmp_Doc_No_DKM']."',";
						$sqlinslandheader.="'A','$username',GETDATE(),'$user',GETDATE());";										
						//$sqlinsdacoll="insert into dbo.Trx_DA_Collection_Doc values('TNH','".$rowtmpheader['Tmp_Folder']."','$userEC','$userPC','$userCC','$userCC_Class','".$rowtmpheader['Tmp_Folder']."','DOC','JKT01','".$rowtmpheader['DTE']."','A','$user',GETDATE(),'$user',GETDATE());"; //old DA_Coll structure
						//$sqlinsdacoll="insert into dbo.Trx_DA_Collection_Doc values('TNH','".$rowtmpheader['Tmp_Folder']."','$userEC','$userPC','$userCC','$userCC_Class','".$rowtmpheader['Tmp_Folder']."','DOC','JKT01','".$rowtmpheader['DTE']."','A','$user',GETDATE(),'$user',GETDATE());";
						$sqlinsdacoll="insert into dbo.Trx_DA_Collection_Doc values('TNH','".$rowtmpheader['Tmp_Folder']."','$userEC','$userPC','$userCC','$userCC_Class','DOC','JKT01','".$rowtmpheader['DTE']."','A','$username',GETDATE(),'$username',GETDATE());";
						// echo "keisni";die;
						// echo '<pre>' . htmlspecialchars($sqlinsdacoll) . '</pre>';
						// echo '<pre>' . htmlspecialchars($sqlinsdacoll) . '</pre>';
						// echo '<pre>' . htmlspecialchars($sqlinslandheader) . '</pre>';
						if($rowchecklandheader['jumlandheader']==0 || $rowchecklandheader['jumlandheader']==1){
							// echo 'kesini jumlandheader';
							//file_put_contents("uploads/sqllandheader.txt", $sqlinslandheader."\n", FILE_APPEND | LOCK_EX);
							if($rowchecklandheader['jumlandheader']==0){
								try{
									// INI TRX LAND HEADER
									// echo "bener kesini";die;
									runSQL_srv_amecs_trans($sqlinsdacoll);
									runSQL_srv_amecs_trans($sqlinslandheader);
									// echo '<pre>' . htmlspecialchars($sqlinslandheader) . '</pre>';
									//$statement = $conn_sql_amecs_trans->prepare($sqlinslandheader);
									//$statement->execute();
									//file_put_contents("uploads/sqllandheader.txt", $sqlinslandheader."\n", FILE_APPEND | LOCK_EX);
								}
								catch(Exception $e) {
									//$log.='Error : '.$e->getMessage().'<br>';
									//$log.='Kesalahan data header tanah di ID : '.$idfolder.'<br>';
									//array_push($skippedfolder,$idfolder);
									array_push($skippedfolder,$idfolder);
									$errordef[$idfolder]['errorheader']='Error : '.$e->getMessage()." -- QRY = ".$sqlinslandheader;
								}
							}
							else{
								// Header sudah ada: pakai nilai terbaru dari Excel untuk kolom yang berbeda
								$updFolder=$rowtmpheader['Tmp_Folder'];
								try{
									$hdrchanges=updateLandHeaderFromTmp($rowtmpheader,$updFolder,$username,$userEC,$userPC,$userCC);
									if(!empty($hdrchanges)){
										$parts=array();
										foreach($hdrchanges as $c=>$v){
											$parts[]=$c.' ('.$v[0].' → '.$v[1].')';
										}
										$headerUpdateLog[$updFolder]='Header diperbarui: '.implode(', ',$parts);
									}
								}
								catch(Exception $e){
									array_push($skippedfolder,$updFolder);
									$errordef[$updFolder]['errorheader']='Update header gagal untuk '.$updFolder.': '.$e->getMessage();
								}
							}
							//$statement3 = $conn_sql_amecs_trans->prepare($sqlinslandheader);
							//$statement3->execute();
							$sqlcntseqn="select Tmp_Folder,DP_Group_Code,DP_Detail_Code,count(*) as jumseqn from dbo.Template_Upload_Detail_Bridge";
							$sqlcntseqn.=" where Tmp_Folder='".$rowtmpheader['Tmp_Folder']."' and Doc_Type='TNH' group by Tmp_Folder,DP_Group_Code,DP_Detail_Code";
							$rescntseqn=runSQL_srv_amecs_trans($sqlcntseqn);
							// echo "<b>Count BRIDGE:</b> <br>".$sqlcntseqn."<br><br>";
							//$querybrdg3 = $conn_sql_amecs_trans->prepare($sqlcntseqn);
							//$querybrdg3->execute();
							while($rowcntseqn=$rescntseqn->fetch( PDO::FETCH_ASSOC )){
								$cntseqn=$rowcntseqn['jumseqn'];
								$sqlchkmaxseqndet="select max(Detail_Seqn) as maxseqn from dbo.Template_Upload_Detail where Doc_Type='TNH' and Tmp_Folder='".$rowtmpheader['Tmp_Folder']."' ";
								$sqlchkmaxseqndet.="and DP_Group_Code='".$rowcntseqn['DP_Group_Code']."' and DP_Detail_Code='".$rowcntseqn['DP_Detail_Code']."'";
								$reschkmaxseqndet=runSQL_srv_amecs_trans($sqlchkmaxseqndet);
								$rowchkmaxseqndet=$reschkmaxseqndet->fetch( PDO::FETCH_ASSOC );
								//$log.=$sqlchkmaxseqndet.'<br>';
									$seq = 0;
									if($rowchkmaxseqndet && $rowchkmaxseqndet['maxseqn'] !== null){
										$seq = (int)$rowchkmaxseqndet['maxseqn'];
									}
									// Continue from the latest stored seqn for this folder/group/detail.
									$baseSeqForGroup = $seq;
							//$log.='DP Group Code = '.$rowcntseqn['DP_Group_Code'].' dan DP Detail Code = '.$rowcntseqn['DP_Detail_Code'].' dan cntseqn = '.$cntseqn.' dan i = '.$i.' dan max seqn = '.$rowchkmaxseqndet['maxseqn'].'<br>';
								// Semua baris bridge untuk folder/group/detail ini diproses, termasuk yang
								// sudah pernah diupload sebelumnya (fisik maupun di Trx_Land_Attach) - re-upload
								// data yang sudah ada diperbolehkan, dan akan dibedakan lewat Detail_Seqn baru
								// (di bawah) serta suffix _2/_3/dst pada nama file fisik.
								$sqltmpbridge="select * from dbo.Template_Upload_Detail_Bridge where Doc_Type='TNH' and Tmp_Folder='".$rowtmpheader['Tmp_Folder']."'";
								$sqltmpbridge.=" and Flow_Type='DOC' and DP_Group_Code='".$rowcntseqn['DP_Group_Code']."' and DP_Detail_Code='".$rowcntseqn['DP_Detail_Code']."'";
								// echo "<b>INI TMP BRIDGE:</b> <br>".$sqltmpbridge."<br><br>";
								$restmpbridge=runSQL_srv_amecs_trans($sqltmpbridge);
								$bridgeRows=array();
								while($rowtmpbridge=$restmpbridge->fetch( PDO::FETCH_ASSOC )){
									$bridgeRows[]=$rowtmpbridge;
								}
								foreach($bridgeRows as $rowtmpbridge){
									$origSeq = (int)$rowtmpbridge['Detail_Seqn'];
									$sqlCheckAttachSeq="select count(*) as jum from dbo.Trx_Land_Attach where Doc_Type='TNH' and Land_Folder='".$rowtmpbridge['Tmp_Folder']."'";
									$sqlCheckAttachSeq.=" and EC_Owner='$userEC' and PC_Owner='$userPC' and CC_Owner='$userCC' and Class_CC_Owner='$userCC_Class'";
									$sqlCheckAttachSeq.=" and DP_Group_Code='".$rowtmpbridge['DP_Group_Code']."' and DP_Detail_Code='".$rowtmpbridge['DP_Detail_Code']."'";
									$sqlCheckAttachSeq.=" and Detail_Seqn=".$origSeq." and Attach_Seqn=1";
									$resCheckAttachSeq=runSQL_srv_amecs_trans($sqlCheckAttachSeq);
									$rowCheckAttachSeq=$resCheckAttachSeq->fetch(PDO::FETCH_ASSOC);
									if((int)$rowCheckAttachSeq['jum']>0){
										// Detail_Seqn dari bridge ini sudah dipakai record Trx_Land_Attach yang ada
										// (data sudah pernah diupload). Re-upload diizinkan, pakai Detail_Seqn baru
										// agar tidak bentrok dengan record lama.
										$baseSeqForGroup++;
										$seq = $baseSeqForGroup;
									}
									else{
										$seq = $origSeq;
										if($seq > $baseSeqForGroup){
											$baseSeqForGroup = $seq;
										}
									}
									// echo "<b>QUERY sqlinstmpdetail</b> :<br>".$sqlinstmpdetail."<br>";
									// $sqlcheckdetail="select count(*) as jum from dbo.Template_Upload_Detail where Doc_Type='TNH' and Tmp_Folder='".$rowtmpbridge['Tmp_Folder']."'";
									// $sqlcheckdetail.=" and Flow_Type='DOC' and DP_Group_Code='".$rowtmpbridge['DP_Group_Code']."' and DP_Detail_Code='".$rowtmpbridge['DP_Detail_Code']."' and Tmp_Col_Varchar1='".$rowtmpbridge['Tmp_Col_Varchar1']."'";
									// $sqlcheckdetail.=" and Tmp_Col_Varchar2='".$rowtmpbridge['Tmp_Col_Varchar2']."' and Tmp_Link_Path='".$rowtmpbridge['Tmp_Link_Path']."'";
									// $rescheckdetail=runSQL_srv_amecs_trans($sqlcheckdetail);
									// $rowcheckdetail=$rescheckdetail->fetch( PDO::FETCH_ASSOC );
									$sqldpcol="select * from ST_DP_Column where Doc_Type='TNH' and DP_Group_Code='".$rowtmpbridge['DP_Group_Code']."' and DP_Detail_Code='".$rowtmpbridge['DP_Detail_Code']."'";
									$resdpcol=runSQL_srv_amecs_trans($sqldpcol);						
									// $log.=$sqlcheckdetail.'<br>';
									//$log.=$i.'-'.$sqlinstmpdetail.'<br>';
									// echo "kesini";die;
									// if($rowcheckdetail['jum']==0){
										$ndcgrp=get_DP_Detail_Name('TNH',$rowtmpbridge['DP_Group_Code'],$rowtmpbridge['DP_Detail_Code']);
										//$ndcgrp=$dcgrp['Doc_Group_Name'];
										$ndcgrp=str_replace("/","-",$ndcgrp);
										while($rowdpcol=$resdpcol->fetch( PDO::FETCH_ASSOC )){
										
										//file_put_contents("uploads/sqldpcol.txt", $sqldpcol."\n", FILE_APPEND | LOCK_EX);
										//$sqlinslanddet="insert into dbo.Trx_Land_Detail values('TNH','".$rowtmpbridge['Tmp_Folder']."','".$rowtmpbridge['DP_Group_Code']."','";// without'$userEC','$userPC','$userCC','$userCC_Class'
										$sqlinslanddet="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','".$rowtmpbridge['Tmp_Folder']."','".$rowtmpbridge['DP_Group_Code']."','";
										$sqlinslanddet.=$rowtmpbridge['DP_Detail_Code']."','".$rowdpcol['Col_Name1']."',".$seq.",'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',";
										if(strpos($rowdpcol['Col_Setup'],'Varchar')){
											$sqlinslanddet.=($rowtmpbridge[$rowdpcol['Col_Setup']]?"'".$rowtmpbridge[$rowdpcol['Col_Setup']]."'":'NULL').",NULL,NULL,NULL,'-',".($rowtmpbridge['Tmp_Doc_Auth']?"'".$rowtmpbridge['Tmp_Doc_Auth']."'":'NULL').",'I','A','$username',GETDATE(),'$username',GETDATE());";
											//$sqlinslanddet.=($rowdpcol['Col_Setup']?"'".$rowdpcol['Col_Setup']."'":'NULL').",NULL,NULL,NULL,'-','A','$user',GETDATE(),'$user',GETDATE());";
										}
										else if(strpos($rowdpcol['Col_Setup'],'Integer')){
											$sqlinslanddet.="NULL,".($rowtmpbridge[$rowdpcol['Col_Setup']]?$rowtmpbridge[$rowdpcol['Col_Setup']]:'NULL').",NULL,NULL,'-',".($rowtmpbridge['Tmp_Doc_Auth']?"'".$rowtmpbridge['Tmp_Doc_Auth']."'":'NULL').",'I','A','$username',GETDATE(),'$username',GETDATE());";
											//$sqlinslanddet.="NULL,".($rowdpcol['Col_Setup']?$rowdpcol['Col_Setup']:'NULL').",NULL,NULL,'-','A','$user',GETDATE(),'$user',GETDATE());";
										}
										else if(strpos($rowdpcol['Col_Setup'],'Numeric')){
											$sqlinslanddet.="NULL,NULL,".($rowtmpbridge[$rowdpcol['Col_Setup']]?$rowtmpbridge[$rowdpcol['Col_Setup']]:'NULL').",NULL,'-',".($rowtmpbridge['Tmp_Doc_Auth']?"'".$rowtmpbridge['Tmp_Doc_Auth']."'":'NULL').",'I','A','$username',GETDATE(),'$username',GETDATE());";
											//$sqlinslanddet.="NULL,NULL,".($rowdpcol['Col_Setup']?$rowdpcol['Col_Setup']:'NULL').",NULL,'-','A','$user',GETDATE(),'$user',GETDATE());";
										}
										else if(strpos($rowdpcol['Col_Setup'],'Datetime')){
											$sqlinslanddet.="NULL,NULL,NULL,".($rowtmpbridge[$rowdpcol['Col_Setup']]?"'".$rowtmpbridge[$rowdpcol['Col_Setup']]."'":'NULL').",'-',".($rowtmpbridge['Tmp_Doc_Auth']?"'".$rowtmpbridge['Tmp_Doc_Auth']."'":'NULL').",'I','A','$username',GETDATE(),'$username',GETDATE());";
											//$sqlinslanddet.="NULL,NULL,NULL,".($rowdpcol['Col_Setup']?"'".$rowdpcol['Col_Setup']."'":'NULL').",'-',".($rowtmpbridge['Tmp_Doc_Auth']?"'".$rowtmpbridge['Tmp_Doc_Auth']."'":'NULL').",'A','$user',GETDATE(),'$user',GETDATE());";
										}
										file_put_contents("uploads/sqllanddet.txt", $sqlinslanddet."\n", FILE_APPEND | LOCK_EX);
										$response = ['query' => $sqlinslanddet];
										// echo json_encode($response);
										// exit;
										// echo '<pre>' . htmlspecialchars($sqlinslanddet) . '</pre>';
										// echo 'kesini sqlinslanddet';
										try{
											runSQL_srv_amecs_trans($sqlinslanddet);
											//$statement = $conn_sql_amecs_trans->prepare($sqlinslanddet);
											//$statement->execute();
										}
										catch(Exception $e) {
											//$log.='Error : '.$e->getMessage().'<br>';
											//$log.='Kesalahan data header tanah di ID : '.$idfolder.'<br>';
											array_push($skippedfolder,$idfolder);
											$errordef[$idfolder]['errorheader']='Error : '.$e->getMessage()." -- QRY = ".$sqlinslanddet;
										}
										//$statement5 = $conn_sql_amecs_trans->prepare($sqlinslanddet);
										//$statement5->execute();
										//$log.=$sqlinslanddet.'<br>';
										
									}
									// echo $sqlinslanddet.'<br>';
									$cols=get_Attach_ColName('TNH',$rowtmpbridge['DP_Group_Code'],$rowtmpbridge['DP_Detail_Code']);
									$colname=$cols['Col_Name1'];
									//$colref=$cols['Col_Setup'];
									//$log.=print_r($dcgrp).'<br>';					
									$tmpLinkPath = str_replace('/', '\\', $rowtmpbridge['Tmp_Link_Path']);
									$filenames=basename($tmpLinkPath);
									$info = new SplFileInfo($filenames);
									$filenamereal = $info->getBasename('.'.$info->getExtension());
									$fileext = strtolower($info->getExtension());
									if($fileext==''){
										$fileext = 'pdf';
									}
									$baseFileName = '';
									// $attachfilename = $filenames;
									//$filename = $idfolder.'-'.$ndcgrp.'.'.$info->getExtension();
									$newfilename=get_rename_format('TNH',$rowtmpbridge['DP_Group_Code'],$rowtmpbridge['DP_Detail_Code']);	
									// echo "<br>Attach File Name 2 : ".$newfilename."<br>";
									if($newfilename===null || $newfilename===''){
										$copyFolder = $rowtmpbridge['Tmp_Folder'];
										$errordesc=$msg['errordpcolumn']." (Group: ".$rowtmpbridge['DP_Group_Code'].", Type: ".$rowtmpbridge['DP_Detail_Code'].")";
										$errordef[$copyFolder]['errordpcolumn']=$errordesc;
										$arrfolder[$copyFolder]['failed']++;
										if(!in_array($copyFolder, $skippedfolder, true)){
											array_push($skippedfolder,$copyFolder);
										}
										$errorDPColumn++;
										$numerror++;
										$sqllogerr="INSERT INTO dbo.Template_Log_Error values ('TNH', '".$_POST['filename']."', $fileseqn, 'Data Pendukung','-','-', GETDATE(), '".$copyFolder."', 'DOC', '".$rowtmpbridge['DP_Group_Code']."','".$rowtmpbridge['DP_Detail_Code']."', '".$errordesc."', 'D', 'A', '$user', GETDATE(), '$user', GETDATE())";
										runSQL_srv_amecs_trans($sqllogerr);
										$detailList[]=array(
											'folder' => $copyFolder,
											'type' => 'Detail',
											'group' => $ndcgrp,
											'file' => '-',
											'status' => 'Gagal',
											'error' => $errordesc
										);
										continue;
									}
									else if($newfilename=='-'){
										$baseFileName = $filenamereal;
									}
									else{
										if(preg_match_all('/{(.*?)}/', $newfilename, $tmptxt)){
											foreach($tmptxt[1] as $intxt){
												$colref=get_Col_Excel_EQ($intxt);
												//$newfilename=findReplaceBrace($newfilename, $intxt, $data[$seq][$colref[$intxt]]);
												$newfilename=findReplaceBrace($newfilename, $intxt, $rowtmpbridge[$colref]);
											}
											$baseFileName=$newfilename;
										}
										else{
											$baseFileName=$newfilename;
										}
										$baseFileName=preg_replace('/[\\\\\/:*?"<>|]+/', '-', $baseFileName);
									}
									$baseFileName = preg_replace('/\.'.preg_quote($fileext, '/').'$/i', '', $baseFileName);
									$filenamenew = $baseFileName.'.'.$fileext;
									$attachfilename = $filenamenew;
									$baseFileName = preg_replace('/\.'.preg_quote($fileext, '/').'$/i', '', $baseFileName);
									$filenamenew = $baseFileName.'.'.$fileext;   // dipakai untuk copy file fisik
									$attachfilename = $baseFileName;             // dipakai untuk cek DB (tanpa ext)

									// Cari nama file yang belum dipakai untuk kombinasi folder/group/detail ini.
									// Re-upload data yang sama diizinkan - kalau nama dasar sudah dipakai, coba
									// _2, _3, dst sampai ketemu yang belum ada, alih-alih cuma mencoba _2 sekali.
									$dupeSuffixIdx = 1;
									while(true){
										$tryFileName = ($dupeSuffixIdx==1) ? $baseFileName : $baseFileName.'_'.$dupeSuffixIdx;
										$stmt_check_dupe_filename = "SELECT COUNT(*) AS cnt
																FROM dbo.Trx_Land_Attach
																WHERE Doc_Type='TNH'
																AND Land_Folder='".$rowtmpbridge['Tmp_Folder']."'
																AND DP_Group_Code='".$rowtmpbridge['DP_Group_Code']."'
																AND DP_Detail_Code='".$rowtmpbridge['DP_Detail_Code']."'
																AND Attach_File_Name='".$tryFileName."'";
										$res_check_dupe = runSQL_srv_amecs_trans($stmt_check_dupe_filename);
										$row_check_dupe = $res_check_dupe->fetch(PDO::FETCH_ASSOC);
										$dupe_count = $row_check_dupe['cnt'];
										if($dupe_count > 0){
											$dupeSuffixIdx++;
											continue;
										}
										$attachfilename = $tryFileName;
										break;
									}
									$filenamenew = $attachfilename.'.'.$fileext;   // dengan ext
									$filename_attach = $attachfilename;            // tanpa ext
									//$filepath = 'uploads/'.$filename;
									//$filepath = 'uploads/'.$rowtmpbridge['Tmp_Folder'];
									//$filepath = "P:\\\\".$rowtmpbridge['Tmp_Folder'];
									// if($dir_sep=="/"){
										// $srcpath = $doc_folderx.$dir_sep.'DA_TEMP'.$dir_sep.$rowtmpbridge['Tmp_Folder'];
										// $filepath = $doc_folderx.$dir_sep.'DA_FILES'.$dir_sep.$rowtmpbridge['Tmp_Folder'];
										//$filepath = $doc_folderx.$dir_sep.'DA_TEMP'.$dir_sep.$rowtmpbridge['Tmp_Folder'];
									// }
									// else{
										$dir_sep = "\\";
										$srcpath = $doc_folderx.$dir_sep.$userCC.'_TEMP'.$dir_sep.$rowtmpbridge['Tmp_Folder'];
										$filepath = $doc_folderx.$dir_sep.$userCC.$dir_sep.'TNH'.$dir_sep.$rowtmpbridge['Tmp_Folder'];
										$filepath_attach = "\\DA".$dir_sep.$userCC.$dir_sep.'TNH'.$dir_sep.$rowtmpbridge['Tmp_Folder']."\\";
										//$filepath = $doc_folderx.$dir_sep.'DA_TEMP'.$dir_sep.$rowtmpbridge['Tmp_Folder'];
									// }
									//copy from DA_TEMP to FILES and clean DA_TEMP
									/* if(!is_dir($dirdest)){
										mkdir($dirdest, 0755);
									} */
										$daTempDir = $doc_folderx.$dir_sep.$userCC.'_TEMP'.$dir_sep.$rowtmpbridge['Tmp_Folder'];
										$daTempFile = $daTempDir.$dir_sep.$filenamenew;
										$copyFolder = $rowtmpbridge['Tmp_Folder'];
										$thisFileError='';
										if(!file_exists($daTempFile)){
											if(file_exists($tmpLinkPath)){
												if(!is_dir($daTempDir)){
													@mkdir($daTempDir, 0755, true);
												}
												if(!@copy($tmpLinkPath, $daTempFile)){
													$errordef[$copyFolder]['errorcopy']='Failed staging file to DA_TEMP: '.$tmpLinkPath;
													$thisFileError=$errordef[$copyFolder]['errorcopy'];
													$arrfolder[$copyFolder]['failed']++;
													$numerror++;
												}
												else{
													array_push($filesWrittenThisRun, $daTempFile);
												}
											}
											else{
												$errordef[$copyFolder]['errorcopy']='Source file not found for DA_TEMP stage: '.$tmpLinkPath;
												$thisFileError=$errordef[$copyFolder]['errorcopy'];
												$arrfolder[$copyFolder]['failed']++;
												$numerror++;
											}
										}
										$finalAttachPath = $filepath.$dir_sep.$filenamenew;
										if(file_exists($daTempFile)){
											if(!is_dir($filepath)){
												@mkdir($filepath, 0755, true);
											}
											if(!@copy($daTempFile, $finalAttachPath)){
												$errordef[$copyFolder]['errorcopy']='Failed copying file to DA_FILES from DA_TEMP: '.$daTempFile;
												$thisFileError=$errordef[$copyFolder]['errorcopy'];
												$arrfolder[$copyFolder]['failed']++;
												$numerror++;
											} else {
												$arrfolder[$copyFolder]['success']++;
												$arrfolder[$copyFolder]['numfile']++;
												array_push($filesWrittenThisRun, $finalAttachPath);
											}
										}
										else{
											$errordef[$copyFolder]['errorcopy']='Link tidak bisa diakses/invalid';
											$thisFileError=$errordef[$copyFolder]['errorcopy'];
											$arrfolder[$copyFolder]['failed']++;
											$numerror++;
										}
									$detailList[]=array(
										'folder' => $copyFolder,
										'type' => 'Detail',
										'group' => $ndcgrp,
										'file' => $filename_attach.'.'.$fileext,
										'status' => ($thisFileError!=='') ? 'Gagal' : 'Berhasil',
										'error' => $thisFileError
									);
									if($thisFileError === ''){
									$sqlinslandatt="insert into dbo.Trx_Land_Attach values('TNH','".$rowtmpbridge['Tmp_Folder']."','$userEC','$userPC','$userCC','$userCC_Class','".$rowtmpbridge['DP_Group_Code']."','";
									$sqlinslandatt.=$rowtmpbridge['DP_Detail_Code']."',".$seq.",'".$colname."',1,'".$ndcgrp."','-','";
									//$sqlinslandatt.=$filepath."','".$filenamereal."','".$fileext."',";
									$sqlinslandatt.=$filepath_attach."','".$filename_attach."','".$fileext."',";
									$sqlinslandatt.="'A','$username',GETDATE(),'$username',GETDATE());";
									$sqlchkatt="select count(*) as jum from dbo.Trx_Land_Attach where Doc_Type='TNH' and Land_Folder='".$rowtmpbridge['Tmp_Folder']."'";
									$sqlchkatt.=" and EC_Owner='$userEC' and PC_Owner='$userPC' and CC_Owner='$userCC' and Class_CC_Owner='$userCC_Class'";
									$sqlchkatt.=" and DP_Group_Code='".$rowtmpbridge['DP_Group_Code']."' and DP_Detail_Code='".$rowtmpbridge['DP_Detail_Code']."'";
									$sqlchkatt.=" and Detail_Seqn=".$seq." and Attach_Seqn=1";
									$reschkatt=runSQL_srv_amecs_trans($sqlchkatt);
									$rowchkatt=$reschkatt->fetch(PDO::FETCH_ASSOC);
									$sqlupdlandatt="update dbo.Trx_Land_Attach set Col_Name1='".str_replace("'", "''", $colname)."', Attach_Desc='".str_replace("'", "''", $ndcgrp)."',";
									$sqlupdlandatt.=" Dotch_Type='-', File_Path='".str_replace("'", "''", $filepath_attach)."', Attach_File_Name='".str_replace("'", "''", $filename_attach)."', File_Ext='".str_replace("'", "''", $fileext)."',";
									$sqlupdlandatt.=" Sts_Record='A', UU='$username', DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='".$rowtmpbridge['Tmp_Folder']."'";
									$sqlupdlandatt.=" and EC_Owner='$userEC' and PC_Owner='$userPC' and CC_Owner='$userCC' and Class_CC_Owner='$userCC_Class'";
									$sqlupdlandatt.=" and DP_Group_Code='".$rowtmpbridge['DP_Group_Code']."' and DP_Detail_Code='".$rowtmpbridge['DP_Detail_Code']."'";
									$sqlupdlandatt.=" and Detail_Seqn=".$seq." and Attach_Seqn=1";
									try{
										// echo '<pre>' . htmlspecialchars($sqlinslandatt) . '</pre>';
										if((int)$rowchkatt['jum']>0){
											runSQL_srv_amecs_trans($sqlupdlandatt);
										}
										else{
											runSQL_srv_amecs_trans($sqlinslandatt);
										}
										$sqlupddetailbridge="update dbo.Template_Upload_Detail_Bridge set Tmp_Upload_Flag='Y' where Doc_Type='TNH' and Tmp_Folder='".$rowtmpheader['Tmp_Folder']."'";
										$sqlupddetailbridge.=" and Flow_Type='DOC' and DP_Group_Code='".$rowtmpbridge['DP_Group_Code']."' and DP_Detail_Code='".$rowtmpbridge['DP_Detail_Code']."'";
										$sqlupddetailbridge.=" and Detail_Seqn=".$rowtmpbridge['Detail_Seqn'];
										$sqlupddetailbridge.=" and Tmp_Link_Path='".str_replace("'", "''", $rowtmpbridge['Tmp_Link_Path'])."'";
										runSQL_srv_amecs($sqlupddetailbridge);
										// echo $sqlinslanddet."<br>";
										//$statement = $conn_sql_amecs_trans->prepare($sqlinslandatt);
										//$statement->execute();
									}
									catch(Exception $e) {
										//$log.='Error : '.$e->getMessage().'<br>';
										//$log.='Kesalahan data header tanah di ID : '.$idfolder.'<br>';
										array_push($skippedfolder,$idfolder);
										$errordef[$idfolder]['errorheader']='Error : '.$e->getMessage()." -- QRY = ".$sqlinslandatt;
										file_put_contents("uploads/attach_error.txt", "Folder=".$rowtmpbridge['Tmp_Folder']." Group=".$rowtmpbridge['DP_Group_Code']."-".$rowtmpbridge['DP_Detail_Code']." Seq=".$seq."\nERR=".$e->getMessage()."\nSQL_INS=".$sqlinslandatt."\nSQL_UPD=".$sqlupdlandatt."\n\n", FILE_APPEND | LOCK_EX);
									}
									}
									//$statement6 = $conn_sql_amecs_trans->prepare($sqlinslandatt);
									//$statement6->execute();
									//file_put_contents("uploads/sqllandatt.txt", $sqlinslandatt."\n", FILE_APPEND | LOCK_EX);
								// }
								// else{
								// 	//$log.=$sqlinstmpdetail.'<br>';
								// }
							}
						}
					}
					// echo 'kesini else';
					$arr_content['message']= "Inserting Data Tanah... done<br>";
					$arr_content['message'].= "Reading Data Pendukung... done<br>";
					if(($pct<99)&&($initjum>=1)){
						$arr_content['message'].= "Processing Data and Downloading File.. "."(".$pct."%)<br>";
					}
					else{
						$arr_content['message'].= "Processing Data and Downloading File.. done<br>";
					}					
					//file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));
					file_put_contents("uploads/" . $sessfile . ".txt", json_encode($arr_content));
					
					$initjum++;
				}
			}
			else{
				//$conn_sql_amecs_trans->rollBack();
				//dbclose_sql_amecs_trans();
				//($errordate<1)&&($errornum<1)&&($errortext<1)&&($errorfile<1)&&($errorsli<1)&&($errorPT<1)&&($errorPC<1)&&($errorprovince<1)&&($errorcitykab<1)&&($errorkecamatan<1)&&($errorkelurahan<1)&&($errormandatory<1)&&($errordateDP<1)&&($errornumDP<1)&&($errortextDP<1)&&($errorfileDP<1)&&($errorDPHeader<1)&&($errorDPDetail<1)&&($errorDPColumn<1)
				$arrvar=['errordate','errornum','errortext','errorfile','errorsli','errorPT','errorPC','errorprovince','errorcitykab','errorkecamatan','errorkelurahan','errormandatory','errordateDP','errornumDP','errortextDP','errorfileDP','errorDPHeader','errorDPDetail','errorDPColumn'];
				$arr_content['percent'] = 99;
				$arr_content['message'] = "Done with error<br>";
				
				file_put_contents("uploads/" . $sessfile . ".txt", json_encode($arr_content));
				
			}
			//cleaning temp upload
			foreach(array_keys($arrfolder) as $idfolder){
				if($idfolder<>""){
					$sqldelbridge="delete from dbo.Template_Upload_Detail_Bridge where Doc_Type='TNH' and Tmp_File_Name='$xlsfile' and Tmp_Folder='$idfolder'";
					$sqldeldetail="delete from dbo.Template_Upload_Detail where Doc_Type='TNH' and Tmp_Folder='$idfolder'";
					$sqldelheader="delete from dbo.Template_Upload_Header where Doc_Type='TNH' and Tmp_File_Name='$xlsfile' and Tmp_Folder='$idfolder'";
					// Run on the autocommit connection (not the transactional one) so this
					// staging cleanup survives even when the main upload transaction rolls back.
					runSQL_srv_amecs($sqldelbridge);
					runSQL_srv_amecs($sqldeldetail);
					runSQL_srv_amecs($sqldelheader);
					//$dirp = "P:\\\\".$idfolder."/";
					if($dir_sep=="/"){
						$dirp = $doc_folder.$dir_sep.$userCC.'_TEMP'.$dir_sep.$idfolder.$dir_sep;
						//$dirdest = $doc_folder.$dir_sep.'FILES'.$dir_sep.$idfolder.$dir_sep;	
					}
					else{
						$dir_sep = "\\";
						$dirp = $doc_folder.$dir_sep.$userCC.'_TEMP'.$dir_sep.$idfolder.$dir_sep;
						//$dirdest = $doc_folder.$dir_sep.'FILES'.$dir_sep.$idfolder.$dir_sep;
					}				
					if(is_dir($dirp)){
						closedir(opendir($dirp));
						rrmdir($dirp); // FILE RMDIR
					}
				}
			}
			// echo 'kesini';
			// $log.='File yang diproses  : '.$_POST['filename'].'<br>';
			// $log.='Tanggal diproses  : '.date('d-M-Y H:i').'<br>';
			// $log.='Total Folder : '.count($listfolder).'<br>';
			$totalDownloadSuccess = 0;
			$totalDownloadFailed = 0;
			$proc = count($arrfolder) - count($skippedfolder);
			//$log.='Jumlah Folder yang diproses : '.$proc.'<br>';
			//$log.='Jumlah Folder yang diskip : '.count($skippedfolder).'<br><br>';
			foreach(array_keys($arrfolder) as $idfolder){
				if((is_array($arrfolder[$idfolder]))&&(!in_array($idfolder, $skippedfolder, true))&&(in_array($idfolder, $listfolder, true))){
					if(!isset($arrfolder[$idfolder]['success'])){
						$arrfolder[$idfolder]['success']=0;
					}
					// $log.='ID Folder : '.$idfolder.'<br>';
					// $log.='Total File : '.$arrfolder[$idfolder]['numfile'].'<br>';
					// $log.='File berhasil disalin : '.$arrfolder[$idfolder]['success'].'<br>';
					// $log.='File gagal disalin : '.$arrfolder[$idfolder]['failed'].'<br>';
					$totalDownloadSuccess += (int)$arrfolder[$idfolder]['success'];
					$totalDownloadFailed += (int)$arrfolder[$idfolder]['failed'];
					//$log.='Error Log : <br>'.$arrfolder[$idfolder]['logcelltype'].'<br><br>';
					//$log.='Error Log : <br>';
					foreach(array_keys($arrfolder[$idfolder]) as $idgroup){
						if(is_array($arrfolder[$idfolder][$idgroup])){
							foreach(array_keys($arrfolder[$idfolder][$idgroup]) as $idtype){
								//$log.= 'Data error : '.$idgroup.'-'.$idtype.'<br>';
								//$log.= 'Data error : '.$idgroup.'<br>';
								//$log.=$arrfolder[$idfolder][$idgroup][$idtype]['logcelldesc'];
							}
							//$log.='<br>';
						}
					}
					//$log.='<br>';
				}				
				//else if(in_array($idfolder, $skippedfolder, true)){
				/* if(in_array($idfolder, $skippedfolder, true)){
					$log.='ID Folder : '.$idfolder.'<br>';
					foreach(array_keys($errordef[$idfolder]) as $errornya){
						if((strpos($errornya, 'error')!== false)&&($errordef[$idfolder][$errornya]>0)){
							if($errornya<>'errorcopy'){
								$varcell=str_replace('error', 'cellnum', $errornya);
								//$log.='Error : '.$errornya.', Sheet Data Tanah, cell : '.$errordef[$idfolder][$varcell].'<br>';
								$log.=$msg[$errornya].', cell : '.$errordef[$idfolder][$varcell].'<br>';
								//$log.='Error : '.$errornya.'<br>';
							}
							else{
								$log.='Error : '.$errordef[$idfolder]['errorcopy'].'<br>';
							}
						}
						if($errornya=='errordup'){
							$log.='Error : '.$errordef[$idfolder]['errordup'].'<br>';
						}
						if($errornya=='errorheader'){
							$log.='Error : '.$errordef[$idfolder]['errorheader'].'<br>';
						}
					}
				} */
			}
			// $log.='Summary download file dari excel : Berhasil='.$totalDownloadSuccess.', Gagal='.$totalDownloadFailed;
			// $log.=($totalDownloadFailed>0 ? ' (NOT SUCCESS)' : ' (SUCCESS)');
			$log.='<br>';

			// Validasi jumlah: file fisik yang berhasil disalin ke DA_FILES harus sama dengan
			// jumlah baris Excel Data Pendukung yang punya link file valid.
			if($totalExcelFileRows !== $totalDownloadSuccess){
				$errordef['GLOBAL']['errorcountfile']='Jumlah file valid di Excel ('.$totalExcelFileRows.') tidak sama dengan jumlah file yang berhasil disalin ke DA_FILES ('.$totalDownloadSuccess.').';
				$detailList[]=array('folder'=>'-','type'=>'File','group'=>'-','file'=>'-','status'=>'Gagal','error'=>$errordef['GLOBAL']['errorcountfile']);
				$numerror++;
			}

			$headerErrKeys=array('errordate','errortext','errornum','errorPT','errorPC','errorsli','errorprovince','errorcitykab','errorkecamatan','errorkelurahan','errorprovinceasal','errorheader','error_diff_folder');
			$detailErrKeys=array('errordpgroup','errordpdetail','errordpcolumn','errorfile','errorcopy','errorbridge');
			$folderDetail=array();
			foreach($listfolder as $idfolder){
				if($idfolder==''){
					continue;
				}
				$isSkipped=in_array($idfolder, $skippedfolder, true);
				$fsucc=isset($arrfolder[$idfolder]['success']) ? (int)$arrfolder[$idfolder]['success'] : 0;
				$ffail=isset($arrfolder[$idfolder]['failed']) ? (int)$arrfolder[$idfolder]['failed'] : 0;
				$headerMsgs=array();
				$detailMsgs=array();
				if(isset($errordef[$idfolder]) && is_array($errordef[$idfolder])){
					foreach($errordef[$idfolder] as $errkey=>$errval){
						if($errval===''||$errval===0||$errval===null||$errval===false){
							continue;
						}
						$msgtext=is_string($errval) ? $errval : (isset($msg[$errkey]) ? $msg[$errkey] : '');
						if($msgtext===''){
							continue;
						}
						if(in_array($errkey,$detailErrKeys,true)){
							$detailMsgs[]=$msgtext;
						}
						else if(in_array($errkey,$headerErrKeys,true)){
							$headerMsgs[]=$msgtext;
						}
						else{
							$headerMsgs[]=$msgtext;
						}
					}
				}
				$headerMsgs=array_values(array_unique($headerMsgs));
				$detailMsgs=array_values(array_unique($detailMsgs));
				$errorMsgs=array_merge($headerMsgs,$detailMsgs);
				$folderDetail[]=array(
					'folder' => $idfolder,
					'status' => ($isSkipped || !empty($errorMsgs)) ? 'Gagal' : 'Berhasil',
					'file_success' => $fsucc,
					'file_failed' => $ffail,
					'error' => implode('; ', $errorMsgs),
					'headerError' => implode('; ', $headerMsgs),
					'detailError' => implode('; ', $detailMsgs)
				);
			}
			$detailFolders=array();
			foreach($detailList as $dl){
				$detailFolders[$dl['folder']]=true;
			}
			foreach($folderDetail as $fd){
				if(isset($detailFolders[$fd['folder']])){
					continue;
				}
				if($fd['headerError']!==''){
					$detailList[]=array(
						'folder' => $fd['folder'],
						'type' => 'Header',
						'group' => '-',
						'file' => '-',
						'status' => 'Gagal',
						'error' => $fd['headerError']
					);
				}
				if($fd['detailError']!==''){
					$detailList[]=array(
						'folder' => $fd['folder'],
						'type' => 'Detail',
						'group' => '-',
						'file' => '-',
						'status' => 'Gagal',
						'error' => $fd['detailError']
					);
				}
				if($fd['headerError']==='' && $fd['detailError']===''){
					$detailList[]=array(
						'folder' => $fd['folder'],
						'type' => 'Header',
						'group' => isset($headerUpdateLog[$fd['folder']]) ? $headerUpdateLog[$fd['folder']] : '-',
						'file' => '-',
						'status' => $fd['status'],
						'error' => ''
					);
				}
			}
			$totalErrorFolder=0;
			foreach($folderDetail as $fd){
				if($fd['status']=='Gagal'){
					$totalErrorFolder++;
				}
			}
			$arr_content['percent'] = 100;
			$arr_content['summary']=array(
				'total_folder' => count($listfolder),
				'total_processed' => $proc,
				'total_skipped' => count($skippedfolder),
				'total_error_folder' => $totalErrorFolder,
				'total_file_success' => $totalDownloadSuccess,
				'total_file_failed' => $totalDownloadFailed,
				'folders' => $folderDetail,
				'details' => $detailList
			);
			file_put_contents("uploads/" . $sessfile . ".txt", json_encode($arr_content));

			$totalErrors = $errormandatory + $numerrorDataTanah + $numerror;
			if($totalErrors > 0){
				$conn_sql_amecs_trans->rollBack();
				dbclose_sql_amecs_trans();
				foreach($filesWrittenThisRun as $fw){
					@unlink($fw);
				}
				// Remove any folders left empty now that their files were rolled back.
				// rmdir() silently no-ops on a non-empty directory, so this never touches
				// folders that still have legitimate content from an earlier run.
				foreach(array_unique(array_map('dirname', $filesWrittenThisRun)) as $emptyDirCandidate){
					@rmdir($emptyDirCandidate);
				}
				foreach($folderDetail as &$fdRollback){
					$fdRollback['status']='Gagal';
					if($fdRollback['error']===''){
						$fdRollback['error']='Dibatalkan (rollback) - ada error pada file ini';
					}
				}
				unset($fdRollback);
				foreach($detailList as &$dlRollback){
					$dlRollback['status']='Gagal';
					if(empty($dlRollback['error'])){
						$dlRollback['error']='Dibatalkan (rollback) - ada error pada file ini';
					}
				}
				unset($dlRollback);
				$arr_content['message'] = "Upload dibatalkan, ditemukan error - semua perubahan telah di-rollback.<br>";
				$arr_content['summary']['total_processed'] = 0;
				$arr_content['summary']['total_file_success'] = 0;
				$arr_content['summary']['total_error_folder'] = count($listfolder);
				$arr_content['summary']['folders'] = $folderDetail;
				$arr_content['summary']['details'] = $detailList;
			}
			else{
				$conn_sql_amecs_trans->commit();
				dbclose_sql_amecs_trans();
			}
			file_put_contents("uploads/" . $sessfile . ".txt", json_encode($arr_content));
			/* $log.='Folder yang bermasalah : <br>';
			foreach(array_keys($arrfolder) as $idfolder){
				if(in_array($idfolder, $skippedfolder, true)){
					$log.='ID Folder : '.$idfolder.'<br>';
					foreach(array_keys($errordef[$idfolder]) as $errornya){
						if((strpos($errornya, 'error')!== false)&&($errordef[$idfolder][$errornya]>0)){
							$varcell=str_replace('error', 'cellnum', $errornya);
							$log.='Error : '.$errornya.', Sheet Data Tanah, cell : '.$errordef[$idfolder][$varcell].'<br>';
							//$log.='Error : '.$errornya.'<br>';
						}
						if($errornya=='errordup'){
							$log.='Error : '.$errordef[$idfolder]['errordup'].'<br>';
						}
						if($errornya=='errorheader'){
							$log.='Error : '.$errordef[$idfolder]['errorheader'].'<br>';
						}
					}
				}				
			} */
			
			/* foreach(array_keys($difffolder) as $idfolder){
				$log.='ID Folder : '.$difffolder[$idfolder].'<br>';
				$log.='Error : Beda ID Folder dengan Data Header<br>';			
			} */
			/* $sqllogerr="select a.*,b.* from Template_Log_Status a, Template_Log_Error b ";
			$sqllogerr.="where a.Doc_Type=b.Doc_Type and a.Tmp_File_Name=b.Tmp_File_Name ";
			$sqllogerr.="and a.File_Seqn=b.File_Seqn and a.Tmp_Sheet_Name=b.Sheet_Name and a.Tmp_File_Name='".$_POST['filename']."'";
			$sqllogerr.="and a.File_Seqn=$fileseqn ";
			$log.=$sqllogerr; */
		}
		else{
			//$log.='Error, file yang diupload bukan template Data Tanah<br>';
			$arr_content['percent'] = 100;
			$arr_content['message'] = "Error, file yang diupload bukan template Data Tanah<br>";
			//file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));
			file_put_contents("uploads/" . $sessfile . ".txt", json_encode($arr_content));
			$conn_sql_amecs_trans->rollBack();
			dbclose_sql_amecs_trans();
		}
		//$log.=print_r($arrcompare['Dasar_Kepemilikan-Sertifikat Hak Pakai'],true);
		//$log.='<br>';
		$reader->close();
		//debug_to_console($colref);
		echo $log;
		}
		catch(Throwable $e){
			if($conn_sql_amecs_trans->inTransaction()){
				$conn_sql_amecs_trans->rollBack();
			}
			dbclose_sql_amecs_trans();
			foreach($filesWrittenThisRun as $fw){
				@unlink($fw);
			}
			foreach(array_unique(array_map('dirname', $filesWrittenThisRun)) as $emptyDirCandidate){
				@rmdir($emptyDirCandidate);
			}
			$arr_content['percent'] = 100;
			$arr_content['message'] = "Upload dibatalkan, terjadi error tak terduga - semua perubahan telah di-rollback: ".$e->getMessage()."<br>";
			file_put_contents("uploads/" . $sessfile . ".txt", json_encode($arr_content));
			echo $log;
		}
	}
	if(isset($_POST['action'])){
		$path = "uploads/".$_POST['filedelete'];
		unlink($path);
		echo "deleted";
	}
?>