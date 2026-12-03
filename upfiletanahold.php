<?php require_once __DIR__ . '/env.php';
require 'vendor/autoload.php';

use Box\Spout\Reader\Common\Creator\ReaderEntityFactory;
use Office365\Runtime\Auth\UserCredentials;
use Office365\SharePoint\ClientContext;
use Office365\SharePoint\File;
use Office365\SharePoint\Folder;

include "assets/func.php";
global $conn_sql_amecs_trans;
session_start();
$user=$_SESSION['userid'];
$sessfile=session_id();
//$sessfile=bin2hex(random_bytes(16));

	function downloadFile(ClientContext $ctx, $fileUrl, $targetFilePath){
		if($fileUrl<>''){
			$fileContent = Office365\SharePoint\File::openBinary($ctx,$fileUrl);
			file_put_contents($targetFilePath, $fileContent);
			//print "File {$fileUrl} has been downloaded successfully\r\n";
		}
		else{
			throw new Exception("Empty file URL");
		}
	}
	
	function downloadFileSharePoint($credentials, $srcPath, $targetDir, $targetFile){
		if($srcPath<>''){
			$q=explode("?",$srcPath);
			$filenames=basename($q[0]);
			$q[1]=str_replace($filenames,"",$q[0]);
			$q[1]=str_replace(":b:/r/","",$q[1]);
			$q[1]=str_replace(":p:/r/","",$q[1]);
			$q[1]=str_replace("%20"," ",$q[1]);
			$url=parse_url($q[1]);
			//$filenames=str_replace("%20"," ",$filenames);
			$filenames=urldecode($filenames);
			$t = explode('/', $url['path']);
			$urlcredentials=$url['scheme']."://".$url['host'].$t[0]."/".$t[1]."/".$t[2]."/";
			$fileUrl = $url['path'].$filenames;
			$info = new SplFileInfo($filenames);
			$filenamereal = $info->getBasename('.'.$info->getExtension());
			$FILE_EXT = $info->getExtension();
			$appenddate = date('ymd-His');
			$filenamenew = $filenamereal.'-'.$appenddate.'.'.$info->getExtension();
			//$dest_path = "uploads/".$filenames;
			//$targetDir="uploads/".$targetDir."/";
			//$targetDir = "P:\\\\Template\\";
			$targetDir = "P:\\\\".$targetDir."\\";
			//$targetDir="\\\\192.168.0.100\\Project Web\\DA\\".$targetDir."\\";
			//$targetDir="//192.168.0.100/Project Web/DA/".$targetDir."/";
			if(!is_dir($targetDir)){
				mkdir($targetDir, 0755);
			}
			if($targetFile=='-'){
				$targetFilePath = $targetDir.$filenamenew;
			}
			else{
				$targetFilePath = $targetDir.$targetFile;
			}
			$ctx = (new ClientContext($urlcredentials))->withCredentials($credentials);
			$fileContent = Office365\SharePoint\File::openBinary($ctx,$fileUrl);
			//echo $fileContent;
			if (file_exists($targetFilePath) && !is_dir($targetFilePath)) {
				$i = 0; 
				while(true){
					// Filename additional text
					$additional_txt = ($i>0) ? " ({$i})" : "";
		 
					// Temporary new filename
					$tempname = $filenamereal.$additional_txt.".".$FILE_EXT;
		 
					// Checking Filename Duplicate
					if(is_file($targetDir.$tempname)){
						// If has duplicate
						$i++;
					}else{
						// Renew Filename
						$CHANGED_FILE_NAME = $tempname;
						// break the loop
						break;
					}
				}
				$targetFilePath = $targetDir.$CHANGED_FILE_NAME;
				file_put_contents($targetFilePath, $fileContent);
			}
			else{
				file_put_contents($targetFilePath, $fileContent);
			}
			//print "File {$fileUrl} has been downloaded successfully\r\n";
		}
		else{
			throw new Exception("Empty file URL");
		}
	}
	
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
		$username = env('LEGACY_SP_USER');
		$password = env('LEGACY_SP_PASS');
		$credentials = new UserCredentials($username, $password);
		//$path = "uploads/Data Center Migration Template.xlsx";
		$xlsfile=$_POST['filename'];
		$path = "uploads/".$_POST['filename'];
		// open the file						
		$reader = ReaderEntityFactory::createXLSXReader();
		$reader->open($path);
		$data=array();
		$arrfolder=array();
		$arr_content=array();
		$colketmaster=array();
		$arrcompare=array(array());
		$ref=array(array());
		$filename=array(array());
		$log="";
		$logcell="";
		$llog="";
		$tmpName=array();
		$da_loc='JKT01';
		dbconnect_sql_amecs_trans();
		$conn_sql_amecs_trans->beginTransaction();
/*
?>
<!--<table class="table table-striped">-->
<?
*/
		// check template is Data Tanah
		foreach ($reader->getSheetIterator() as $sheet) {
			//$sheetName[]=$sheet->getName();
			array_push($tmpName,$sheet->getName());
		}
		if (in_array("Data Tanah", $tmpName)){
		
		$skippedfolder=array();
		$difffolder=array();
		$listfolder=array();
		$errordate=0;
		$errornum=0;
		$errortext=0;
		$errorfile=0;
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
				$rowsi=$sheet->getRowIterator();
				$jm=-1;
				$sqlins="";				
				/* $errordate=0;
				$errornum=0;
				$errortext=0;
				$errorfile=0;
				$errorPT=0;
				$errorPC=0;
				$errorprovince=0;
				$errorcitykab=0;
				$errorkecamatan=0;
				$errorkelurahan=0;
				$errormandatory=0; */
				//$skippedfolder=array();				
				foreach ($rowsi as $rowx) {
					$jm++;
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
						}
					}
					else if($ii>=2){
						/*Excel Column : 1. ID 2. No. DIN 3. No. Peta Bidang 4. No Dokumen 5. No. SLI 6. Lokasi Dokumen 7. Tanggal Terbit 8. Tanggal Masa Berlaku Habis
						9. PT. 10. Proyek 11. Provinsi 12. Kota/Kabupaten 13. Kota/Kabupaten Name 14. Kecamatan 15. Desa 16. Kelurahan 17. Blok 18. Luas (m²) 19. Induk */
						/*DB Column : 1. Doc_Type 2. Tmp_Folder 3. Tmp_DIN 4. Tmp_Field_Map_No 5. Tmp_Doc_No 6. Tmp_SLI 7. Tmp_Loc_Doc 8. Tmp_Issued_Date 9. Tmp_Expired_Date
						10. Tmp_EC_Loc 11. Tmp_PC_Loc 12. Tmp_EC_Owner 13. Tmp_PC_Owner 14. Tmp_Province 15. Tmp_City_Kab 16. Tmp_City_Kab_Name 17. Tmp_Kec 18. Tmp_Desa
						19. Tmp_Kel 20. Tmp_RT 21. Tmp_RW 22. Tmp_Blok 23. Tmp_Area 24. Tmp_Desc 25. Tmp_Loc_File 26. Tmp_Floor_File 27. Tmp_Board_File 28. Tmp_Rack_File
						29. Tmp_Folder_No_File 30. Tmp_Street 31. Tmp_Doc_Type 32. Tmp_Folder_Ref 33. Tmp_PIC_Owner 34. Tmp_Cat 35. Tmp_Level 36. Tmp_Class 37. Tmp_Group
						38. Tmp_Model 39. Sts_Record 40. UE 41. DTE 42. UU 43. DTU */
						$sql="insert into dbo.Template_Upload_Header values('TNH',";
						$sqlins.="insert into dbo.Template_Upload_Header values('TNH',";
						foreach ($row->getCells() as $cell) {
							$yy++;							
							$data[$ii][$yy]=$cell->getValue();
							if($yy==1){
								$arrfolder[$data[$ii][$yy]]=array();
								$ss="'".$data[$ii][$yy]."','DOC',";
								$stemp='';
								$stemp1='';
								$stemp2='';
								$idfolder=$data[$ii][$yy];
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
								}
								else{
									$floorsli = $SLI;
									$cabinetsli = $SLI;
									$drawersli = $SLI;
									$foldersli = $SLI;
								}
								$ss="'".$SLI."',";
							}
							else if($yy==6){
								$ss="'".$data[$ii][$yy]."',";
								$docloc=$data[$ii][$yy];
							}
							else if(($yy==7) || ($yy==8)){
								if ($data[$ii][$yy] instanceof DateTime){
									if($yy==7){
										$ss="'".$data[$ii][$yy]->format('Y-m-d H:i:s')."','-',";
										$errordef[$idfolder]['errordate']=0;
										$tglterbit=$data[$ii][$yy]->format('Y-m-d H:i:s');
									}
									else if($yy==8){
										$ss="'".$data[$ii][$yy]->format('Y-m-d H:i:s')."',";
										$errordef[$idfolder]['errordate']=0;
										$tglmsber=$data[$ii][$yy]->format('Y-m-d H:i:s');
									}
								}
								else{									
									if(($data[$ii][$yy]<>'')&&($data[$ii][$yy]<>'-')){
										$xx=$ii+1;
										if($yy==7){
											if(isset($arrfolder[$idfolder]['logcell'])){
												$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
											}
											else{
												$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
											}
										}
										if($yy==8){
											if(isset($arrfolder[$idfolder]['logcell'])){
												$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
											}
											else{
												$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
											}
										}
										$ss="'".$data[$ii][$yy]."',";
										$errordate=1;
										$errordef[$idfolder]['errordate']=1;
									}
									else{
										if($yy==7){
											$ss="NULL,'-',";
											//$tglterbit='01/01/1900'->format('Y-m-d H:i:s');
											$tglterbit='1900-01-01 00:00:00';
										}
										else if($yy==8){
											$ss="NULL,";
											//$tglmsber='01/01/1900'->format('Y-m-d H:i:s');
											$tglmsber='1900-01-01 00:00:00';
										}
										$errordef[$idfolder]['errordate']=0;
									}
								}
							}
							else{
								if($data[$ii][$yy]<>''){									
									$xx=$ii+1;
									if ($data[$ii][$yy] instanceof DateTime){
										if(isset($arrfolder[$idfolder]['logcell'])){
											$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' adalah datetime, seharusnya format text sesuai ketentuan.<br>';
										}
										else{
											$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' adalah datetime, seharusnya format text sesuai ketentuan.<br>';
										}
										$ss="'-',";
										$errortext=1;
										$errordef[$idfolder]['errortext']=1;
									}
									else{
										$errordef[$idfolder]['errortext']=0;
										if($yy==9){
											if(get_EC(trim($data[$ii][$yy]))==''){
												$errorPT++;
												$errordef[$idfolder]['errorPT']=1;
												if(isset($arrfolder[$idfolder]['logcell'])){
													$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data PT tidak ditemukan<br>';
												}
												else{
													$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data PT tidak ditemukan<br>';
												}
												$ss="'-',";
												$kodePT='-';												
											}
											else{
												$kodePT=get_EC(trim($data[$ii][$yy]));
												$ss="'".$kodePT."',";
												//$t1="'".$namaPT."',";
												$errordef[$idfolder]['errorPT']=0;
											}
											$t1="'".$kodePT."',";
										}
										else if($yy==10){
											/* $namaPC=get_PC(trim($data[$ii][$yy]));
											$ss="'".$namaPC."',";
											$t2="'".$namaPC."',"; */
											if(get_PC(trim($data[$ii][$yy]))==''){
												$errorPC++;
												$errordef[$idfolder]['errorPC']=1;
												if(isset($arrfolder[$idfolder]['logcell'])){
													$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Proyek tidak ditemukan<br>';
												}
												else{
													$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Proyek tidak ditemukan<br>';
												}
												$ss="'-',";
												$kodePC='-';
											}
											else{
												$kodePC=get_PC(trim($data[$ii][$yy]));
												$errordef[$idfolder]['errorPC']=0;
											}
											$ss="'".$kodePC."',";
											$t2="'".$kodePC."',";
										}
										else if($yy==11){
											$ss=$t1.$t2."'".$data[$ii][$yy]."',";
											$province=trim($data[$ii][$yy]);
											if(checkProvince($province)==0){
												$errorprovince++;
												$errordef[$idfolder]['errorprovince']=1;
												if(isset($arrfolder[$idfolder]['logcell'])){
													$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Provinsi tidak ditemukan<br>';
												}
												else{
													$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Provinsi tidak ditemukan<br>';
												}
											}
											else{
												$errordef[$idfolder]['errorprovince']=0;
											}
										}
										else if($yy==12){
											$ss="'".$data[$ii][$yy]."',";
										}
										else if($yy==13){
											//$ss="'Kot','".$data[$ii][$yy]."',";
											$ss="'".$data[$ii][$yy]."',";
											$citykab=trim($data[$ii][12]);
											$citykabname=trim($data[$ii][$yy]);
											if(checkCityKab($province,$citykab,$citykabname)==0){
												$errorcitykab++;
												$errordef[$idfolder]['errorcitykab']=1;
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
										else if($yy==14){
											//$ss="'Kot','".$data[$ii][$yy]."',";
											$ss="'".$data[$ii][$yy]."',";
											$kecamatan=$data[$ii][$yy];
											if(checkKecamatan($province,$citykab,$citykabname,$kecamatan)==0){
												$errorkecamatan++;
												$errordef[$idfolder]['errorkecamatan']=1;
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
										else if($yy==15){//Desa
											//$ss="'Kot','".$data[$ii][$yy]."',";
											$ss="'".$data[$ii][$yy]."',";
											$kelurahan=trim($data[$ii][$yy]);
											if(checkKelurahan($province,$citykab,$citykabname,$kecamatan,$kelurahan)==0){
												$errorkelurahan++;
												$errordef[$idfolder]['errorkelurahan']=1;
												if(isset($arrfolder[$idfolder]['logcell'])){
													$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Kelurahan/Desa tidak ditemukan<br>';
												}
												else{
													$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Kelurahan/Desa tidak ditemukan<br>';
												}
											}
											else{
												$errordef[$idfolder]['errorkelurahan']=0;
											}
										}
										else if($yy==16){//kelurahan
											/*if($data[$ii][$yy]<>''){
												$ss="'".$data[$ii][$yy]."','-','-',";
											}
											else{
												$ss="'-','-','-',";
											}*/
											if($data[$ii][15]<>''){
												$ss="'".$data[$ii][$yy]."','-','-',";
											}
											else{
												//$ss="'-','-','-',";
												$ss="'".$data[$ii][$yy]."','".$data[$ii][$yy]."','-','-',";
											}
											//$ss="'".$data[$ii][$yy]."','-','-',";
											$kelurahan=trim($data[$ii][$yy]);
											if(checkKelurahan($province,$citykab,$citykabname,$kecamatan,$kelurahan)==0){
												$errorkelurahan++;
												$errordef[$idfolder]['errorkelurahan']=1;
												if(isset($arrfolder[$idfolder]['logcell'])){
													$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Kelurahan/Desa tidak ditemukan<br>';
												}
												else{
													$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$yy].' - Cell '.numToB26($yy).$xx.' : Data Kelurahan/Desa tidak ditemukan<br>';
												}
											}
											else{
												$errordef[$idfolder]['errorkelurahan']=0;
											}
										}
										else if($yy==17){//BLOK
											$ss="'".$data[$ii][$yy]."',";
											$blok=$data[$ii][$yy];
										}
										else if($yy==18){//AREA (LUASAN)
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
												$errornum=1;
												$errordef[$idfolder]['errornum']=1;
											}
											else{
												$errordef[$idfolder]['errornum']=0;
											}
										}
										else if($yy==19){//INDUK
											$ss='';
											if($data[$ii][$yy]=='N'){
												//$ss="'-','-','-','-','-',0,'-','PR','-','-','-','-','-','-','-','A','$user',GETDATE(),'$user',GETDATE()";
												//$ss="'-','-','-','-','-',0,'-','PR',";
												//$ss.="'-','-','-','-','-','-','-','".$provinceorig."','A','$user',GETDATE(),'$user',GETDATE()";
												$stemp1="'-','JKT01','".$floorsli."','".$cabinetsli."','".$drawersli."','".$foldersli."','-','PR','-','-','-','-','-','-','-','-','$xlsfile','A','$user',GETDATE(),'$user',GETDATE()";
												
											}
											else{
												//$ss="'-','-','-','-','-',0,'-','IN','-','-','-','-','-','-','-','A','$user',GETDATE(),'$user',GETDATE()";
												//$ss="'-','-','-','-','-',0,'-','IN',";
												//$ss.="'-','-','-','-','-','-','-','".$provinceorig."','A','$user',GETDATE(),'$user',GETDATE()";
												$stemp1="'-','JKT01','".$floorsli."','".$cabinetsli."','".$drawersli."','".$foldersli."','-','IN','-','-','-','-','-','-','-','-','$xlsfile','A','$user',GETDATE(),'$user',GETDATE()";
											}
											//$stemp1="'-','-','-','-','-','-','-','-','A','$user',GETDATE(),'$user',GETDATE()";
											$errordef[$idfolder]['errorprovinceasal']=0;
										}
										else if($yy==20){//PROVINSI ASAL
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
											if($data[$ii][19]=='N'){
												//$ss="'-','-','-','-','-',0,'-','PR','-','-','-','-','-','-','-','A','$user',GETDATE(),'$user',GETDATE()";
												//$ss="'-','-','-','-','-',0,'-','PR',";
												//$ss.="'-','-','-','-','-','-','-','".$provinceorig."','A','$user',GETDATE(),'$user',GETDATE()";
												$stemp2="'-','JKT01','".$floorsli."','".$cabinetsli."','".$drawersli."','".$foldersli."','-','PR','-','-','-','-','-','-','-','".$provinceorig."','$xlsfile','A','$user',GETDATE(),'$user',GETDATE()";
												
											}
											else{
												//$ss="'-','-','-','-','-',0,'-','IN','-','-','-','-','-','-','-','A','$user',GETDATE(),'$user',GETDATE()";
												//$ss="'-','-','-','-','-',0,'-','IN',";
												//$ss.="'-','-','-','-','-','-','-','".$provinceorig."','A','$user',GETDATE(),'$user',GETDATE()";
												$stemp2="'-','JKT01','".$floorsli."','".$cabinetsli."','".$drawersli."','".$foldersli."','-','IN','-','-','-','-','-','-','-','".$provinceorig."','$xlsfile','A','$user',GETDATE(),'$user',GETDATE()";
											}
										}										
										else if($yy<20){
											$ss="'".$data[$ii][$yy]."',";
										}
									}
								}
								else{
									if($yy==10){
										//$ss="'-',";
										$t2="'-',";
									}
									/* if($yy==11){
										$ss="";
										$provinceorig="-";
									} */
									else if($yy==12){
										//$ss="'',";
										$ss="";
									}
									else if($yy==15){//empty desa
										$ss="";
									}
									else if($yy==16){//empty kelurahan
										$ss="'".$data[$ii][15]."','-','-',";
									}
									else if($yy==17){//empty blok
										$ss="'-',";
										$blok='-';
									}									
									else if($yy==18){//Luasan 0 / empty
										$ss=$data[$ii][15]."0,";
									}
									else if($yy<19){
										$ss="'-',";
									}
								}
							}
							if(($yy==20)&&($stemp2<>'')){
								$stemp=$stemp2;
								//$ss.=$stemp;
							}
							else if(($yy==19)&&($stemp1<>'')){
								$stemp=$stemp1;
								//$ss.=$stemp;
							}
							if($yy<=20){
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
						//file_put_contents("uploads/sqlins.txt", $sql, FILE_APPEND | LOCK_EX);
						//if(($errordate<>1)&&($errortext<>1)&&($errornum<>1)&&($errorPT<>1)&&($errorprovince<>1)&&($errorcitykab<>1)&&($errorkecamatan<>1)&&($errorkelurahan<>1)){
						//if(($errordate<1)&&($errortext<1)&&($errornum<1)&&($errorPT<1)&&($errorprovince<1)&&($errorcitykab<1)&&($errorkecamatan<1)&&($errorkelurahan<1)){
						if(($errordef[$idfolder]['errordate']<1)&&($errordef[$idfolder]['errortext']<1)&&($errordef[$idfolder]['errornum']<1)&&($errordef[$idfolder]['errorPT']<1)&&($errordef[$idfolder]['errorPC']<1)&&($errordef[$idfolder]['errorprovince']<1)&&($errordef[$idfolder]['errorcitykab']<1)&&($errordef[$idfolder]['errorkecamatan']<1)&&($errordef[$idfolder]['errorkelurahan']<1)&&($errordef[$idfolder]['errorprovinceasal']<1)){
						//if(($errordate<>1)&&($errortext<>1)&&($errornum<>1)){							
							$sqlcheckheader="select count(*) as jum from dbo.Template_Upload_Header where Doc_Type='TNH' and Tmp_Folder='".$idfolder."'";
							$rescheckheader=runSQL_srv_amecs($sqlcheckheader);
							$rowcheckheader=$rescheckheader->fetch( PDO::FETCH_ASSOC );
							if($rowcheckheader['jum']==0){
								file_put_contents("uploads/sqlins.txt", $sql, FILE_APPEND | LOCK_EX);
								try{
									//runSQL_srv_amecs($sql);
									$statement = $conn_sql_amecs_trans->prepare($sql);
									$statement->execute();
								}
								catch(Exception $e) {
									//$log.='Error : '.$e->getMessage().'<br>';
									//$log.='Kesalahan data header tanah di ID : '.$idfolder.'<br>';
									array_push($skippedfolder,$idfolder);
								}
								$sqlchecklandheader="select count(*) as jumlandheader from dbo.Trx_Land_Header where Doc_Type='TNH' and Land_Folder='".$idfolder."'";
								$reschecklandheader=runSQL_srv_amecs($sqlchecklandheader);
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
										//runSQL_srv_amecs($sqlinslandheader);
										$statement = $conn_sql_amecs_trans->prepare($sqlinslandheader);
										$statement->execute();
									}
									catch(Exception $e) {
										//$log.='Error : '.$e->getMessage().'<br>';
										//$log.='Kesalahan data header tanah di ID : '.$idfolder.'<br>';
										//array_push($skippedfolder,$idfolder);
									}
								}
							}
							//runSQL_srv_amecs($sql);
							//file_put_contents("uploads/sqlins.txt", $sql."-".$errorprovince."-".$errorcitykab."-".$errorkecamatan."-".$errorkelurahan, FILE_APPEND | LOCK_EX);							
						}						
						else{
							$ertxt = "ErDate = ".$errordate.'; ErTxt = '.$errortext.'; ErNum = '.$errornum.'; ErPT = '.$errorPT.'; ErProv = '.$errorprovince.'; ErKoKab = '.$errorcitykab.'; ErKec = '.$errorkecamatan.'; ErKel = '.$errorkelurahan;
							//file_put_contents("uploads/testlog.txt", $ertxt, FILE_APPEND | LOCK_EX);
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
								runSQL_srv_amecs($sql);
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
			}			
			
			else if($sheet->getName()=="Data Pendukung"){
				//echo $sheet['rowIterator']['filePath'];
				$i=0;
				$rows=$sheet->getRowIterator();
				$jum=-1;				
				$coltext=array();
				$colnum=array();
				$coldate=array();
				$colref=array();
				$colset=array();
				$collinkpath=0;
				$colorigdoc=0;
				$numcolexcel=0;
				$groupcode='';
				$detailcode='';
				foreach ($rows as $rowx) {
					$jum++;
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
						foreach ($row->getCells() as $cell) {
							$y++;
							//echo $y." - ";
							//print_r($cell->getValue());
							$data[$i][$y]=$cell->getValue();
							if (!$data[$i][$y] instanceof DateTime){
								$data[$i][$y]=str_replace("'", "", $data[$i][$y]);
							}
							//file_put_contents("uploads/testlog.txt", $skippedfolder, FILE_APPEND | LOCK_EX);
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
										$errordef[$idfolder]['errordpgroup']=1;
									}
									else{
										$errordef[$idfolder]['errordpgroup']=0;
									}
									//$sgroup="'".$data[$i][$y]."', ";
									$sgroup="'".$groupcode."', ";
								}
								else if($y==3){//Type
									$dtypex=trim($data[$i][$y]);
									$detailcode=get_DPDetail_Code($groupcode,trim($data[$i][$y]));
									if($detailcode==''){
										$errorDPDetail++;
										$errordef[$idfolder]['errordpdetail']=1;
									}
									else{
										$errordef[$idfolder]['errordpdetail']=0;
									}
									//$stype="'".$data[$i][$y]."', ";
									$stype="'".$detailcode."', ";
									$darrx=$dgroupx.'-'.$dtypex;
									$sarrx=$groupcode.'-'.$detailcode;
									//$newfilename=get_rename_format('TNH',$groupcode,$detailcode);									
									$dpgroupndetail=$data[$i][2].'-'.$data[$i][3];
									//$arrcompare[$dpgroupndetail]=[];
									//$ref[$dpgroupndetail]=[];
									$ref[$darrx]=[];
									$arrcompare[$darrx]=[];
									$resdpcol=get_DP_Column('TNH',$groupcode,$detailcode);
									while($rowdpcol=$resdpcol->fetch( PDO::FETCH_ASSOC )){
										array_push($ref[$darrx],$rowdpcol['Col_Setup']);
									}
									foreach ($ref[$darrx] as $col) {
										array_push($arrcompare[$darrx],$colset[$col]);
									}
									//$log.=print_r(array_keys($ref[$darrx]),true);
									//$log.=print_r(array_keys($arrcompare[$darrx]),true);
									//$log.=print_r($colset,true);
								}
								else if(in_array($y,$arrcompare[$darrx])){
									if($data[$i][$y]==""){
										$data[$i][$y]='NULL';
										$errordp[$idfolder][$dpgroupndetail][$i]['errortext']=0;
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
													//if(isset($arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'])){
													if(isset($arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc'])){
														//$arrfolder[$idfolder]['logcelltype'].='Data Pendukung : '.$data[$i][2].' - '.$data[$i][3]."<br>";
														//$arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'].='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah tanggal, seharusnya format text sesuai ketentuan.<br>';
														$arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc'].='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah tanggal, seharusnya format text sesuai ketentuan.<br>';
													}
													else{
														//$arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc']='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah tanggal, seharusnya format text sesuai ketentuan.<br>';
														$arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc']='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah tanggal, seharusnya format text sesuai ketentuan.<br>';
													}
													$errordp[$idfolder][$dpgroupndetail][$i]['errortext']=1;
													$errortext=1;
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
												   if (is_string($data[$i][$y])){
														//if(isset($arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'])){
														if(isset($arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc'])){	
															//$arrfolder[$idfolder]['logcelltype'].='Data Pendukung : '.$data[$i][2].' - '.$data[$i][3]."<br>";
															//$arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'].='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
															$arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'].='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
														}
														else{
															//$arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc']='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
															$arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc']='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
														}
														$errordate=1;
														$errordp[$idfolder][$dpgroupndetail][$i]['errordate']=1;
												   }
												   else if (is_numeric($data[$i][$y])){
														if(isset($arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'])){
															//$arrfolder[$idfolder]['logcelltype'].='Data Pendukung : '.$data[$i][2].' - '.$data[$i][3]."<br>";
															$arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc'].='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah number, seharusnya format tanggal sesuai ketentuan.<br>';
														}
														else{
															$arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc']='Kolom '.$coldesc[$y].' - Cell '.numToB26($y).$i.' adalah number, seharusnya format tanggal sesuai ketentuan.<br>';
														}
														$errordate=1;
														$errordp[$idfolder][$dpgroupndetail][$i]['errordate']=1;
												   }
											   }
										   }
										   
										   
										}
										else if(in_array($y,$colnum)){    	
										   if(($data[$i][$y]=="")||($data[$i][$y]=="-")){ 
												$data[$i][$y]='NULL';
												$errordp[$idfolder][$dpgroupndetail][$i]['errornum']=1;
										   }
										   else{
											   if (is_string($data[$i][$y])){
													$data[$i][$y]=floatval($data[$i][$y]);
													$errornum=0;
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
													$errornum=1;
													$errordp[$idfolder][$dpgroupndetail][$i]['errornum']=1;
											   }
											   else if (is_numeric($data[$i][$y])){
													$key = array_search($y, $colref);
												   $var=preg_replace('/[^0-9]/', '', $key);
												   $arrnum[$var-1]="'".$data[$i][$y]."'";
												   $errordp[$idfolder][$dpgroupndetail][$i]['errornum']=0;
											   }
										   }
										}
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
								else if($y==$collinkpath){
									$src_path = $data[$i][$y];
									$src_path = ltrim($src_path);
									
									//sharepoint
									
									$q=explode("?",$src_path);
									$filenames=basename($q[0]);
									$q[1]=str_replace($filenames,"",$q[0]);
									$q[1]=str_replace(":p:/r/","",$q[1]);
									$q[1]=str_replace("%20"," ",$q[1]);
									$url=parse_url($q[1]);
									//$filenames=str_replace("%20"," ",$filenames);
									$filenames=urldecode($filenames);
									$t = explode('/', $url['path']);
									$urlcredentials=$url['scheme']."://".$url['host'].$t[0]."/".$t[1]."/".$t[2]."/";
									$fileurl = $url['path'].$filenames;
									$info = new SplFileInfo($filenames);
									$fileext=$info->getExtension();
									$filenamereal = $info->getBasename('.'.$info->getExtension());
									$appenddate = date('ymd-His');								
									$newfilename=get_rename_format('TNH',$groupcode,$detailcode);	
									$newname=$newfilename;
									if($newfilename=='-'){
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
									$filepath="uploads/".$idfolder."/".$filenamenew;
									//$arrfolder[$idfolder]['numfile']++;
									if(!in_array($idfolder, $listfolder, true)){
										$errordef[$idfolder]['error_diff_folder']=1;
										$arrfolder[$idfolder]['numfile']=0;
									}
									else{
										$errordef[$idfolder]['error_diff_folder']=0;
										$arrfolder[$idfolder]['numfile']++;
									}
									if(($errordate<>1)&&($errortext<>1)&&($errornum<>1)&&($errordef[$idfolder]['error_diff_folder']<1)){
										//if($rowcheckfile['jum']==0){
										if(!in_array($data[$i][1], $skippedfolder, true)) {
											try{
												downloadFileSharePoint($credentials,$src_path,$idfolder,$filenamenew);
												$arrfolder[$idfolder]['success']++;
												$errordp[$idfolder][$dpgroupndetail][$i]['errorfile']=0;
												//file_put_contents("uploads/listfilename.txt", $newname.'/-/'.$filenamenew."\n", FILE_APPEND | LOCK_EX);											
											}
											catch(Exception $e) {												
												//if(isset($arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'])){
												if(isset($arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc'])){
													//$arrfolder[$idfolder]['logcelltype'].='Data Pendukung : '.$data[$i][2].' - '.$data[$i][3]."<br>";
													//$arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'].='Data file - cell '.numToB26($y).$i.' tidak bisa diakses/didownload<br>';
													$arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc'].='Data file - cell '.numToB26($y).$i.' tidak bisa diakses/didownload<br>';
												}
												else{
													//$arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc']='Data file - cell '.numToB26($y).$i.' tidak bisa diakses/didownload<br>';
													$arrfolder[$idfolder][$dpgroupndetail][$i]['logcelldesc']='Data file - cell '.numToB26($y).$i.' tidak bisa diakses/didownload<br>';
												}
												$arrfolder[$idfolder]['failed']++;
												$errorfile=1;
												$errordp[$idfolder][$dpgroupndetail][$i]['errorfile']=0;
											}
										} 
										else{
											$arrfolder[$idfolder]['failed']++;
											$errorfile=1;
											$errordp[$idfolder][$dpgroupndetail][$i]['errorfile']=1;
										}										
									}
									else{
										if(!in_array($idfolder, $listfolder, true)){
											$errordef[$idfolder]['error_diff_folder']=1;
											$arrfolder[$idfolder]['failed']=1;
										}
										else{
											$errordef[$idfolder]['error_diff_folder']=0;
											$arrfolder[$idfolder]['failed']++;
										}
										//$arrfolder[$idfolder]['failed']++;
									}
									$ssrc_path="'".$src_path."', ";
								}
								
							//}
							/* else{
								$errordef[$idfolder]['error_diff_folder']=0;
								$errordef[$idfolder]['errordpgroup']=0;
								$errordef[$idfolder]['errordpdetail']=0;
								$errordp[$idfolder][$dpgroupndetail][$i]['errorfile']=0;
								$sqlall="";
							} */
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
						$sqlket=$stxt.", ".$sint.", ".$snum.", ".$sdate;
						$sqlinsdesc="'N','$xlsfile','A','$user',GETDATE(),'$user',GETDATE()";
						//$sqlall=$i."-".$sidfolder."-".$sgroup."-".$stype."-".$dpgroupndetail;
						$sqlall="insert into dbo.Template_Upload_Detail_Bridge values";
						$sqlall.="(".$sidfolder.$sgroup.$stype.$sqlket.",".$ssrc_path.$origdoc.$sqlinsdesc.");";
						if(($errordef[$idfolder]['error_diff_folder']<1)&&($errordef[$idfolder]['errordpgroup']<1)&&($errordef[$idfolder]['errordpdetail']<1)&&($errordp[$idfolder][$dpgroupndetail][$i]['errordate']<1)&&($errordp[$idfolder][$dpgroupndetail][$i]['errortext']<1)&&($errordp[$idfolder][$dpgroupndetail][$i]['errornum']<1)&&($errordp[$idfolder][$dpgroupndetail][$i]['errorfile']<1)){
							//runSQL_srv_amecs($sqlall);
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
								//$rescheckdetailbrdg=runSQL_srv_amecs($sqlcheckdetailbrdg);
								$querybrdg = $conn_sql_amecs_trans->prepare($sqlcheckdetailbrdg);
								$querybrdg->execute();
								$rowcheckdetailbrdg=$querybrdg->fetch( PDO::FETCH_ASSOC );
								//file_put_contents("uploads/sqldetail.txt", $sqlall."\n", FILE_APPEND | LOCK_EX);
								if($rowcheckdetailbrdg['jum']==0){
									file_put_contents("uploads/sqldetail.txt", $sqlall."\n", FILE_APPEND | LOCK_EX);
									try{							
										//runSQL_srv_amecs($sqlall);
										$statement2 = $conn_sql_amecs_trans->prepare($sqlall);
										$statement2->execute();
									}
									catch(Exception $e) {
										//$log.='Error Row '.$i.' : '.$e->getMessage().'<br>';
										//$log.='Kesalahan data pendukung di baris '.$i.'<br>';
									}
								}
							//}
						}						
					}
				}
				//insert into land header from tmp header, and tmp_detail from bridge
				
				//$arr_content['message']. = "Processing Data and Downloading File..<br>";				
				$sqlcntheader="select count(*) as jumtmpheader from dbo.Template_Upload_Header where Tmp_Folder in(";
				foreach ($listfolder as $key=>$item)
				{
					$allfolder[$key]="'".$item."'";
				}
				$sqlcntheader.=implode(",",$allfolder);
				$sqlcntheader.=")";
				//$rescntheader=runSQL_srv_amecs($sqlcntheader);
				$qcntheader = $conn_sql_amecs_trans->prepare($sqlcntheader);
				$qcntheader->execute();
				$rowcntheader=$qcntheader->fetch( PDO::FETCH_ASSOC );
				$cntheader=$rowcntheader['jumtmpheader'];
				$initjum=1;
				$sqltmpheader="select * from dbo.Template_Upload_Header where Tmp_Folder in(";
				foreach ($listfolder as $key=>$item)
				{
					$allfolder[$key]="'".$item."'";
				}
				$sqltmpheader.=implode(",",$allfolder);
				$sqltmpheader.=")";
				//$log.=$sqltmpheaders.'<br>';
				//$sqltmpheader="select * from dbo.Template_Upload_Header where Doc_Type='TNH'";
				//$restmpheader=runSQL_srv_amecs($sqltmpheader);
				$qtmpheader = $conn_sql_amecs_trans->prepare($sqltmpheader);
				$qtmpheader->execute();
				//$i=1;
				while($rowtmpheader=$qtmpheader->fetch( PDO::FETCH_ASSOC )){
					$pct = intval($initjum/$cntheader * 100);
					$arr_content['percent'] = $pct;
					//return $rowpc['Col_Format_FIle'];
					//$i=1;
					$sqlchecklandheader="select count(*) as jumlandheader from dbo.Trx_Land_Header where Doc_Type='TNH' and Land_Folder='".$rowtmpheader['Tmp_Folder']."'";
					//$reschecklandheader=runSQL_srv_amecs($sqlchecklandheader);
					$querybrdg2 = $conn_sql_amecs_trans->prepare($sqlchecklandheader);
					$querybrdg2->execute();
					$rowchecklandheader=$querybrdg2->fetch( PDO::FETCH_ASSOC );
					$sqlinslandheader="insert into dbo.Trx_Land_Header values";
					$sqlinslandheader.="('TNH','".$rowtmpheader['Tmp_Folder']."','".$rowtmpheader['Flow_Type']."','$da_loc','".$rowtmpheader['Tmp_Doc_Group']."','".$rowtmpheader['Tmp_Doc_Group_Name']."',";
					$sqlinslandheader.="'".$rowtmpheader['Tmp_DIN']."','".$rowtmpheader['Tmp_EC_Owner']."','".$rowtmpheader['Tmp_PC_Owner']."','".$rowtmpheader['Tmp_EC_Loc']."','".$rowtmpheader['Tmp_PC_Loc']."',";
					$sqlinslandheader.="'".$rowtmpheader['Tmp_Desc']."','".$rowtmpheader['Tmp_Loc_File']."','".$rowtmpheader['Tmp_Floor_File']."','".$rowtmpheader['Tmp_Cabinet_File']."','".$rowtmpheader['Tmp_Drawer_File']."',";
					$sqlinslandheader.="'".$rowtmpheader['Tmp_Folder_No_File']."','".$rowtmpheader['Tmp_SLI']."','".$rowtmpheader['DTE']."','".$rowtmpheader['Tmp_Street']."','-','".$rowtmpheader['Tmp_Desa']."',";
					$sqlinslandheader.="'".$rowtmpheader['Tmp_Kec']."','".$rowtmpheader['Tmp_Kel']."','".$rowtmpheader['Tmp_City_Kab']."','".$rowtmpheader['Tmp_City_Kab_Name']."','".$rowtmpheader['Tmp_RT']."',";
					$sqlinslandheader.="'".$rowtmpheader['Tmp_RW']."','".$rowtmpheader['Tmp_Province']."','".$rowtmpheader['Tmp_Blok']."','".$rowtmpheader['Tmp_Area']."','".$rowtmpheader['Tmp_Field_Map_No']."','".$rowtmpheader['Tmp_PIC_Owner']."',";
					$sqlinslandheader.="'-','".$rowtmpheader['Tmp_Issued_Date']."','".$rowtmpheader['Tmp_Expired_Date']."','-','-','-','".$rowtmpheader['Tmp_Level']."','-','".$rowtmpheader['Tmp_Folder_Ref']."',";;
					$sqlinslandheader.="'".$rowtmpheader['Tmp_Class']."','".$rowtmpheader['Tmp_Group']."','".$rowtmpheader['Tmp_Model']."','".$rowtmpheader['Tmp_Loc_Doc']."','".$rowtmpheader['Tmp_Doc_No_DKM']."',";
					$sqlinslandheader.="'A','$user',GETDATE(),'$user',GETDATE());";					
					if($rowchecklandheader['jumlandheader']==0){
						file_put_contents("uploads/sqllandheader.txt", $sqlinslandheader."\n", FILE_APPEND | LOCK_EX);
						//runSQL_srv_amecs($sqlinslandheader);
						$statement3 = $conn_sql_amecs_trans->prepare($sqlinslandheader);
						$statement3->execute();						
					}
					$sqlcntseqn="select Tmp_Folder,DP_Group_Code,DP_Detail_Code,count(*) as jumseqn from dbo.Template_Upload_Detail_Bridge";
					$sqlcntseqn.=" where Tmp_Folder='".$rowtmpheader['Tmp_Folder']."' and Doc_Type='TNH' group by Tmp_Folder,DP_Group_Code,DP_Detail_Code";
					//$rescntseqn=runSQL_srv_amecs($sqlcntseqn);
					$querybrdg3 = $conn_sql_amecs_trans->prepare($sqlcntseqn);
					$querybrdg3->execute();
					while($rowcntseqn=$querybrdg3->fetch( PDO::FETCH_ASSOC )){
						$cntseqn=$rowcntseqn['jumseqn'];
						$sqlchkmaxseqndet="select max(Detail_Seqn) as maxseqn from dbo.Template_Upload_Detail where Doc_Type='TNH' and Tmp_Folder='".$rowtmpheader['Tmp_Folder']."' ";
						$sqlchkmaxseqndet.="and DP_Group_Code='".$rowcntseqn['DP_Group_Code']."' and DP_Detail_Code='".$rowcntseqn['DP_Detail_Code']."'";
						$reschkmaxseqndet=runSQL_srv_amecs($sqlchkmaxseqndet);
						$rowchkmaxseqndet=$reschkmaxseqndet->fetch( PDO::FETCH_ASSOC );
						//$log.=$sqlchkmaxseqndet.'<br>';
						if(($rowchkmaxseqndet)&&($rowchkmaxseqndet['maxseqn']<=$cntseqn)){
							$seq=$rowchkmaxseqndet['maxseqn'];
						}
						else{
							$seq=0;
						}						
						//$log.='DP Group Code = '.$rowcntseqn['DP_Group_Code'].' dan DP Detail Code = '.$rowcntseqn['DP_Detail_Code'].' dan cntseqn = '.$cntseqn.' dan i = '.$i.' dan max seqn = '.$rowchkmaxseqndet['maxseqn'].'<br>';
						$sqltmpbridge="select * from dbo.Template_Upload_Detail_Bridge where Doc_Type='TNH' and Tmp_Folder='".$rowtmpheader['Tmp_Folder']."' and Tmp_Upload_Flag='N'";
						$sqltmpbridge.=" and Flow_Type='DOC' and DP_Group_Code='".$rowcntseqn['DP_Group_Code']."' and DP_Detail_Code='".$rowcntseqn['DP_Detail_Code']."'";
						//$restmpbridge=runSQL_srv_amecs($sqltmpbridge);
						$querybrdg4 = $conn_sql_amecs_trans->prepare($sqltmpbridge);
						$querybrdg4->execute();
						while($rowtmpbridge=$querybrdg4->fetch( PDO::FETCH_ASSOC )){
							$seq++;
							$sqlupddetailbridge="update dbo.Template_Upload_Detail_Bridge set Tmp_Upload_Flag='Y' where Doc_Type='TNH' and Tmp_Folder='".$rowtmpheader['Tmp_Folder']."'";
							if(is_null($rowtmpbridge['Tmp_Col_Varchar1'])){
								$sqlupddetailbridge.=" and Flow_Type='DOC' and DP_Group_Code='".$rowtmpbridge['DP_Group_Code']."' and DP_Detail_Code='".$rowtmpbridge['DP_Detail_Code']."' and Tmp_Col_Varchar1 is null";
							}
							else{
								$sqlupddetailbridge.=" and Flow_Type='DOC' and DP_Group_Code='".$rowtmpbridge['DP_Group_Code']."' and DP_Detail_Code='".$rowtmpbridge['DP_Detail_Code']."' and Tmp_Col_Varchar1='".$rowtmpbridge['Tmp_Col_Varchar1']."'";
							}
							if(is_null($rowtmpbridge['Tmp_Col_Varchar2'])){
								$sqlupddetailbridge.=" and Tmp_Col_Varchar2 is null and Tmp_Link_Path='".$rowtmpbridge['Tmp_Link_Path']."'";
							}
							else{
								$sqlupddetailbridge.=" and Tmp_Col_Varchar2='".$rowtmpbridge['Tmp_Col_Varchar2']."' and Tmp_Link_Path='".$rowtmpbridge['Tmp_Link_Path']."'";
							}
							//runSQL_srv_amecs($sqlupddetailbridge);
							$statement4 = $conn_sql_amecs_trans->prepare($sqlupddetailbridge);
							$statement4->execute();
							$sqlinstmpdetail="insert into dbo.Template_Upload_Detail values";
							$sqlinstmpdetail.="('TNH','".$rowtmpbridge['Tmp_Folder']."','".$rowtmpbridge['DP_Group_Code']."','".$rowtmpbridge['DP_Detail_Code']."',";
							$sqlinstmpdetail.=$seq.",'".$rowtmpbridge['Flow_Type']."','".$rowtmpbridge['Tmp_Col_Varchar1']."','".$rowtmpbridge['Tmp_Col_Varchar2']."',";
							$sqlinstmpdetail.="'".$rowtmpbridge['Tmp_Col_Varchar3']."','".$rowtmpbridge['Tmp_Col_Varchar4']."','".$rowtmpbridge['Tmp_Col_Varchar5']."',";
							$sqlinstmpdetail.="'".$rowtmpbridge['Tmp_Col_Varchar6']."','".$rowtmpbridge['Tmp_Col_Varchar7']."','".$rowtmpbridge['Tmp_Col_Varchar8']."',";
							$sqlinstmpdetail.="'".$rowtmpbridge['Tmp_Col_Varchar9']."','".$rowtmpbridge['Tmp_Col_Varchar10']."','".$rowtmpbridge['Tmp_Col_Varchar11']."',";
							$sqlinstmpdetail.="'".$rowtmpbridge['Tmp_Col_Varchar12']."','".$rowtmpbridge['Tmp_Col_Varchar13']."','".$rowtmpbridge['Tmp_Col_Varchar14']."',";
							$sqlinstmpdetail.="'".$rowtmpbridge['Tmp_Col_Varchar15']."','".$rowtmpbridge['Tmp_Col_Varchar16']."','".$rowtmpbridge['Tmp_Col_Varchar17']."',";
							$sqlinstmpdetail.="'".$rowtmpbridge['Tmp_Col_Varchar18']."','".$rowtmpbridge['Tmp_Col_Varchar19']."','".$rowtmpbridge['Tmp_Col_Varchar20']."',";
							$sqlinstmpdetail.=($rowtmpbridge['Tmp_Col_Integer1']?$rowtmpbridge['Tmp_Col_Integer1']:'NULL').",".($rowtmpbridge['Tmp_Col_Integer2']?$rowtmpbridge['Tmp_Col_Integer2']:'NULL').",".($rowtmpbridge['Tmp_Col_Integer3']?$rowtmpbridge['Tmp_Col_Integer3']:'NULL').",";
							$sqlinstmpdetail.=($rowtmpbridge['Tmp_Col_Integer4']?$rowtmpbridge['Tmp_Col_Integer4']:'NULL').",".($rowtmpbridge['Tmp_Col_Integer5']?$rowtmpbridge['Tmp_Col_Integer5']:'NULL').",".($rowtmpbridge['Tmp_Col_Integer6']?$rowtmpbridge['Tmp_Col_Integer6']:'NULL').",";
							$sqlinstmpdetail.=($rowtmpbridge['Tmp_Col_Integer7']?$rowtmpbridge['Tmp_Col_Integer7']:'NULL').",".($rowtmpbridge['Tmp_Col_Integer8']?$rowtmpbridge['Tmp_Col_Integer8']:'NULL').",".($rowtmpbridge['Tmp_Col_Integer9']?$rowtmpbridge['Tmp_Col_Integer9']:'NULL').",".($rowtmpbridge['Tmp_Col_Integer10']?$rowtmpbridge['Tmp_Col_Integer10']:'NULL').",";
							$sqlinstmpdetail.=($rowtmpbridge['Tmp_Col_Numeric1']?$rowtmpbridge['Tmp_Col_Numeric1']:'NULL').",".($rowtmpbridge['Tmp_Col_Numeric2']?$rowtmpbridge['Tmp_Col_Numeric2']:'NULL').",".($rowtmpbridge['Tmp_Col_Numeric3']?$rowtmpbridge['Tmp_Col_Numeric3']:'NULL').",";
							$sqlinstmpdetail.=($rowtmpbridge['Tmp_Col_Numeric4']?$rowtmpbridge['Tmp_Col_Numeric4']:'NULL').",".($rowtmpbridge['Tmp_Col_Numeric5']?$rowtmpbridge['Tmp_Col_Numeric5']:'NULL').",".($rowtmpbridge['Tmp_Col_Numeric6']?$rowtmpbridge['Tmp_Col_Numeric6']:'NULL').",";
							$sqlinstmpdetail.=($rowtmpbridge['Tmp_Col_Numeric7']?$rowtmpbridge['Tmp_Col_Numeric7']:'NULL').",".($rowtmpbridge['Tmp_Col_Numeric8']?$rowtmpbridge['Tmp_Col_Numeric8']:'NULL').",".($rowtmpbridge['Tmp_Col_Numeric9']?$rowtmpbridge['Tmp_Col_Numeric9']:'NULL').",".($rowtmpbridge['Tmp_Col_Numeric10']?$rowtmpbridge['Tmp_Col_Numeric10']:'NULL').",";
							$sqlinstmpdetail.=($rowtmpbridge['Tmp_Col_Datetime1']?"'".$rowtmpbridge['Tmp_Col_Datetime1']."'":'NULL').",".($rowtmpbridge['Tmp_Col_Datetime2']?"'".$rowtmpbridge['Tmp_Col_Datetime2']."'":'NULL').",".($rowtmpbridge['Tmp_Col_Datetime3']?"'".$rowtmpbridge['Tmp_Col_Datetime3']."'":'NULL').",".($rowtmpbridge['Tmp_Col_Datetime4']?"'".$rowtmpbridge['Tmp_Col_Datetime4']."'":'NULL').",";
							$sqlinstmpdetail.=($rowtmpbridge['Tmp_Col_Datetime5']?"'".$rowtmpbridge['Tmp_Col_Datetime5']."'":'NULL').",".($rowtmpbridge['Tmp_Col_Datetime6']?"'".$rowtmpbridge['Tmp_Col_Datetime6']."'":'NULL').",".($rowtmpbridge['Tmp_Col_Datetime7']?"'".$rowtmpbridge['Tmp_Col_Datetime7']."'":'NULL').",";
							$sqlinstmpdetail.=($rowtmpbridge['Tmp_Col_Datetime8']?"'".$rowtmpbridge['Tmp_Col_Datetime8']."'":'NULL').",".($rowtmpbridge['Tmp_Col_Datetime9']?"'".$rowtmpbridge['Tmp_Col_Datetime9']."'":'NULL').",".($rowtmpbridge['Tmp_Col_Datetime10']?"'".$rowtmpbridge['Tmp_Col_Datetime10']."'":'NULL').",'";
							$sqlinstmpdetail.=$rowtmpbridge['Tmp_Link_Path']."','".$rowtmpbridge['Tmp_Doc_Auth']."','A','$user',GETDATE(),'$user',GETDATE());";
							$sqlcheckdetail="select count(*) as jum from dbo.Template_Upload_Detail where Doc_Type='TNH' and Tmp_Folder='".$rowtmpbridge['Tmp_Folder']."'";
							$sqlcheckdetail.=" and Flow_Type='DOC' and DP_Group_Code='".$rowtmpbridge['DP_Group_Code']."' and DP_Detail_Code='".$rowtmpbridge['DP_Detail_Code']."' and Tmp_Col_Varchar1='".$rowtmpbridge['Tmp_Col_Varchar1']."'";
							$sqlcheckdetail.=" and Tmp_Col_Varchar2='".$rowtmpbridge['Tmp_Col_Varchar2']."' and Tmp_Link_Path='".$rowtmpbridge['Tmp_Link_Path']."'";
							//$rescheckdetail=runSQL_srv_amecs($sqlcheckdetail);
							$querybrdg5 = $conn_sql_amecs_trans->prepare($sqlcheckdetail);
							$querybrdg5->execute();
							$rowcheckdetail=$querybrdg5->fetch( PDO::FETCH_ASSOC );
							// $sqlcheckdetail="select count(*) as jum from dbo.Template_Upload_Detail where Doc_Type='TNH' and Tmp_Folder='".$rowtmpbridge['Tmp_Folder']."'";
							// $sqlcheckdetail.=" and Flow_Type='DOC' and DP_Group_Code='".$rowtmpbridge['DP_Group_Code']."' and DP_Detail_Code='".$rowtmpbridge['DP_Detail_Code']."' and Tmp_Col_Varchar1='".$rowtmpbridge['Tmp_Col_Varchar1']."'";
							// $sqlcheckdetail.=" and Tmp_Col_Varchar2='".$rowtmpbridge['Tmp_Col_Varchar2']."' and Tmp_Link_Path='".$rowtmpbridge['Tmp_Link_Path']."'";
							// $rescheckdetail=runSQL_srv_amecs($sqlcheckdetail);
							// $rowcheckdetail=$rescheckdetail->fetch( PDO::FETCH_ASSOC );
							$sqldpcol="select * from ST_DP_Column where Doc_Type='TNH' and DP_Group_Code='".$rowtmpbridge['DP_Group_Code']."' and DP_Detail_Code='".$rowtmpbridge['DP_Detail_Code']."'";
							//$resdpcol=runSQL_srv_amecs($sqldpcol);
							$querybrdg6 = $conn_sql_amecs_trans->prepare($sqldpcol);
							$querybrdg6->execute();							
							//$log.=$sqlcheckdetail.'<br>';
							//$log.=$i.'-'.$sqlinstmpdetail.'<br>';
							if($rowcheckdetail['jum']==0){
								//runSQL_srv_amecs($sqlinstmpdetail);
								$statement = $conn_sql_amecs_trans->prepare($sqlinstmpdetail);
								$statement->execute();
								$ndcgrp=get_DP_Detail_Name('TNH',$rowtmpbridge['DP_Group_Code'],$rowtmpbridge['DP_Detail_Code']);
								//$ndcgrp=$dcgrp['Doc_Group_Name'];
								$ndcgrp=str_replace("/","-",$ndcgrp);
								while($rowdpcol=$querybrdg6->fetch( PDO::FETCH_ASSOC )){
									//file_put_contents("uploads/sqldpcol.txt", $sqldpcol."\n", FILE_APPEND | LOCK_EX);
									$sqlinslanddet="insert into dbo.Trx_Land_Detail values('TNH','".$rowtmpbridge['Tmp_Folder']."','".$rowtmpbridge['DP_Group_Code']."','";
									$sqlinslanddet.=$rowtmpbridge['DP_Detail_Code']."','".$rowdpcol['Col_Name1']."',".$seq.",'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',";
									if(strpos($rowdpcol['Col_Setup'],'Varchar')){
										$sqlinslanddet.=($rowtmpbridge[$rowdpcol['Col_Setup']]?"'".$rowtmpbridge[$rowdpcol['Col_Setup']]."'":'NULL').",NULL,NULL,NULL,'-',".($rowtmpbridge['Tmp_Doc_Auth']?"'".$rowtmpbridge['Tmp_Doc_Auth']."'":'NULL').",'A','$user',GETDATE(),'$user',GETDATE());";
										//$sqlinslanddet.=($rowdpcol['Col_Setup']?"'".$rowdpcol['Col_Setup']."'":'NULL').",NULL,NULL,NULL,'-','A','$user',GETDATE(),'$user',GETDATE());";
									}
									else if(strpos($rowdpcol['Col_Setup'],'Integer')){
										$sqlinslanddet.="NULL,".($rowtmpbridge[$rowdpcol['Col_Setup']]?$rowtmpbridge[$rowdpcol['Col_Setup']]:'NULL').",NULL,NULL,'-',".($rowtmpbridge['Tmp_Doc_Auth']?"'".$rowtmpbridge['Tmp_Doc_Auth']."'":'NULL').",'A','$user',GETDATE(),'$user',GETDATE());";
										//$sqlinslanddet.="NULL,".($rowdpcol['Col_Setup']?$rowdpcol['Col_Setup']:'NULL').",NULL,NULL,'-','A','$user',GETDATE(),'$user',GETDATE());";
									}
									else if(strpos($rowdpcol['Col_Setup'],'Numeric')){
										$sqlinslanddet.="NULL,NULL,".($rowtmpbridge[$rowdpcol['Col_Setup']]?$rowtmpbridge[$rowdpcol['Col_Setup']]:'NULL').",NULL,'-',".($rowtmpbridge['Tmp_Doc_Auth']?"'".$rowtmpbridge['Tmp_Doc_Auth']."'":'NULL').",'A','$user',GETDATE(),'$user',GETDATE());";
										//$sqlinslanddet.="NULL,NULL,".($rowdpcol['Col_Setup']?$rowdpcol['Col_Setup']:'NULL').",NULL,'-','A','$user',GETDATE(),'$user',GETDATE());";
									}
									else if(strpos($rowdpcol['Col_Setup'],'Datetime')){
										$sqlinslanddet.="NULL,NULL,NULL,".($rowtmpbridge[$rowdpcol['Col_Setup']]?"'".$rowtmpbridge[$rowdpcol['Col_Setup']]."'":'NULL').",'-',".($rowtmpbridge['Tmp_Doc_Auth']?"'".$rowtmpbridge['Tmp_Doc_Auth']."'":'NULL').",'A','$user',GETDATE(),'$user',GETDATE());";
										//$sqlinslanddet.="NULL,NULL,NULL,".($rowdpcol['Col_Setup']?"'".$rowdpcol['Col_Setup']."'":'NULL').",'-',".($rowtmpbridge['Tmp_Doc_Auth']?"'".$rowtmpbridge['Tmp_Doc_Auth']."'":'NULL').",'A','$user',GETDATE(),'$user',GETDATE());";
									}
									file_put_contents("uploads/sqllanddet.txt", $sqlinslanddet."\n", FILE_APPEND | LOCK_EX);
									//runSQL_srv_amecs($sqlinslanddet);
									$statement5 = $conn_sql_amecs_trans->prepare($sqlinslanddet);
									$statement5->execute();
									//$log.=$sqlinslanddet.'<br>';
								}
								$cols=get_Attach_ColName('TNH',$rowtmpbridge['DP_Group_Code'],$rowtmpbridge['DP_Detail_Code']);
								$colname=$cols['Col_Name1'];
								//$colref=$cols['Col_Setup'];
								//$log.=print_r($dcgrp).'<br>';					
								$q=explode("?",$rowtmpbridge['Tmp_Link_Path']);
								$filenames=basename($q[0]);
								$q[1]=str_replace($filenames,"",$q[0]);
								$q[1]=str_replace(":p:/r/","",$q[1]);
								$q[1]=str_replace("%20"," ",$q[1]);
								$filenames=str_replace("%20"," ",$filenames);
								$info = new SplFileInfo($filenames);
								$filenamereal = $info->getBasename('.'.$info->getExtension());
								//$filename = $idfolder.'-'.$ndcgrp.'.'.$info->getExtension();
								$newfilename=get_rename_format('TNH',$rowtmpbridge['DP_Group_Code'],$rowtmpbridge['DP_Detail_Code']);	
								if($newfilename=='-'){
									$attachfilename = $filenamereal;
									$filenamenew = $filenamereal.'.'.$info->getExtension();
								}
								else{
									if(preg_match_all('/{(.*?)}/', $newfilename, $tmptxt)){
										foreach($tmptxt[1] as $intxt){
											$colref=get_Col_Excel_EQ($intxt);
											//$newfilename=findReplaceBrace($newfilename, $intxt, $data[$seq][$colref[$intxt]]);
											$newfilename=findReplaceBrace($newfilename, $intxt, $rowtmpbridge[$colref]);
										}
										$filenamenew=$newfilename;
									}
									else{
										$filenamenew=$newfilename;
									}
									$attachfilename = $filenamenew;
									$filenamenew = $filenamenew.'.'.$info->getExtension();
								}
								$filename = $idfolder.'/'.$filenamenew;
								$fileext=$info->getExtension();
								//$filepath = 'uploads/'.$filename;
								//$filepath = 'uploads/'.$rowtmpbridge['Tmp_Folder'];
								$filepath = "P:\\\\".$rowtmpbridge['Tmp_Folder'];
								$sqlinslandatt="insert into dbo.Trx_Land_Attach values('TNH','".$rowtmpbridge['Tmp_Folder']."','".$rowtmpbridge['DP_Group_Code']."','";
								$sqlinslandatt.=$rowtmpbridge['DP_Detail_Code']."',".$seq.",'".$colname."',1,'".$ndcgrp."','-','";
								//$sqlinslandatt.=$filepath."','".$filenamereal."','".$fileext."',";
								$sqlinslandatt.=$filepath."','".$attachfilename."','".$fileext."',";
								$sqlinslandatt.="'A','$user',GETDATE(),'$user',GETDATE());";
								//runSQL_srv_amecs($sqlinslandatt);
								$statement6 = $conn_sql_amecs_trans->prepare($sqlinslandatt);
								$statement6->execute();
								file_put_contents("uploads/sqllandatt.txt", $sqlinslandatt."\n", FILE_APPEND | LOCK_EX);
							}
							else{
								//$log.=$sqlinstmpdetail.'<br>';
							}
						}
					}					
					$arr_content['message']= "Inserting Data Tanah... done<br>";
					$arr_content['message'].= "Reading Data Pendukung... done<br>";
					if(($pct<100)&&($initjum>=1)){
						$arr_content['message'].= "Processing Data and Downloading File.. "."(".$pct."%)<br>";
					}
					else{
						$arr_content['message'].= "Processing Data and Downloading File.. done<br>";
					}					
					//file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));
					file_put_contents("uploads/" . $sessfile . ".txt", json_encode($arr_content));
					$initjum++;
				}
				/* if($initjum<=1){
					$arr_content['message'].= "Processing Data and Downloading File.. done<br>";
					file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));
				} */
				
				
				
				/* $log.='File yang diproses  : '.$_POST['filename'].'<br>';
				$log.='Tanggal diproses  : '.date('d-M-Y H:i').'<br>';
				$log.='Total Folder : '.count($arrfolder).'<br>';
				$proc = count($arrfolder) - count($skippedfolder);
				$log.='Jumlah Folder yang diproses : '.$proc.'<br>';
				$log.='Jumlah Folder yang diskip : '.count($skippedfolder).'<br><br>';
				foreach(array_keys($arrfolder) as $idfolder){
					if((is_array($arrfolder[$idfolder]))&&(!in_array($idfolder, $skippedfolder, true))){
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
				$log.='Folder yang tidak diproses : <br>';
				foreach(array_keys($arrfolder) as $idfolder){
					if(in_array($idfolder, $skippedfolder, true)){
					}
				} */
				//$log.=$logcell;
			}
			
			//dbclose_sql_amecs_trans();
		}
		$log.='File yang diproses  : '.$_POST['filename'].'<br>';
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
				}
			}
			
		}
		foreach(array_keys($difffolder) as $idfolder){
			$log.='ID Folder : '.$difffolder[$idfolder].'<br>';
			$log.='Error : Beda ID Folder dengan Data Header<br>';			
		}
		if(($errordate<1)&&($errornum<1)&&($errortext<1)&&($errorfile<1)&&($errorPT<1)&&($errorPC<1)&&($errorprovince<1)&&($errorcitykab<1)&&($errorkecamatan<1)&&($errorkelurahan<1)&&($errormandatory<1)&&($errordate<1)&&($errornum<1)&&($errortext<1)&&($errorfile<1)&&($errorDPHeader<1)&&($errorDPDetail<1)&&($errorDPColumn<1)){
			$conn_sql_amecs_trans->commit();
			dbclose_sql_amecs_trans();
			$arr_content['percent'] = 100;
			$arr_content['message'] = "Done<br>";
		}
		else{
			$conn_sql_amecs_trans->rollBack();
			dbclose_sql_amecs_trans();
			$arr_content['percent'] = 100;
			$arr_content['message'] = "Done<br>";
			foreach(array_keys($arrfolder) as $idfolder){
				//$dirp = "uploads/".$idfolder."/";
				$dirp = "P:\\\\".$idfolder."/";
				closedir(opendir($dirp));
				rrmdir($dirp);
			}
		}
		
		}
		else{
			//$log.='Error, file yang diupload bukan template Data Tanah<br>';
			$arr_content['percent'] = 100;
			$arr_content['message'] = "Error, file yang diupload bukan template Data Tanah<br>";
			//file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));
			file_put_contents("uploads/" . $sessfile . ".txt", json_encode($arr_content));
		}
		//$log.=print_r($arrcompare['Dasar_Kepemilikan-Sertifikat Hak Pakai'],true);
		//$log.='<br>';
		$reader->close();
		//debug_to_console($colref);
/*
?>
<!--<tbody>-->
<?

?>
<!--<tr>-->
<?
*/

/*			//echo "<br>";
?>
<!--</tr>-->
<?
		//}
?>
<!--</tbody>
<!--</table>-->
<?
*/
		echo $log;
	}
	if(isset($_POST['action'])){
		$path = "uploads/".$_POST['filedelete'];
		unlink($path);
		echo "deleted";
	}
?>