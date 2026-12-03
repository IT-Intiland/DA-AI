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
$userCC="ID01001710";
$userCC_Class=1;
$userPC=substr($userCC, 0, 7);
//$userPC="-";
$userEC=substr($userCC, 0, 4);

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
	
	function downloadFileSharePoint($credentials, $srcPath, $newDir, $targetFile){
		global $doc_folder,$dir_sep;
		if($srcPath<>''){
/* Hendra - 20250414 - Start */
//			$src_path=str_replace('\\','/',$src_path);
/* Hendra - 20250414 - End */
			$q=explode("?",$srcPath);
			$filenames=basename($q[0]);
			$q[1]=str_replace($filenames,"",$q[0]);
			$q[1]=str_replace(":b:/r/","",$q[1]);
			$q[1]=str_replace(":p:/r/","",$q[1]);
			$q[1]=str_replace("%20"," ",$q[1]);
			$url=parse_url($q[1]);
			$filenames=urldecode($filenames);
//			$t = explode('/', $url['path']);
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
			//$targetDir = "P:\\\\ATTACHMENT\\DA\\DA_TEMP\\".$targetDir."\\";
			if($dir_sep=="/"){
				//$targetDir = $doc_folder.'/DA_TEMP/'.$newDir.'/';
				$targetDir = $doc_folder.$dir_sep.'DA_TEMP'.$dir_sep.$newDir.$dir_sep;
			}
			else{
				$dir_sep = "\\";
				$targetDir = $doc_folder.$dir_sep.'DA_TEMP'.$dir_sep.$newDir.$dir_sep;
			}
			if(!is_dir($targetDir)){
				@mkdir($targetDir, 0755);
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
echo"File: ". $targetFilePath ." terkirim dari ". $fileContent ."<br/>";
print "File {$fileUrl} has been downloaded successfully\r\n";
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
		$prfile=$_POST['prfile'];
		$username = env('LEGACY_SP_USER');
		$password = env('LEGACY_SP_PASS');
		$credentials = new UserCredentials($username, $password);
		$xlsfile=$_POST['filename'];
		//$path = "uploads/Data Center Migration Template.xlsx";
		$path = "uploads/".$_POST['filename'];
		//$path = "P:\\\\Template\\".$_POST['filename'];
		// open the file						
		$reader = ReaderEntityFactory::createXLSXReader();
		$reader->open($path);
		$data=array();
		$arrfolder=array();
		$arr_content=array();
		$colketmaster=array();
		$collinkpath=0;
		$colorigdoc=0;
		$arrcompare=array(array());
		$errordef=array();
		$filename=array(array());
		$log="";
		$logcell="";
		$llog="";
		$tmpName=array();
		

		foreach ($reader->getSheetIterator() as $sheet) {
			//$sheetName[]=$sheet->getName();
			array_push($tmpName,$sheet->getName());
		}
		if (in_array("Summary", $tmpName)){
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
			$errorDPDetail=0;
			$errorDPColumn=0;
			//$errordef=array();
			$numerror=0;
			//dbconnect_sql_amecs_trans();
			//$conn_sql_amecs_trans->beginTransaction();
			
			foreach ($reader->getSheetIterator() as $sheet) {
				if($sheet->getName()=="Summary"){
					$i=0;
					$sheetname=$sheet->getName();
					$rowsi=$sheet->getRowIterator();
					$jm=-1;
					$sqlins="";				
					$sqlinsdet="";
					$skippedfolder=array();
					$listfolder=array();				
					$arr_content['percent'] = "0";
					$arr_content['message'] = "Processing...<br>";	
					//file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));
					file_put_contents("uploads/" . $prfile . ".txt", json_encode($arr_content));
					foreach ($rowsi as $rowx) {
						$jm++;
					}
					foreach ($rowsi as $row) {
						$i++;
						$y=0;						
						if($i==1){
							$coldescdt=array();
							foreach ($row->getCells() as $cell) {
								$y++;
								$data[$i][$y]=$cell->getValue();
								$coldescdt[$y]=$data[$i][$y];
								if(strstr($data[$i][$y],"Link")){
									$collinkpath=$y;
								}
								else if(strstr($data[$i][$y],"Dokumen")){
									$colorigdoc=$y;
								}
							}
						}
						else if($i>=2){
							/*Excel Column : 1. ID 2. No. DIN 3. Type Dokumen 4. Nama Dokumen 5. No Dokumen 6. No. SLI 7. Lokasi Dokumen 8. Tanggal Terbit 9. Tanggal Masa Berlaku Habis
							10. PT. 11. Proyek 12. Provinsi 13. Kota/Kabupaten 14. Kota/Kabupaten Name 15. Dokumen Original (Y/N) 16. Link Address */
							/*DB Column : 1. Doc_Type 2. Tmp_Folder 3. Tmp_DIN 4. Tmp_Field_Map_No 5. Tmp_Doc_No 6. Tmp_SLI 7. Tmp_Loc_Doc 8. Tmp_Issued_Date 9. Tmp_Expired_Date
							10. Tmp_EC_Loc 11. Tmp_PC_Loc 12. Tmp_EC_Owner 13. Tmp_PC_Owner 14. Tmp_Province 15. Tmp_City_Kab 16. Tmp_City_Kab_Name 17. Tmp_Kec 18. Tmp_Desa
							19. Tmp_Kel 20. Tmp_RT 21. Tmp_RW 22. Tmp_Blok 23. Tmp_Area 24. Tmp_Desc 25. Tmp_Loc_File 26. Tmp_Floor_File 27. Tmp_Board_File 28. Tmp_Rack_File
							29. Tmp_Folder_No_File 30. Tmp_Street 31. Tmp_Doc_Type 32. Tmp_Folder_Ref 33. Tmp_PIC_Owner 34. Tmp_Cat 35. Tmp_Level 36. Tmp_Class 37. Tmp_Group
							38. Tmp_Model 39. Sts_Record 40. UE 41. DTE 42. UU 43. DTU */
							/*DB Column : 1. Doc_Type 2. Tmp_Folder 3. DP_Group_Code 4. DP_Detail_Code 5. Detail_Seqn 
							6. Tmp_Col_Varchar1 7. Tmp_Col_Varchar2 8. Tmp_Col_Varchar3 9. Tmp_Col_Varchar4 10. Tmp_Col_Varchar5 
							11. Tmp_Col_Varchar6 12. Tmp_Col_Varchar7 13. Tmp_Col_Varchar8 14. Tmp_Col_Varchar9 15. Tmp_Col_Varchar10 
							16. Tmp_Col_Varchar11 17. Tmp_Col_Varchar12 18. Tmp_Col_Varchar13 19. Tmp_Col_Varchar14 20. Tmp_Col_Varchar15 
							21. Tmp_Col_Varchar16 22. Tmp_Col_Varchar17 23. Tmp_Col_Varchar18 24. Tmp_Col_Varchar19 25. Tmp_Col_Varchar20 
							26. Tmp_Col_Integer1 27. Tmp_Col_Integer2 28. Tmp_Col_Integer3 29. Tmp_Col_Integer4 30. Tmp_Col_Integer5 
							31. Tmp_Col_Integer6 32. Tmp_Col_Integer7 33. Tmp_Col_Integer8 34. Tmp_Col_Integer9 35. Tmp_Col_Integer10 
							36. Tmp_Col_Numeric1 37. Tmp_Col_Numeric2 38. Tmp_Col_Numeric3 39. Tmp_Col_Numeric4 40. Tmp_Col_Numeric5 
							41. Tmp_Col_Numeric6 42. Tmp_Col_Numeric7 43. Tmp_Col_Numeric8 44. Tmp_Col_Numeric9 45. Tmp_Col_Numeric10 
							46. Tmp_Col_Datetime1 47. Tmp_Col_Datetime2 48. Tmp_Col_Datetime3 49. Tmp_Col_Datetime4 50. Tmp_Col_Datetime5 
							51. Tmp_Col_Datetime6 52. Tmp_Col_Datetime7 53. Tmp_Col_Datetime8 54. Tmp_Col_Datetime9 55. Tmp_Col_Datetime10 
							56. Tmp_Link_Path 57. Tmp_Doc_Auth 58. Sts_Record 59. UE 60. DTE 61. UU 62. DTU */
							$sql="insert into dbo.Template_Upload_Header values('PRB',";
							$sqlins.="insert into dbo.Template_Upload_Header values('PRB',";
							$sqldet="insert into dbo.Template_Upload_Detail_Bridge values('PRB',";
							$sqlinsdet.="insert into dbo.Template_Upload_Detail_Bridge values('PRB',";
							foreach ($row->getCells() as $cell) {
								$y++;							
								$data[$i][$y]=$cell->getValue();
								if($data[$i][1]<>''){
									if (!$data[$i][$y] instanceof DateTime){
										$data[$i][$y]=str_replace("'", "", $data[$i][$y]);
									}
									if($y==1){//ID Folder
										$arrfolder[$data[$i][$y]]=array();
										//$ss="'".$data[$i][$y]."','DOC','','-',";  //without EC_Owner,PC_Owner,CC_Owner, CC_Class
										//$sdet="'".$data[$i][$y]."','DOC','TDC',";  //without EC_Owner,PC_Owner,CC_Owner, CC_Class
										$ss="'".$data[$i][$y]."','$userEC','$userPC','$userCC','$userCC_Class','DOC','','-',";
										$sdet="'".$data[$i][$y]."','DOC','TDC',";
										$idfolder=$data[$i][$y];
										$errordef[$idfolder]=array();
										array_push($listfolder,$data[$i][$y]);
										$arrfolder[$idfolder]['numfile']=0;
										$arrfolder[$idfolder]['success']=0;
										$arrfolder[$idfolder]['failed']=0;								
									}
									/* else if($y==2){//No DIN
										$ss="'".$data[$i][$y]."','-',";
										$sdet="";
									} */
									else if($y==2){//Type Dokumen
										$docgroupcode=get_Doc_Group_Code_Permit550($data[$i][$y]);
										if($docgroupcode<>''){
											//$ss="'".$docgroupcode['DP_Detail_Code']."',";
											$ss="'".$docgroupcode."',";
											$docgroupname=$data[$i][$y];
											$newdocgroupname=str_replace("/","-",$docgroupname);
											//$sdet="'".$docgroupcode."',"; // without '$userEC','$userPC','$userCC','$userCC_Class'
											$sdet="'".$docgroupcode."','$userEC','$userPC','$userCC',";
											$errordef[$idfolder]['errordpdetail']=0;									
										}
										else{
											$ss="'-',";
											$docgroupname='-';
											$newdocgroupname='-';
											//$sdet="'-',";// without '$userEC','$userPC','$userCC','$userCC_Class'
											$sdet="'-','$userEC','$userPC','$userCC',";
											$errordef[$idfolder]['errordpdetail']=1;
											$errordef[$idfolder]['cellnumdpdetail']=numToB26($y).($i);
											$errorDPDetail++;
											$numerror++;
										}
										$errordef[$idfolder]['doctype']=$docgroupcode;
										//$ss="'".$data[$i][$y]."',";
										//$ss="'".$data[$i][$y]."','-',";
									}
									else if($y==3){//Nama Dokumen					
										/* $ss="'".$data[$i][$y]."',";
										$sdet="'".$data[$i][$y]."',"; */
										$ss="'".$docgroupname."',";
										//$sdet="'".$docgroupcode['Doc_Group_Name']."',";
										$sdet="'".$data[$i][$y]."',";
									}
									else if($y==4){//No Dokumen					
										$ss="'".$data[$i][$y]."',";
										$sdet="'".$data[$i][$y]."',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,";								
									}
									else if($y==5){//SLI					
										//$ss="'".$data[$i][$y]."',";
										//$sdet="";
										$SLI=strtoupper($data[$i][$y]);
										if($SLI<>'-'){
											$floorsli = substr($SLI, 0, 2);
											$cabinetsli = substr($SLI, 2, 3);
											$drawersli = substr($SLI, 5, 1);
											$foldersli = substr($SLI, 6, 3);
											if(checkSLI($floorsli,$cabinetsli,$drawersli,$foldersli)=="OK"){
												$errordef[$idfolder]['errorsli']=0;
												$errorsli=0;
											}
											else{
												$errordef[$idfolder]['errorsli']=1;
												$errordef[$idfolder]['cellnumsli']=numToB26($y).($i);
												$errorsli=1;
											}
										}
										else if($SLI=='-'){
											$floorsli = $SLI;
											$cabinetsli = $SLI;
											$drawersli = $SLI;
											$foldersli = $SLI;
											$errordef[$idfolder]['errorsli']=0;
											$errorsli=0;
										}
										else{
											$SLI='-';
											$floorsli = $SLI;
											$cabinetsli = $SLI;
											$drawersli = $SLI;
											$foldersli = $SLI;
											$errordef[$idfolder]['errorsli']=0;
											$errorsli=0;
										}
										$ss="'".$SLI."',";
										$sdet="";
									}
									else if($y==6){//Lokasi Dok					
										$ss="'".$data[$i][$y]."',";
										$sdet="";
									}
									else if($y==7){//ISSUED BY
										$ss="";
										$ss8="'".$data[$i][$y]."',";
										$sdet="";
									}							
									else if($y==8){//Issued Date				
										$errordef[$idfolder]['errordate']=0;
										if ($data[$i][$y] instanceof DateTime){
											$ss="'".$data[$i][$y]->format('Y-m-d H:i:s')."',".$ss8;
											$sdet="'".$data[$i][$y]->format('Y-m-d H:i:s')."',";
											//$errordef[$idfolder]['errordate']=0;
										}
										else{
											$errordef[$idfolder]['errordate']=1;
											if(($data[$i][$y]<>'')&&($data[$i][$y]<>'-')){
												$xx=$i+1;
												//$errordef[$idfolder]['errordate']=1;
												$errordef[$idfolder]['cellnumdate']=numToB26($y).($i);
												if(isset($arrfolder[$idfolder]['logcell'])){
													$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$y].' - Cell '.numToB26($y).$xx.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
												}
												else{
													$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$y].' - Cell '.numToB26($y).$xx.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
												}
												//$ss="'".$data[$i][$y]."',".$ss8;
												//$sdet="'".$data[$i][$y]."',";
												$ss="NULL,".$ss8;
												$sdet="NULL,";
												$errordate++;											
												$numerror++;
											}
											else{
												$ss="NULL,".$ss8;
												$sdet="NULL,";
												//$errordef[$idfolder]['errordate']=0;
											}
										}
										//$sdet="";
									}
									else if($y==9){//Expired Date
										//$errordef[$idfolder]['errordate']=0;
										if ($data[$i][$y] instanceof DateTime){
											$ss="'".$data[$i][$y]->format('Y-m-d H:i:s')."',";
											$sdet="'".$data[$i][$y]->format('Y-m-d H:i:s')."',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,";
											//$errordef[$idfolder]['errordate']=0;
										}
										else{									
											if(($data[$i][$y]<>'')&&($data[$i][$y]<>'-')){
												$xx=$i+1;
												if(isset($arrfolder[$idfolder]['logcell'])){
													$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$y].' - Cell '.numToB26($y).$xx.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
												}
												else{
													$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$y].' - Cell '.numToB26($y).$xx.' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
												}
												$ss="'".$data[$i][$y]."',";
												//$sdet="'".$data[$i][$y]."',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,";
												$sdet="NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,";
												$errordate++;
												$errordef[$idfolder]['errordate']=1;
												$errordef[$idfolder]['cellnumdate']=numToB26($y).($i);
												$numerror++;
											}
											else{
												$ss="NULL,";
												$sdet="NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,";
												//$errordef[$idfolder]['errordate']=0;
											}
										}
										//$sdet="";
									}
									else{
										if($data[$i][$y]<>''){									
											$xx=$i+1;
											if ($data[$i][$y] instanceof DateTime){
												if(isset($arrfolder[$idfolder]['logcell'])){
													$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$y].' - Cell '.numToB26($y).$xx.' adalah datetime, seharusnya format text sesuai ketentuan.<br>';
												}
												else{
													$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$y].' - Cell '.numToB26($y).$xx.' adalah datetime, seharusnya format text sesuai ketentuan.<br>';
												}
												$ss="'-',";
												$errortext++;
												$errordef[$idfolder]['errortext']=1;
												$errordef[$idfolder]['cellnumtext']=numToB26($y).($i);
												$numerror++;
											}
											else{
												/* if($y==5){
													$ss="";
												} */
												$errordef[$idfolder]['errortext']=0;
												if($y==10){
													//$ss="'".get_EC($data[$i][$y])."',";
													//$t1="'".get_EC($data[$i][$y])."',";											
													if(get_EC(trim($data[$i][$y]))==''){
														$errorPT++;
														$numerror++;
														$errordef[$idfolder]['errorPT']=1;
														$errordef[$idfolder]['cellnumPT']=numToB26($y).($i);													
														$kodePT='-';
														$ss="'-',";												
													}
													else{
														$kodePT=get_EC(trim($data[$i][$y]));
														$ss="'".$kodePT."',";
														$errordef[$idfolder]['errorPT']=0;
													}
													$t1="'".$kodePT."',";
													$sdet="";
												}
												else if($y==11){
													//$ss="'".get_PC($data[$i][$y])."',";
													//$t2="'".get_PC($data[$i][$y])."',";
													//$sdet="";
													if((trim($data[$i][$y])=='')||(trim($data[$i][$y])=='-')){
														$kodePC='-';
														$errordef[$idfolder]['errorPC']=0;
													}
													else{
														if(get_PC(trim($data[$i][$y]))==''){
															$errorPC++;
															$numerror++;
															$errordef[$idfolder]['errorPC']=1;
															$errordef[$idfolder]['cellnumPC']=numToB26($y).($i);
															$kodePC='-';
															$ss="'-',";												
														}
														else{
															$kodePC=get_PC(trim($data[$i][$y]));
															$ss="'".$kodePC."',";
															$errordef[$idfolder]['errorPC']=0;
														}
													}
													$t2="'".$kodePC."',";
													$sdet="";
												}
												else if($y==12){
													//$ss=$t1.$t2."'".$data[$i][$y]."',"; //old - kolom EC_Owner,PC_Owner blm geser
													$ss="'".$data[$i][$y]."',"; //new kolom EC_Owner,PC_Owner geser depan
													$sdet="";
													$province=$data[$i][$y];
													if(checkProvince($province)==0){
														$errorprovince++;
														$numerror++;
														$errordef[$idfolder]['errorprovince']=1;
														$errordef[$idfolder]['cellnumprovince']=numToB26($y).($i);
														if(isset($arrfolder[$idfolder]['logcell'])){
															$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$y].' - Cell '.numToB26($y).$xx.' : Data Provinsi tidak ditemukan<br>';
														}
														else{
															$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$y].' - Cell '.numToB26($y).$xx.' : Data Provinsi tidak ditemukan<br>';
														}
													}
													else{
														$errordef[$idfolder]['errorprovince']=0;
													}
												}
												else if($y==13){
													$ss="'".$data[$i][$y]."',";
													$sdet="";
												}
												else if($y==14){
													//$ss="'Kot','".$data[$ii][$yy]."',";
													//$ss="'".$data[$i][$y]."',";
													//$ss="'".$data[$i][$y]."','-','-','-','-','-','-',0,'-','-','-','-','-','-','-','-','-','-','-','-','-','-','-','-','$xlsfile','A','$user',GETDATE(),'$user',GETDATE()";
													//$ss="'-','-','-','-','-','-','-','".$provinceorig."','A','$user',GETDATE(),'$user',GETDATE()";
													$ss="'".$data[$i][$y]."','-','-','-','-','-','-',0,'-','JKT01','".$floorsli."','".$cabinetsli."','".$drawersli."','".$foldersli."','-','PB','-','-','-','-','-','-','-','-','$xlsfile','A','$user',GETDATE(),'$user',GETDATE()";
													$sdet="";
													$citykab=$data[$i][13];
													$citykabname=$data[$i][$y];
													if(checkCityKab($province,$citykab,$citykabname)==0){
														$errorcitykab++;
														$numerror++;
														$errordef[$idfolder]['errorcitykab']=1;
														$errordef[$idfolder]['cellnumcitykab']=numToB26($y).($i);
														if(isset($arrfolder[$idfolder]['logcell'])){
															$arrfolder[$idfolder]['logcell'].='Kolom '.$coldescdt[$y].' - Cell '.numToB26($y).$xx.' : Data Kota/Kabupaten tidak ditemukan<br>';
														}
														else{
															$arrfolder[$idfolder]['logcell']='Kolom '.$coldescdt[$y].' - Cell '.numToB26($y).$xx.' : Data Kota/Kabupaten tidak ditemukan<br>';
														}
													}
													else{
														$errordef[$idfolder]['errorcitykab']=0;
													}
												}										
												else if($y==$colorigdoc){
													$ss="";
													if($data[$i][$y]=='Y'){
														$origdoc='OR';
														//$sdet="'OR',";
													}
													else{
														$origdoc='CP';
														//$sdet="'CP',";
													}
													$origdoc="'".$origdoc."', ";
												}
												else if($y==$collinkpath){
													$ss="";
													$src_path = $data[$i][$y];
													$src_path = ltrim($src_path);
													$src_path=urldecode($src_path);
													$errordef[$idfolder]['errorfile']=0;
													// windows sharing
													/*
													$fileUrl = str_replace(' ', '%20', $src_path);
													$orig_file = basename($src_path); //--> windows sharing
													$realname = explode('?',$fileUrl);
													$realnamess = explode("/",$realname[0]);
													$realnamess[0] = str_replace("\/", "/", $realnamess[0]);
													$jums = sizeof($realnamess);
													$files = explode('.',$realnamess[$jums-1]);
													$new_file = $files[0]."-".date('mdY-His').".".$files[1];
													$dest_path = "uploads/".$new_file;
													
													//copy($src_path,$dest_path); --> windows sharing
													//@$data = file_get_contents($realnamess[0], false, $context);
													//file_put_contents($dest_path, $data);
													*/
													
													//sharepoint
													
/* Hendra - 20250414 - Start */
													$src_path=str_replace('\\','/',$src_path);
/* Hendra - 20250414 - End */
													$q=explode("?",$src_path);
													$filenames=basename($q[0]);
													$q[1]=str_replace($filenames,"",$q[0]);
													$q[1]=str_replace(":p:/r/","",$q[1]);
													$q[1]=str_replace("%20"," ",$q[1]);
													$url=parse_url($q[1]);
//print_r($url)."<br/>";
//echo"<br/>";
//$x=array_column($url, 'scheme');
//echo"<br/>";
//echo"<br/>Isinya: ";
//print_r($x)."<br/>";
//echo"<br/>";
//echo $q[1] ."<br/>";
//print_r( $q[1]);
//echo"<br/>";
//echo"Kesini";die;
//echo"path: ".$url["path"] ." - Host: ". $url["host"] ." - Scheme: ". $url["scheme"];
//die;

													//$filenames=str_replace("%20"," ",$filenames);
													$filenames=urldecode($filenames);
													$t = explode('/', $url['path']);
//echo"Scheme: ". $url['scheme']."<br/>";
//die;
													$urlcredentials=$url['scheme']."://".$url['host'].$t[0]."/".$t[1]."/".$t[2]."/";
													$fileurl = $url['path'].$filenames;
													$info = new SplFileInfo($filenames);
													$filenamereal = $info->getBasename('.'.$info->getExtension());
													$appenddate = date('ymd-His');
													//$filenamenew = $filenamereal.'.'.$info->getExtension();											
													$filenamenew = $idfolder.'-'.$newdocgroupname.'.'.$info->getExtension();											
													$arrfolder[$idfolder]['numfile']++;
													//if(($errordate<>1)&&($errortext<>1)&&($errornum<>1)){
														//$sqlcheckfile="select count(*) as jum from dbo.Template_Upload_Detail_Bridge where Doc_Type='PRB' and Tmp_Folder='".$idfolder."' and Tmp_Link_Path='".$src_path."'";
														//$rescheckfile=runSQL_srv_amecs($sqlcheckfile);
														//$rowcheckfile=$rescheckfile->fetch( PDO::FETCH_ASSOC );
														//if($rowcheckfile['jum']==0){
															try{
																/* if($numerror==0){
																	downloadFileSharePoint($credentials,$src_path,$data[$i][1],$filenamenew);
																	$arrfolder[$idfolder]['success']++;
																	$errordef[$idfolder]['errorfile']=0;
																}
																else{
																	$arrfolder[$idfolder]['failed']++;
																	$errorfile++;
																	$errordef[$idfolder]['errorfile']=1;
																	$errordef[$idfolder]['cellnumfile']=numToB26($y).($i);
																} */
																downloadFileSharePoint($credentials,$src_path,$data[$i][1],$filenamenew);
																$arrfolder[$idfolder]['success']++;
																$errordef[$idfolder]['errorfile']=0;
															}
															catch(Exception $e) {
																if(isset($arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'])){
																	//$arrfolder[$idfolder]['logcelltype'].='Data Pendukung : '.$data[$i][2].' - '.$data[$i][3]."<br>";
																	$arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc'].='Data file - cell '.numToB26($y).$i.' tidak bisa diakses/didownload<br>';
																}
																else{
																	$arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc']='Data file - cell '.numToB26($y).$i.' tidak bisa diakses/didownload<br>';
																}
																$arrfolder[$idfolder]['failed']++;
																$errorfile++;
																$errordef[$idfolder]['errorfile']=1;
																$errordef[$idfolder]['cellnumfile']=numToB26($y).($i);
																$numerror++;
															}
														//}
														//else{
														//	$arrfolder[$idfolder][$data[$i][2]][$data[$i][3]]['logcelldesc']='Data file - cell '.numToB26($y).$i.' sudah pernah di-download<br>';
														//	$arrfolder[$idfolder]['failed']++;
														//	$errorfile++;
														//}
													/* }
													else{
														$arrfolder[$idfolder]['failed']++;
													} */
													//$ssrc_path="'".$src_path."', ";
													$sdet="'".$src_path."',".$origdoc."'N','$xlsfile','A','$user',GETDATE(),'$user',GETDATE()";
													//$sqlinsdesc="'N','A','$user',GETDATE(),'$user',GETDATE()";
													//file_put_contents("uploads/report.txt", json_encode($filecon));
													//file_put_contents("uploads/coldesc.txt", 'Link Path : '.$src_path."\n", FILE_APPEND | LOCK_EX);
													//$log.='Arrcomp : ';
													//$log.=print_r(array_keys($arrcompare),true);
												}
												else{
													$ss="";
												}											
											}
										}
										else{
											/*
											if($yy==16){
												$ss="'-','-','-',";
											}
											else{
												$ss="'-',";
											}*/
											if($y==10){
												$errorPT++;
												$numerror++;
												$errordef[$idfolder]['errorPT']=1;
												$errordef[$idfolder]['cellnumPT']=numToB26($y).($i);													
												$kodePT='-';
												$ss="'-',";
												$sdet="";
											}
											else if($y==11){
												$ss="'-',";
												$errordef[$idfolder]['errorPC']=0;
												$t2="'-',";
												$sdet="";
											}
											else if($y==12){
												$errorprovince++;
												$numerror++;
												$errordef[$idfolder]['errorprovince']=1;
												$errordef[$idfolder]['cellnumprovince']=numToB26($y).($i);
												$ss="'-',";
												$sdet="";
											}
											else if($y==14){
												$errorcitykab++;
												$numerror++;
												$errordef[$idfolder]['errorcitykab']=1;
												$errordef[$idfolder]['cellnumcitykab']=numToB26($y).($i);
												$ss="'-',";
												$sdet="";
											}
										}
									}
									$sql.=$ss;
									$sqlins.=$ss;
									$sqldet.=$sdet;
									$sqlinsdet.=$sdet;
									/* $arrfolder[$idfolder]['numfile']=0;
									$arrfolder[$idfolder]['success']=0;
									$arrfolder[$idfolder]['failed']=0;
									$arrfolder[$idfolder]['processed']=0;
									$arrfolder[$idfolder]['notprocessed']=0; */
								}
							}
							$sqlins = rtrim($sqlins, ",");
							$sql = rtrim($sql, ",");
							$sqlins.=");\n";
							$sql.=");\n";
							$sqlinsdet = rtrim($sqlinsdet, ",");
							$sqldet = rtrim($sqldet, ",");
							$sqlinsdet.=");\n";
							$sqldet.=");\n";
							//file_put_contents("uploads/sqlins.txt", $sql, FILE_APPEND | LOCK_EX);
							//file_put_contents("uploads/sqldet.txt", $sqldet, FILE_APPEND | LOCK_EX);
							//if(($errordate<>1)&&($errortext<>1)&&($errornum<>1)&&($errorprovince<>1)&&($errorcitykab<>1)){
							//if(($errordate<>1)&&($errortext<>1)&&($errornum<>1)){
							if(($errordef[$idfolder]['errordate']<1)&&($errordef[$idfolder]['errortext']<1)&&($errordef[$idfolder]['errordpdetail']<1)&&($errordef[$idfolder]['errorfile']<1)&&($errordef[$idfolder]['errorsli']<1)&&($errordef[$idfolder]['errorPT']<1)&&($errordef[$idfolder]['errorPC']<1)&&($errordef[$idfolder]['errorsli']<1)&&($errordef[$idfolder]['errorprovince']<1)&&($errordef[$idfolder]['errorcitykab']<1)){
								//runSQL_srv_amecs($sql);
								$sqlcheckheader="select count(*) as jum from dbo.Template_Upload_Header where Doc_Type='PRB' and Tmp_Folder='".$idfolder."'";
								$rescheckheader=runSQL_srv_amecs($sqlcheckheader);
								//$querybrdg = $conn_sql_amecs_trans->prepare($sqlcheckheader);
								//$querybrdg->execute();
								$rowcheckheader=$rescheckheader->fetch( PDO::FETCH_ASSOC );
								if($rowcheckheader['jum']==0){
									//runSQL_srv_amecs($sql);
									try{
										runSQL_srv_amecs($sql);
										//$statement = $conn_sql_amecs_trans->prepare($sql);
										//$statement->execute();
										//file_put_contents("uploads/sqlins.txt", $sql, FILE_APPEND | LOCK_EX);
									}
									catch(Exception $e) {
										//$log.='Error : '.$e->getMessage().'<br>';
										//$log.='Kesalahan data header tanah di ID : '.$idfolder.'<br>';
										array_push($skippedfolder,$idfolder);
										//$errordef[$idfolder]['errorheader']='Error : '.$e->getMessage()." -- QRY = ".$sql." errordate = ".$errordef[$idfolder]['errordate'];										
									}
								
									$sqlcheckdetailbrdg="select count(*) as jum from dbo.Template_Upload_Detail_Bridge where Doc_Type='PRB' and Tmp_Folder='".$idfolder."'";
									$sqlcheckdetailbrdg.=" and Flow_Type='DOC' and DP_Group_Code='TDC' and DP_Detail_Code='".$docgroupcode."' and Tmp_Col_Varchar1='".$docgroupname."'";
									$rescheckdetailbrdg=runSQL_srv_amecs($sqlcheckdetailbrdg);
									//$querybrdg = $conn_sql_amecs_trans->prepare($sqlcheckdetailbrdg);
									//$querybrdg->execute();
									$rowcheckdetailbrdg=$rescheckdetailbrdg->fetch( PDO::FETCH_ASSOC );
									if($rowcheckdetailbrdg['jum']==0){
										//runSQL_srv_amecs($sqldet);
										try{
											runSQL_srv_amecs($sqldet);
											//$statement = $conn_sql_amecs_trans->prepare($sqldet);
											//$statement->execute();
											//file_put_contents("uploads/sqldet.txt", $sqldet, FILE_APPEND | LOCK_EX);
										}
										catch(Exception $e) {
											//$log.='Error : '.$e->getMessage().'<br>';
											//$log.='Kesalahan data header tanah di ID : '.$idfolder.'<br>';
											array_push($skippedfolder,$idfolder);
											//$errordef[$idfolder]['errorheader']='Error : '.$e->getMessage()." -- QRY = ".$sqldet." ID Folder = $idfolder errordate = ".$errordef[$idfolder]['errordate'];	
										}
									}							
									//runSQL_srv_amecs($sqldet);
									//file_put_contents("uploads/sqlins.txt", $sql."-".$errorprovince."-".$errorcitykab."-".$errorkecamatan."-".$errorkelurahan, FILE_APPEND | LOCK_EX);
									//file_put_contents("uploads/sqlins.txt", $sql, FILE_APPEND | LOCK_EX);
									//file_put_contents("uploads/sqlins.txt", $sqldet, FILE_APPEND | LOCK_EX);
								}
								else{
									$errordef[$idfolder]['errordup']="Data ".$idfolder." is already exist";
									array_push($skippedfolder,$idfolder);
								}
							}						
							else{
								//$errordef[$idfolder]['errorheader']="Failed to insert data.";
								array_push($skippedfolder,$idfolder);
							}						
									
							$itemp=$i-1;
							$pct = intval(($itemp)/$jm * 100);
							//$arr_content['message'] .= "Inserting Data Tanah... ".$itemp." of ".$jm."(".$pct."%)";
							if($pct<100){
								$arr_content['percent'] = $pct;							
								$arr_content['message'] = "Processing Data Permit-550... ".$itemp." of ".$jm."(".$pct."%)";
							}
							else{
								$arr_content['percent'] = $pct;
								$arr_content['message'] = "Processing Data Permit-550... done";
							}
							file_put_contents("uploads/" . $prfile . ".txt", json_encode($arr_content));
							//file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));
							//file_put_contents("uploads/" . $prfile . ".txt", json_encode($arr_content));
							//$arr_content['message'] .= $i-1 . " row(s) processed from ".$jum." total rows";
							//file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));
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
									
			//$log.=$llog;			
			}
			
			if(($errordate<1)&&($errornum<1)&&($errortext<1)&&($errorfile<1)&&($errorsli<1)&&($errorPT<1)&&($errorPC<1)&&($errorprovince<1)&&($errorcitykab<1)&&($errorkecamatan<1)&&($errorkelurahan<1)&&($errordate<1)&&($errornum<1)&&($errortext<1)&&($errorfile<1)&&($errorDPDetail<1)&&($errorDPColumn<1)){
				//$conn_sql_amecs_trans->commit();
				//dbclose_sql_amecs_trans();
				$arr_content['percent'] = 100;
				$arr_content['message'] = "Processing Data Permit-550... done";
				//file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));
				file_put_contents("uploads/" . $prfile . ".txt", json_encode($arr_content));
			
				//insert into tmp_detail from bridge
				$sqlcntheader="select count(*) as jumtmpheader from dbo.Template_Upload_Header where Tmp_Folder in(";
				$sqltmpheaders="select * from dbo.Template_Upload_Header where Tmp_Folder in(";
				foreach ($listfolder as $key=>$item)
				{
					$allfolder[$key]="'".$item."'";
				}
				$sqltmpheaders.=implode(",",$allfolder);
				$sqltmpheaders.=")";
				$sqlcntheader.=implode(",",$allfolder);
				$sqlcntheader.=")";
				$rescntheader=runSQL_srv_amecs($sqlcntheader);				
				$rowcntheader=$rescntheader->fetch( PDO::FETCH_ASSOC );
				//$log.=$sqltmpheaders.'<br>';
				//$sqltmpheader="select * from dbo.Template_Upload_Header";
				$restmpheader=runSQL_srv_amecs($sqltmpheaders);
				//$querybrdg = $conn_sql_amecs_trans->prepare($sqltmpheaders);
				//$querybrdg->execute();
				$rowcheckheader=$restmpheader->fetch( PDO::FETCH_ASSOC );
				$jm=$rowcntheader['jumtmpheader'];
				//dbclose_sql_amecs_trans();
				$restmpheader=runSQL_srv_amecs($sqltmpheaders);
				//$i=1;
				$itemp=0;
				while($rowtmpheader=$restmpheader->fetch( PDO::FETCH_ASSOC )){
				//while($rowtmpheader=$querybrdg->fetch( PDO::FETCH_ASSOC )){
				//foreach ($rowcnt as $rowtmpheader) {
					//return $rowpc['Col_Format_FIle'];
					$i=1;
					$itemp++;
					$pct = intval(($i)/$jm * 100);
					//$arr_content['message'] .= "Inserting Data Tanah... ".$itemp." of ".$jm."(".$pct."%)";
					/* if($pct<100){
						$arr_content['percent'] = $pct;							
						$arr_content['message'] .= "Processing Data Permit-550... ".$itemp." of ".$jm."(".$pct."%)";
					}
					else{
						$arr_content['percent'] = $pct;
						$arr_content['message'] = "Processing Data Permit-550... done";
					}
					file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content)); */
					$sqlchecklandheader="select count(*) as jumlandheader from dbo.Trx_Land_Header where Doc_Type='PRB' and Land_Folder='".$rowtmpheader['Tmp_Folder']."'";
					$reschecklandheader=runSQL_srv_amecs($sqlchecklandheader);
					$rowchecklandheader=$reschecklandheader->fetch( PDO::FETCH_ASSOC );
					//$querybrdg2 = $conn_sql_amecs_trans->prepare($sqlchecklandheader);
					//$querybrdg2->execute();
					//$rowchecklandheader=$querybrdg2->fetch( PDO::FETCH_ASSOC );					
					//$log.=$sqlchecklandheader."<br>";			
					$sqlinslandheader="insert into dbo.Trx_Land_Header values";
					//$sqlinslandheader.="('PRB','".$rowtmpheader['Tmp_Folder']."','".$rowtmpheader['Flow_Type']."','JKT01','".$rowtmpheader['Tmp_Doc_Group']."','".$rowtmpheader['Tmp_Doc_Group_Name']."',"; //without '$userEC','$userPC','$userCC','$userCC_Class'
					$sqlinslandheader.="('PRB','".$rowtmpheader['Tmp_Folder']."','$userEC','$userPC','$userCC','$userCC_Class','".$rowtmpheader['Flow_Type']."','JKT01','".$rowtmpheader['Tmp_Doc_Group']."','".$rowtmpheader['Tmp_Doc_Group_Name']."',";
					//$sqlinslandheader.="'".$rowtmpheader['Tmp_DIN']."','".$rowtmpheader['Tmp_EC_Owner']."','".$rowtmpheader['Tmp_PC_Owner']."','".$rowtmpheader['Tmp_EC_Loc']."','".$rowtmpheader['Tmp_PC_Loc']."',"; //without '$userEC','$userPC','$userCC','$userCC_Class'
					$sqlinslandheader.="'".$rowtmpheader['Tmp_DIN']."','".$rowtmpheader['Tmp_EC_Loc']."','".$rowtmpheader['Tmp_PC_Loc']."',";
					$sqlinslandheader.="'".$rowtmpheader['Tmp_Desc']."','".$rowtmpheader['Tmp_Loc_File']."','".$rowtmpheader['Tmp_Floor_File']."','".$rowtmpheader['Tmp_Cabinet_File']."','".$rowtmpheader['Tmp_Drawer_File']."',";
					$sqlinslandheader.="'".$rowtmpheader['Tmp_Folder_No_File']."','".$rowtmpheader['Tmp_SLI']."','".$rowtmpheader['DTE']."','".$rowtmpheader['Tmp_Street']."','-','".$rowtmpheader['Tmp_Desa']."',";
					$sqlinslandheader.="'".$rowtmpheader['Tmp_Kec']."','".$rowtmpheader['Tmp_Kel']."','".$rowtmpheader['Tmp_City_Kab']."','".$rowtmpheader['Tmp_City_Kab_Name']."','".$rowtmpheader['Tmp_RT']."',";
					$sqlinslandheader.="'".$rowtmpheader['Tmp_RW']."','".$rowtmpheader['Tmp_Province']."','".$rowtmpheader['Tmp_Blok']."','".$rowtmpheader['Tmp_Area']."','".$rowtmpheader['Tmp_Field_Map_No']."','".$rowtmpheader['Tmp_PIC_Owner']."',";
					//$sqlinslandheader.="'".$rowtmpheader['Tmp_Issued_Date']."','".$rowtmpheader['Tmp_Expired_Date']."','-','-','-','".$rowtmpheader['Tmp_Level']."','-','".$rowtmpheader['Tmp_Folder_Ref']."',";
					$sqlinslandheader.="'".$rowtmpheader['Tmp_Issued_By']."','".$rowtmpheader['Tmp_Issued_Date']."','".$rowtmpheader['Tmp_Expired_Date']."','-','-','-','".$rowtmpheader['Tmp_Level']."','-','".$rowtmpheader['Tmp_Folder_Ref']."',";
					$sqlinslandheader.="'".$rowtmpheader['Tmp_Class']."','".$rowtmpheader['Tmp_Group']."','".$rowtmpheader['Tmp_Model']."','".$rowtmpheader['Tmp_Loc_Doc']."',";
					$sqlinslandheader.="'','A','$user',GETDATE(),'$user',GETDATE());";
					//$sqlinsdacoll="insert into dbo.Trx_DA_Collection_Doc values('PRB','DOC','".$rowtmpheader['Tmp_Folder']."','".$rowtmpheader['Tmp_Folder']."','".$rowtmpheader['Tmp_EC_Owner']."','".$rowtmpheader['Tmp_PC_Owner']."','JKT01','".$rowtmpheader['DTE']."','A','$user',GETDATE(),'$user',GETDATE());"; //without '$userEC','$userPC','$userCC','$userCC_Class'
					//$sqlinsdacoll="insert into dbo.Trx_DA_Collection_Doc values('PRB','".$rowtmpheader['Tmp_Folder']."','$userEC','$userPC','$userCC','$userCC_Class','".$rowtmpheader['Tmp_Folder']."','DOC','JKT01','".$rowtmpheader['DTE']."','A','$user',GETDATE(),'$user',GETDATE());";
					$sqlinsdacoll="insert into dbo.Trx_DA_Collection_Doc values('PRB','".$rowtmpheader['Tmp_Folder']."','$userEC','$userPC','$userCC','$userCC_Class','DOC','JKT01','".$rowtmpheader['DTE']."','A','$user',GETDATE(),'$user',GETDATE());";
					if($rowchecklandheader['jumlandheader']==0){
						//runSQL_srv_amecs($sqlinslandheader);
						try{
							runSQL_srv_amecs($sqlinsdacoll);
							runSQL_srv_amecs($sqlinslandheader);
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
						
					
						$sqltmpbridge="select * from dbo.Template_Upload_Detail_Bridge where Doc_Type='PRB' and Tmp_Folder='".$rowtmpheader['Tmp_Folder']."' and Tmp_Upload_Flag='N'";
						$restmpbridge=runSQL_srv_amecs($sqltmpbridge);
						while($rowtmpbridge=$restmpbridge->fetch( PDO::FETCH_ASSOC )){
						//$querybrdg3 = $conn_sql_amecs_trans->prepare($sqltmpbridge);
						//$querybrdg3->execute();
						//while($rowtmpbridge=$querybrdg3->fetch( PDO::FETCH_ASSOC )){
							$sqlupddetailbridge="update dbo.Template_Upload_Detail_Bridge set Tmp_Upload_Flag='Y' where Tmp_Folder='".$rowtmpbridge['Tmp_Folder']."' and Tmp_Upload_Flag='N'";
							runSQL_srv_amecs($sqlupddetailbridge);
							//$querybrdg4 = $conn_sql_amecs_trans->prepare($sqlupddetailbridge);
							//$querybrdg4->execute();
							$sqlinstmpdetail="insert into dbo.Template_Upload_Detail values"; 
							//$sqlinstmpdetail.="('PRB','".$rowtmpbridge['Tmp_Folder']."','".$rowtmpbridge['DP_Group_Code']."','".$rowtmpbridge['DP_Detail_Code']."',"; // without'$userEC','$userPC','$userCC','$userCC_Class'
							$sqlinstmpdetail.="('PRB','".$rowtmpbridge['Tmp_Folder']."','$userEC','$userPC','$userCC','$userCC_Class','".$rowtmpbridge['DP_Group_Code']."','".$rowtmpbridge['DP_Detail_Code']."',";
							$sqlinstmpdetail.=$i.",'".$rowtmpbridge['Flow_Type']."','".$rowtmpbridge['Tmp_Col_Varchar1']."','".$rowtmpbridge['Tmp_Col_Varchar2']."',";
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
							$sqlinstmpdetail.="'".$rowtmpbridge['Tmp_Col_Datetime1']."','".$rowtmpbridge['Tmp_Col_Datetime2']."','".$rowtmpbridge['Tmp_Col_Datetime3']."','".$rowtmpbridge['Tmp_Col_Datetime4']."',";
							$sqlinstmpdetail.="'".$rowtmpbridge['Tmp_Col_Datetime5']."','".$rowtmpbridge['Tmp_Col_Datetime6']."','".$rowtmpbridge['Tmp_Col_Datetime7']."',";
							$sqlinstmpdetail.="'".$rowtmpbridge['Tmp_Col_Datetime8']."','".$rowtmpbridge['Tmp_Col_Datetime9']."','".$rowtmpbridge['Tmp_Col_Datetime10']."',";
							$sqlinstmpdetail.="'".$rowtmpbridge['Tmp_Link_Path']."','".$rowtmpbridge['Tmp_Doc_Auth']."','A','$user',GETDATE(),'$user',GETDATE());";
							$sqlcheckdetail="select count(*) as jum from dbo.Template_Upload_Detail where Doc_Type='PRB' and Tmp_Folder='".$rowtmpbridge['Tmp_Folder']."'";
							//$sqlcheckdetail.=" and Flow_Type='UPL' and DP_Group_Code='PRB' and DP_Detail_Code='001' and Tmp_Col_Varchar1='".$rowtmpbridge['Tmp_Col_Varchar1']."'";
							$sqlcheckdetail.=" and Flow_Type='DOC' and DP_Group_Code='".$rowtmpbridge['DP_Group_Code']."' and DP_Detail_Code='".$rowtmpbridge['DP_Detail_Code']."'";
							$rescheckdetail=runSQL_srv_amecs($sqlcheckdetail);
							$rowcheckdetail=$rescheckdetail->fetch( PDO::FETCH_ASSOC );
							//$querybrdg5 = $conn_sql_amecs_trans->prepare($sqlcheckdetail);
							//$querybrdg5->execute();
							//$rowcheckdetail=$querybrdg5->fetch( PDO::FETCH_ASSOC );						
							$sqldpcol="select * from ST_DP_Column where Doc_Type='PRB' and DP_Group_Code='".$rowtmpbridge['DP_Group_Code']."' and DP_Detail_Code='".$rowtmpbridge['DP_Detail_Code']."'";
							$resdpcol=runSQL_srv_amecs($sqldpcol);
							//$querybrdg6 = $conn_sql_amecs_trans->prepare($sqldpcol);
							//$querybrdg6->execute();
							//$log.=$sqlinstmpdetail.'<br>';
							if($rowcheckdetail['jum']==0){
								$seq=1;
								//runSQL_srv_amecs($sqlinstmpdetail);
								try{
									runSQL_srv_amecs($sqlinstmpdetail);
									//$statement = $conn_sql_amecs_trans->prepare($sqlinstmpdetail);
									//$statement->execute();
								}
								catch(Exception $e) {
									//$log.='Error : '.$e->getMessage().'<br>';
									//$log.='Kesalahan data header tanah di ID : '.$idfolder.'<br>';
									//array_push($skippedfolder,$idfolder);
								}
								$ndcgrp=get_DP_Detail_Name('PRB',$rowtmpbridge['DP_Group_Code'],$rowtmpbridge['DP_Detail_Code']);
								//$ndcgrp=$dcgrp['Doc_Group_Name'];
								$ndcgrp=str_replace("/","-",$ndcgrp);
								while($rowdpcol=$resdpcol->fetch( PDO::FETCH_ASSOC )){
								//while($rowdpcol=$querybrdg6->fetch( PDO::FETCH_ASSOC )){
									//file_put_contents("uploads/sqldpcol.txt", $sqldpcol."\n", FILE_APPEND | LOCK_EX);
									//$sqlinslanddet="insert into dbo.Trx_Land_Detail values('PRB','".$rowtmpbridge['Tmp_Folder']."','".$rowtmpbridge['DP_Group_Code']."','"; // without '$userEC','$userPC','$userCC','$userCC_Class'
									$sqlinslanddet="insert into dbo.Trx_Land_Detail values('PRB','$userEC','$userPC','$userCC','$userCC_Class','".$rowtmpbridge['Tmp_Folder']."','".$rowtmpbridge['DP_Group_Code']."','";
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
									//file_put_contents("uploads/sqllanddet.txt", $sqlinslanddet."\n", FILE_APPEND | LOCK_EX);
									//runSQL_srv_amecs($sqlinslanddet);
									//$log.=$sqlinslanddet.'<br>';
									try{
										runSQL_srv_amecs($sqlinslanddet);
										//$statement = $conn_sql_amecs_trans->prepare($sqlinslanddet);
										//$statement->execute();
									}
									catch(Exception $e) {
										//$log.='Error : '.$e->getMessage().'<br>';
										//$log.='Kesalahan data header tanah di ID : '.$idfolder.'<br>';
										//array_push($skippedfolder,$idfolder);
									}
								}
								$cols=get_Attach_ColName('PRB',$rowtmpbridge['DP_Group_Code'],$rowtmpbridge['DP_Detail_Code']);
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
								//$filepath = 'uploads/'.$rowtmpbridge['Tmp_Folder'];
								//$filename = $rowtmpbridge['Tmp_Folder'].'-'.$ndcgrp.'.'.$info->getExtension();
								$filename = $rowtmpbridge['Tmp_Folder'].'-'.$ndcgrp;
								$fileext=$info->getExtension();
								//$filepath = 'uploads/'.$rowtmpbridge['Tmp_Folder'].'/'.$filename;
								//$filepath = 'uploads/'.$rowtmpbridge['Tmp_Folder'];
								//$filepath = "P:\\\\".$rowtmpbridge['Tmp_Folder'];
								//$filepath = "P:\\\\ATTACHMENT\\DA\\DA_TEMP\\".$rowtmpbridge['Tmp_Folder'];
								if($dir_sep=="/"){
									$srcpath = $doc_folder.$dir_sep.'DA_TEMP'.$dir_sep.$rowtmpbridge['Tmp_Folder'];
									$filepath = $doc_folder.$dir_sep.'DA_FILES'.$dir_sep.$rowtmpbridge['Tmp_Folder'];									
								}
								else{
									$dir_sep = "\\";
									$srcpath = $doc_folder.$dir_sep.'DA_TEMP'.$dir_sep.$rowtmpbridge['Tmp_Folder'];
									$filepath = $doc_folder.$dir_sep.'DA_FILES'.$dir_sep.$rowtmpbridge['Tmp_Folder'];
									//$filepath = "P:\\\\ATTACHMENT\\DA\\DA_TEMP\\".$rowtmpbridge['Tmp_Folder'];
								}
								recurse_copy($srcpath, $filepath);
								//$sqlinslandatt="insert into dbo.Trx_Land_Attach values('PRB','".$rowtmpbridge['Tmp_Folder']."','".$rowtmpbridge['DP_Group_Code']."','";// without '$userEC','$userPC','$userCC','$userCC_Class'
								$sqlinslandatt="insert into dbo.Trx_Land_Attach values('PRB','".$rowtmpbridge['Tmp_Folder']."','$userEC','$userPC','$userCC','$userCC_Class','".$rowtmpbridge['DP_Group_Code']."','";
								$sqlinslandatt.=$rowtmpbridge['DP_Detail_Code']."',".$seq.",'".$colname."',1,'".$ndcgrp."','-','";
								//$sqlinslandatt.=$filepath."','".$ndcgrp."','".$fileext."',";
								$sqlinslandatt.=$filepath."','".$filename."','".$fileext."',";
								$sqlinslandatt.="'A','$user',GETDATE(),'$user',GETDATE());";
								//file_put_contents("uploads/sqllandattach.txt", $sqlinslandatt."\n", FILE_APPEND | LOCK_EX);
								//runSQL_srv_amecs($sqlinslandatt);
								try{
									runSQL_srv_amecs($sqlinslandatt);
									//$statement = $conn_sql_amecs_trans->prepare($sqlinslandatt);
									//$statement->execute();
								}
								catch(Exception $e) {
									//$log.='Error : '.$e->getMessage().'<br>';
									//$log.='Kesalahan data header tanah di ID : '.$idfolder.'<br>';
									//array_push($skippedfolder,$idfolder);
								}					
							}
							else{
								//$log.=$sqlinstmpdetail.'<br>';
							}				
							$i++;
							//$log.=$sqlcheckdetail."<br>";
							//$log.=$sqlinstmpdetail."<br>";
						}
					}
					else{
						$errordef[$rowtmpheader['Tmp_Folder']]['errordup']="Data ".$rowtmpheader['Tmp_Folder']." is already exist";
						array_push($skippedfolder,$rowtmpheader['Tmp_Folder']);
					}
				}				
			}
			else{
				//$conn_sql_amecs_trans->rollBack();
				//dbclose_sql_amecs_trans();
				$arr_content['percent'] = 100;
				$arr_content['message'] = "Processing Data Permit... done with error";
				//file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));
				file_put_contents("uploads/" . $prfile . ".txt", json_encode($arr_content));
				/* foreach(array_keys($arrfolder) as $idfolder){
					//$dirp = "uploads/".$idfolder."/";
					//$dirp = "P:\\\\".$idfolder."/";
					//$dirp = "P:\\\\ATTACHMENT\\DA\\DA_TEMP\\".$idfolder."\\";
					if($dir_sep=="/"){
						$dirp = $doc_folder.$dir_sep.'DA_TEMP'.$dir_sep.$idfolder.$dir_sep;						
					}
					else{
						$dir_sep = "\\";
						$dirp = $doc_folder.$dir_sep.'DA_TEMP'.$dir_sep.$idfolder.$dir_sep;
					}
					if(is_dir($dirp)){
						closedir(opendir($dirp));
						rrmdir($dirp);
					}
				} */
			}
			//cleaning temp upload
			foreach(array_keys($arrfolder) as $idfolder){
				if($idfolder<>""){
					$sqldelbridge="delete from dbo.Template_Upload_Detail_Bridge where Doc_Type='PRB' and Tmp_File_Name='$xlsfile' and Tmp_Folder='$idfolder'";
					$sqldeldetail="delete from dbo.Template_Upload_Detail where Doc_Type='PRB' and Tmp_Folder='$idfolder'";
					$sqldelheader="delete from dbo.Template_Upload_Header where Doc_Type='PRB' and Tmp_File_Name='$xlsfile' and Tmp_Folder='$idfolder'";
//					runSQL_srv_amecs($sqldelbridge);
//					runSQL_srv_amecs($sqldeldetail);
//					runSQL_srv_amecs($sqldelheader);
					if($dir_sep=="/"){
						$dirp = $doc_folder.$dir_sep.'DA_TEMP'.$dir_sep.$idfolder.$dir_sep;						
					}
					else{
						$dir_sep = "\\";
						$dirp = $doc_folder.$dir_sep.'DA_TEMP'.$dir_sep.$idfolder.$dir_sep;
					}
					if(is_dir($dirp)){
						closedir(opendir($dirp));
						rrmdir($dirp);
					}
				}
			}
			
			
			/* if(($errordate<1)&&($errornum<1)&&($errortext<1)&&($errorfile<1)&&($errorPT<1)&&($errorPC<1)&&($errorprovince<1)&&($errorcitykab<1)&&($errorkecamatan<1)&&($errorkelurahan<1)&&($errordate<1)&&($errornum<1)&&($errortext<1)&&($errorfile<1)&&($errorDPDetail<1)&&($errorDPColumn<1)){
				$conn_sql_amecs_trans->commit();
				dbclose_sql_amecs_trans();
				$arr_content['percent'] = 100;
				$arr_content['message'] = "Processing Data Permit... done";
				file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));
			}
			else{
				$conn_sql_amecs_trans->rollBack();
				dbclose_sql_amecs_trans();
				$arr_content['percent'] = 100;
				$arr_content['message'] = "Processing Data Permit... done with error";
				file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));
				foreach(array_keys($arrfolder) as $idfolder){
					//$dirp = "uploads/".$idfolder."/";
					$dirp = "P:\\\\".$idfolder."/";
					closedir(opendir($dirp));
					rrmdir($dirp);
				}
			} */
			$numrows=count($arrfolder);
			//INSERT INTO dbo.Template_Log_Status values ('PRB', 'test.xlsx', 'Summary', 1, 'DOC', '2024-11-21 13:30:19.000', 5, 0, 'C', 'A', 'username', '2024-11-21 13:30:52.000', 'username', '2024-11-21 13:30:55.000');
			$sqcntfile="select count(*) as jumlog from dbo.Template_Log_Status where Doc_Type='PRB' and Tmp_File_Name='".$_POST['filename']."'";
			$rescntfile=runSQL_srv_amecs($sqcntfile);
			$rowcntfile=$rescntfile->fetch( PDO::FETCH_ASSOC );
			$fileseqn=$rowcntfile['jumlog']+1;
			if($numerror>0){
				$stupl='F';
			}
			else{
				$stupl='C';
			}
			$sqllogst="INSERT INTO dbo.Template_Log_Status values ('PRB', '".$_POST['filename']."', 'Summary', $fileseqn, 'DOC', GETDATE(), $numrows, $numerror, '$stupl', 'A', '$user', GETDATE(), '$user', GETDATE())";
			runSQL_srv_amecs($sqllogst);
			
			foreach(array_keys($arrfolder) as $idfolder){
				foreach(array_keys($errordef[$idfolder]) as $errornya){
					if((strpos($errornya, 'error')!== false)&&($errordef[$idfolder][$errornya]>0)){
						$varcell=str_replace('error', 'cellnum', $errornya);
						$cellnum=$errordef[$idfolder][$varcell];
						$rownum=filter_var($cellnum, FILTER_SANITIZE_NUMBER_INT);
						$errordesc=$msg[$errornya];
						$doctype=$errordef[$idfolder]['doctype'];
						//$log.='Error : '.$errornya.', Sheet Data Tanah, cell : '.$errordef[$idfolder][$varcell].'<br>';
						//$log.='Error : '.$errornya.'<br>';
						//('TNH', 'test.xlsx', 1, 'Data Tanah', 3, 'C29', '2025-02-28 17:51:06', 'T.ID01.00001', 'DOC', 'DKM', '001', 'errordesc', 'H', 'A', 'system', '2025-02-28 17:51:36', 'system', '2025-02-28 17:51:39')
						$sqllogerr="INSERT INTO dbo.Template_Log_Error values ('PRB', '".$_POST['filename']."', $fileseqn, 'Summary','".$rownum."','".$cellnum."', GETDATE(), '".$idfolder."', 'DOC', 'PRB','".$doctype."', '".$errordesc."', 'H', 'A', '$user', GETDATE(), '$user', GETDATE())";
						runSQL_srv_amecs($sqllogerr);
						//file_put_contents("uploads/" . session_id() . ".txt", $sqllogerr."\n");
					}
				}
			}
			
			//$numrows=count($arrfolder);
			$log.='File yang diproses  : '.$_POST['filename'].'<br>';
			$log.='Tanggal diproses  : '.date('d-M-Y H:i').'<br>';
			$log.='Total Folder : '.$numrows.'<br>';
			$proc = count($arrfolder) - count($skippedfolder);
			$cntskip=count($skippedfolder);
			//$log.='Jumlah Folder yang diproses : '.$proc.'<br>';
			//$log.='Jumlah Folder yang diskip : '.$cntskip.'<br><br>';
			foreach(array_keys($arrfolder) as $idfolder){
				if((is_array($arrfolder[$idfolder]))&&(!in_array($idfolder, $skippedfolder, true))){
					/* $log.='ID Folder : '.$idfolder.'<br>';
					$log.='Total File : '.$arrfolder[$idfolder]['numfile'].'<br>';
					$log.='Downloaded File : '.$arrfolder[$idfolder]['success'].'<br>';
					$log.='Failed Download : '.$arrfolder[$idfolder]['failed'].'<br><br>'; */
					//$log.='Error Log : <br>'.$arrfolder[$idfolder]['logcelltype'].'<br><br>';
					//$log.='Error Log : <br>';
					foreach(array_keys($arrfolder[$idfolder]) as $idgroup){
						if(is_array($arrfolder[$idfolder][$idgroup])){
							foreach(array_keys($arrfolder[$idfolder][$idgroup]) as $idtype){
								//$log.= 'Data error : '.$idgroup.'-'.$idtype.'<br>';
								//$log.=$arrfolder[$idfolder][$idgroup][$idtype]['logcelldesc'];
							}
							//$log.='<br>';
						}
					}
					//$log.='<br>';
				}
			}
			/* if($cntskip>0){
				$log.='Folder yang bermasalah : <br>';
				foreach(array_keys($arrfolder) as $idfolder){
					if(in_array($idfolder, $skippedfolder, true)){						
						$log.='ID Folder : '.$idfolder.'<br>';
						foreach(array_keys($errordef[$idfolder]) as $errornya){
							if($errordef[$idfolder][$errornya]>0){
								$log.='Error : '.$errornya.'<br>';
							}
							if((strpos($errornya, 'error')!== false)&&($errordef[$idfolder][$errornya]>0)){
								$varcell=str_replace('error', 'cellnum', $errornya);
								//$log.='Error : '.$errornya.', cell : '.$errordef[$idfolder][$varcell].'<br>';
								$log.=$msg[$errornya].', cell : '.$errordef[$idfolder][$varcell].'<br>';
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
				}
			} */
			/* $sqllogerr="select a.*,b.* from Template_Log_Status a, Template_Log_Error b ";
			$sqllogerr.="where a.Doc_Type=b.Doc_Type and a.Tmp_File_Name=b.Tmp_File_Name ";
			$sqllogerr.="and a.File_Seqn=b.File_Seqn and a.Tmp_Sheet_Name=b.Sheet_Name and a.Tmp_File_Name='".$_POST['filename']."'";
			$sqllogerr.="and a.File_Seqn=$fileseqn and a.File_Seqn=(select max(File_Seqn) from Template_Log_Status where Tmp_File_Name='".$_POST['filename']."') ";
			$sqllogerr.="order by Folder_No,Sheet_Name,Cell_Name,Row_Number";
			$reslogerr=runSQL_srv_amecs($sqllogerr);
			while($rowlogerr=$reslogerr->fetch( PDO::FETCH_ASSOC )){
				$log.='Sheet : '.$rowlogerr['Sheet_Name'].', ID Folder : '.$rowlogerr['Folder_No'].', '.$rowlogerr['Error_Desc'].', cell : '.$rowlogerr['Cell_Name'].'<br>';
			} */
			
		}
		else{
			$arr_content['percent'] = 100;
			$arr_content['message'] = "Error, file yang diupload bukan template Data Permit<br>";
			//file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));
			file_put_contents("uploads/" . $prfile . ".txt", json_encode($arr_content));
		}
		$reader->close();
		//debug_to_console($colref);
		echo $log;
	}
	if(isset($_POST['action'])){
		$path = "uploads/".$_POST['filedelete'];
//		unlink($path);
		echo "deleted";
	}
?>