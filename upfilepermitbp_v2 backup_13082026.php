<?php require_once __DIR__ . '/env.php';
require 'vendor/autoload.php';

use Box\Spout\Reader\Common\Creator\ReaderEntityFactory;
use Office365\Runtime\Auth\UserCredentials;
use Office365\SharePoint\ClientContext;
use Office365\SharePoint\File;
use Office365\SharePoint\Folder;

include "assets/func.php";
global $conn_sql_amecs_trans;
if(session_id() == "") session_start();

$user = $_SESSION['userid'];
$userCC = $_SESSION["usercc"];
//$userCC = "ID01001550";
//echo$userCC;die;
$userCC_Class = 1;
$userPC = substr($userCC, 0, 7);
//$userPC = "-";
$userEC = substr($userCC, 0, 4);
// Credentials and paths
$doc_folder="P:/ATTACHMENT/PERMIT";
$doc_folderx="\\\\INT-APPS\\ATTACHMENT\\PERMIT";

$user = env('SHARE_USER');
$pass = env('SHARE_PASS');
$networkShare = "\\\\int-nas01\\Document Archive";
$mapCmd = 'net use Z: "' . $networkShare . '" /user:' . $user . ' "' . $pass . '"';
exec($mapCmd, $mapOutput, $mapResult);
// if ($return_var === 0) {
// 	echo "Mapping command succeeded.<br>";
// 	// ...existing code for your file operations...
// 	// Unmap the network drive after operations
// 	$unmapCmd = 'net use ' . $yourDriveLetter . ' /delete /y';
// 	exec($unmapCmd, $unmapOutput, $unmapReturn);
// 	if ($unmapReturn === 0) {
// 		echo "Unmapping succeeded.<br>";
// 	} else {
// 		echo "Unmapping failed with code $unmapReturn.<br>";
// 		echo "Unmap Output:<br>";
// 		echo implode("<br>", $unmapOutput);
// 	}
// } else {
// 	echo "Mapping command failed with code $return_var.<br>";
// 	echo "Output:<br>";
// 	echo implode("<br>", $mapOutput);
// }
$user_cc=$_SESSION['userid'];
//if(is_dir('P:/ATTACHMENT/PERMIT/PERMIT_TEMP')) echo"ada"; else echo"gagal"; die;
//print_r(scandir('P:/ATTACHMENT/DA/DA_TES/'));//die;
//echo"<br/><br/>";
//print_r(scandir('P:/ATTACHMENT/PERMIT/PERMIT_FILES'));die;
//print_r(scandir('P:/ATTACHMENT/PERMIT/PERMIT_TEMP'));die;
//$serverFile = 'https://apps.intiland.com/Star_Dev1/testSHGB.xlsx'; $localFile = 'P:/ATTACHMENT/PERMIT/PERMIT_TEMP/testSHGB.xlsx'; $content = file_get_contents($serverFile); if(file_put_contents($localFile, $content)) echo "File berhasil disimpan di lokal!";else echo "File gagal disimpan di lokal!";die;

	function numToB26($num)
	{
		//$num++; // Uncomment to use "Excel"-mapping, e.g. 1=A instead of 0=A
		$b26 = '';
		do {
			$val = ($num % 26) ?: 26;
			$num = ($num - $val) / 26;
			$b26 = chr($val + 64) . ($b26 ?: '');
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
		$prfile = $_POST['prfile'];
//		$username = env('LEGACY_SP_USER');
//		$password = env('LEGACY_SP_PASS');

		$credentials = new UserCredentials($user, $pass);
		$xlsfile=$_POST['filename'];
		//$path = "uploads/Data Center Migration Template.xlsx";
		$path = "uploads/". $_POST['filename'];
		//$path = "P:\\\\Template\\".$_POST['filename'];
		// open the file
		$reader = ReaderEntityFactory::createXLSXReader();
		$reader->open($path);
		$data = array();
		$arrfolder = array();
		$arr_content = array();
		$colketmaster = array();
		$collinkpath = 0;
		$colorigdoc = 0;
		$arrcompare = array(array());
		$errordef = array();
		$filename = array(array());
		$log = "";
		$logcell = "";
		$llog = "";
		$tmpName = array();

		foreach ($reader->getSheetIterator() as $sheet) {
			//$sheetName[]=$sheet->getName();
			array_push($tmpName, $sheet->getName());
		}
		if (in_array("Summary", $tmpName)){
			$errordate = 0;
			$errornum = 0;
			$errortext = 0;
			$errorfile = 0;
			$errorsli = 0;
			$errorPT = 0;
			$errorPC = 0;
			$errorprovince = 0;
			$errorcitykab = 0;
			$errorkecamatan = 0;
			$errorkelurahan = 0;
			$errorDPDetail = 0;
			$errorDPColumn = 0;
			//$errordef = array();
			$numerror = 0;
			//dbconnect_sql_amecs_trans();
			//$conn_sql_amecs_trans->beginTransaction();

			foreach ($reader->getSheetIterator() as $sheet) {
				if($sheet->getName() == "Summary"){
					$i = 0;
					$sheetname = $sheet->getName();
					$rowsi = $sheet->getRowIterator();
					$jm = -1;
					$sqlins = "";				
					$sqlinsdet = "";
					$skippedfolder = array();
					$listfolder = array();				
					$arr_content['percent'] = "0";
					$arr_content['message'] = "Processing...<br>";	
					//file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));
					file_put_contents("uploads/". $prfile .".txt", json_encode($arr_content));
					foreach ($rowsi as $rowx) {
						$jm++;
					}
					foreach ($rowsi as $row) {
						$i++;
						$y = 0;
						if($i == 1){
							$coldescdt=array();
							foreach ($row->getCells() as $cell) {
								$y++;
								$data[$i][$y] = $cell->getValue();
								$coldescdt[$y] = $data[$i][$y];
								if(strstr($data[$i][$y], "Link")){
									$collinkpath = $y;
								}
								else if(strstr($data[$i][$y], "Dokumen")){
									$colorigdoc = $y;
								}
							}
						}else if($i >= 2){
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
							$sql = "INSERT INTO dbo.Template_Upload_Header VALUES ('PRB', ";
							$sqlins .= "INSERT INTO dbo.Template_Upload_Header VALUES ('PRB', ";
							$sqldet = "INSERT INTO dbo.Template_Upload_Detail_Bridge VALUES ('PRB', ";
							$sqlinsdet .= "INSERT INTO dbo.Template_Upload_Detail_Bridge VALUES ('PRB', ";
							foreach ($row->getCells() as $cell) {
								$y++;
								$data[$i][$y] = $cell->getValue();
								if($data[$i][1] <> ''){
									if (!$data[$i][$y] instanceof DateTime){
										$data[$i][$y] = str_replace("'", "", $data[$i][$y]);
									}
									if($y == 1){ //ID Folder - Column A - Cek ID Text
										$arrfolder[$data[$i][$y]] = array();
										$ss = "'". $data[$i][$y] ."', '$userEC', '$userPC', '$userCC', '$userCC_Class', 'DOC', '', '-', ";
										$sdet = "'". $data[$i][$y] ."', 'DOC', 'TDC', ";
										$newDir = $idfolder = $data[$i][$y];
										$errordef[$idfolder] = array();
										array_push($listfolder, $data[$i][$y]);
										$arrfolder[$idfolder]['numfile'] = 0;
										$arrfolder[$idfolder]['success'] = 0;
										$arrfolder[$idfolder]['failed'] = 0;								
									}else if($y == 2){ //Type Dokumen - Column B - Cek Type Dokumen
										$docgroupcode = get_Doc_Group_Code_Permit550($data[$i][$y]);
										if($docgroupcode <> ''){
											$ss = "'". $docgroupcode ."',";
											$docgroupname = $data[$i][$y];
											$newdocgroupname = str_replace("/", "-", $docgroupname);
											$sdet = "'" . $docgroupcode ."', '$userEC', '$userPC', '$userCC', ";
											$errordef[$idfolder]['errordpdetail'] = 0;
										}else{
											$ss = "'-', ";
											$docgroupname = '-';
											$newdocgroupname = '-';
											$sdet = "'-', '$userEC', '$userPC', '$userCC', ";
											$errordef[$idfolder]['errordpdetail'] = 1;
											$errordef[$idfolder]['cellnumdpdetail'] = numToB26($y).($i);
											$errorDPDetail++;
											$numerror++;
										}
										$fileDir = $newDir ."-". $newdocgroupname;
										$errordef[$idfolder]['doctype'] = $docgroupcode;
									}else if($y == 3){ //Nama Dokumen - Column C - Nama Dokumen
										$ss = "'". $docgroupname ."', ";
										$sdet = "'". $data[$i][$y] ."', ";
									}else if($y == 4){ //No Dokumen - Column D - No Dokumen
										$ss = "'". $data[$i][$y] ."', ";
										$sdet = "'". $data[$i][$y] ."', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ";								
									}else if($y == 5){//SLI - Column E - No. SLI
										$SLI = strtoupper($data[$i][$y]);
										if($SLI <> '-'){
											$floorsli = substr($SLI, 0, 2);
											$cabinetsli = substr($SLI, 2, 3);
											$drawersli = substr($SLI, 5, 1);
											$foldersli = substr($SLI, 6, 3);
											if(checkSLI($floorsli, $cabinetsli, $drawersli, $foldersli)=="OK"){
												$errordef[$idfolder]['errorsli'] = 0;
												$errorsli = 0;
											}else{
												$errordef[$idfolder]['errorsli'] = 1;
												$errordef[$idfolder]['cellnumsli'] = numToB26($y).($i);
												$errorsli = 1;
											}
										}else if($SLI == '-'){
											$floorsli = $SLI;
											$cabinetsli = $SLI;
											$drawersli = $SLI;
											$foldersli = $SLI;
											$errordef[$idfolder]['errorsli'] = 0;
											$errorsli = 0;
										}else{
											$SLI = '-';
											$floorsli = $SLI;
											$cabinetsli = $SLI;
											$drawersli = $SLI;
											$foldersli = $SLI;
											$errordef[$idfolder]['errorsli'] = 0;
											$errorsli = 0;
										}
										$ss = "'". $SLI ."', ";
										$sdet = "";
									}else if($y == 6){//Lokasi Dok - Column F - Lokasi Dokumen
										$ss = "'". $data[$i][$y] ."', ";
										$sdet = "";
									}else if($y == 7){//Remarks - Column G - Remarks
										$remarks = $data[$i][$y];
										$ss = "";
										$sdet = "";
									}else if($y == 8){//ISSUED BY - Column G - Diterbitkan Oleh
										$ss = "";
										$ss8 = "'". $data[$i][$y] ."', ";
										$sdet = "";
									}else if($y == 9){//Issued Date - Column H - Tanggal Terbit
										$errordef[$idfolder]['errordate'] = 0;
										if ($i >= 2 AND $data[$i][$y] instanceof DateTime){
											$ss = "'". $data[$i][$y]->format('Y-m-d H:i:s') ."', ". $ss8;
											$sdet = "'". $data[$i][$y]->format('Y-m-d H:i:s') ."', ";
										}else{
											// INI YG ERROR
											$errordef[$idfolder]['errordate'] = 1;
											$value = $data[$i][$y];
											$value = trim($value);
											$value = preg_replace('/[\x00-\x1F\x7F\xA0]/u', '', $value);
												if($value === '-' OR $value === '' OR $value === ' '){
													// $ss8 = "NULL";
													// echo "kesini -";
													// $xx = $i + 1;
													// $errordef[$idfolder]['cellnumdate'] = numToB26($y).($i);
													// if(isset($arrfolder[$idfolder]['logcell'])){
													// 	// echo "kesini isset";
													// 	$arrfolder[$idfolder]['logcell'] .= 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y) . $xx . ' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
													// }else{
													// 	// echo "kesini else isset";
													// 	$arrfolder[$idfolder]['logcell'] = 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y) . $xx . ' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
													// }
													$ss = "NULL, ". $ss8;
													$sdet = "NULL, ";
													// $errordate++;
													$errordef[$idfolder]['errordate'] = 0;
													// $errordef[$idfolder]['cellnumdate'] = numToB26($y).($i);
													// $numerror++;
												}else{
													if(($value<>'')){
													// echo "kesini <> <br/>";
													$xx = $i + 1;
													$errordef[$idfolder]['cellnumdate'] = numToB26($y).($i);
													if(isset($arrfolder[$idfolder]['logcell'])){
														$arrfolder[$idfolder]['logcell'] .= 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y) . $xx . ' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
													}else{
														$arrfolder[$idfolder]['logcell'] = 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y) . $xx . ' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
													}
													$ss = "NULL, ". $ss8;
													$sdet = "NULL, ";
													$errordate++;
													$errordef[$idfolder]['errordate'] = 1;
													$errordef[$idfolder]['cellnumdate'] = numToB26($y).($i);
													$numerror++;
												}else{
													// echo "kesini else<br/>";
													$ss = "NULL, ". $ss8;
													$sdet = "NULL, ";
													$errordate++;
													$errordef[$idfolder]['errordate'] = 1;
													$errordef[$idfolder]['cellnumdate'] = numToB26($y).($i);
													$numerror++;
												}
											}
											
										}
										// die;
									}else if($y == 10){//Expired Date - Column I - Tanggal Berlaku
										if ($i >= 2 AND $data[$i][$y] instanceof DateTime){
											$ss = "'". $data[$i][$y]->format('Y-m-d H:i:s') ."', ";
											$sdet = "'". $data[$i][$y]->format('Y-m-d H:i:s') ."', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ";
										}else if ($i >= 2){
											$value = $data[$i][$y];
											$value = trim($value);
											$value = preg_replace('/[\x00-\x1F\x7F\xA0]/u', '', $value);
											// echo 'ini value : '.$value;die;
											if($value === '-' OR $value === '' OR $value === ' '){
												// echo "kesini";die;
												// $xx = $i + 1;
												// if(isset($arrfolder[$idfolder]['logcell'])){
												// 	$arrfolder[$idfolder]['logcell'] .= 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y) . $xx .' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
												// }else{
												// 	$arrfolder[$idfolder]['logcell'] = 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y) . $xx .' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
												// }
												$ss = " NULL, ";
												$sdet = "NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ";
												// $errordate++;
												$errordef[$idfolder]['errordate'] = 0;
												// $errordef[$idfolder]['cellnumdate'] = numToB26($y).($i);
												// $numerror++;
											}else{
												if(($data[$i][$y] <> '')){
													$xx = $i + 1;
														if(isset($arrfolder[$idfolder]['logcell'])){
															$arrfolder[$idfolder]['logcell'] .= 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y) . $xx .' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
														}else{
															$arrfolder[$idfolder]['logcell'] = 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y) . $xx .' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
														}
															$ss = "'". $data[$i][$y] ."', ";
															$sdet = "NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ";
															$errordate++;
															$errordef[$idfolder]['errordate'] = 1;
															$errordef[$idfolder]['cellnumdate'] = numToB26($y).($i);
															$numerror++;
												}else{
													$ss = "NULL, ";
													$sdet = "NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ";
													$errordate++;
													$errordef[$idfolder]['errordate'] = 1;
													$errordef[$idfolder]['cellnumdate'] = numToB26($y).($i);
													$numerror++;
												}
											}
												

											

										}
									}else{
										if($data[$i][$y] <> ''){
											$xx = $i + 1;
											if($data[$i][$y] instanceof DateTime){
												if(isset($arrfolder[$idfolder]['logcell'])){
													$arrfolder[$idfolder]['logcell'] .= 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y) . $xx .' adalah datetime, seharusnya format text sesuai ketentuan.<br>';
												}else{
													$arrfolder[$idfolder]['logcell'] = 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y) . $xx .' adalah datetime, seharusnya format text sesuai ketentuan.<br>';
												}
												$ss = "'-', ";
												$errortext++;
												$errordef[$idfolder]['errortext'] = 1;
												$errordef[$idfolder]['cellnumtext'] = numToB26($y) . ($i);
												$numerror++;
											}else{
												$errordef[$idfolder]['errortext'] = 0;
												if($y == 11){ //Nama PT - Column J - PT
													if(get_EC(trim($data[$i][$y])) == ''){
														$errorPT++;
														$numerror++;
														$errordef[$idfolder]['errorPT'] = 1;
														$errordef[$idfolder]['cellnumPT'] = numToB26($y).($i);
														$kodePT = '-';
														$ss = "'-', ";
													}else{
														$kodePT = get_EC(trim($data[$i][$y]));
														$ss = "'". $kodePT ."',";
														$errordef[$idfolder]['errorPT'] = 0;
													}
													$t1 = "'". $kodePT ."',";
													$sdet = "";
												}else if($y == 12){ //Nama Proyek - Column K - Proyek
													if((trim($data[$i][$y]) == '') || (trim($data[$i][$y]) == '-')){
														$kodePC = '-';
														$errordef[$idfolder]['errorPC'] = 0;
													}else{
														if(get_PC(trim($data[$i][$y])) == ''){
															$errorPC++;
															$numerror++;
															$errordef[$idfolder]['errorPC'] = 1;
															$errordef[$idfolder]['cellnumPC'] = numToB26($y).($i);
															$kodePC = '-';
															$ss = "'-', ";
														}else{
															$kodePC = get_PC(trim($data[$i][$y]));
															$ss = "'". $kodePC ."', ";
															$errordef[$idfolder]['errorPC'] = 0;
														}
													}
													$t2 = "'". $kodePC ."', ";
													$sdet = "";
												}else if($y == 13){//Nama Provinsi - Column L -  Provinsi
													$ss = "'". $data[$i][$y] ."',"; //new kolom EC_Owner,PC_Owner geser depan
													$sdet = "";
													$province = $data[$i][$y];
													if(checkProvince($province) == 0){
														$errorprovince++;
														$numerror++;
														$errordef[$idfolder]['errorprovince'] = 1;
														$errordef[$idfolder]['cellnumprovince'] = numToB26($y).($i);
														if(isset($arrfolder[$idfolder]['logcell'])){
															$arrfolder[$idfolder]['logcell'] .= 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y).$xx .' : Data Provinsi tidak ditemukan<br>';
														}else{
															$arrfolder[$idfolder]['logcell'] = 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y).$xx .' : Data Provinsi tidak ditemukan<br>';
														}
													}else{
														$errordef[$idfolder]['errorprovince'] = 0;
													}
												}else if($y == 14){//Jenis Kota/Kabupaten - Column M - Kota/Kabupaten
													$ss = "'". $data[$i][$y] ."', ";
													$sdet = "";
												}else if($y == 15){//Nama Kota/Kabupaten - Column N - Nama Kota/Kabupaten
													$ss = "'". $data[$i][$y] ."', '-', '-', '-', '-', '-', '-', 0, '$remarks', 'JKT01', '". $floorsli ."', '". $cabinetsli ."', '". $drawersli ."', '". $foldersli ."', '-', 'PB', '-', '-', '-', '-', '-', '-', '-', '-', '$xlsfile', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE()";
													$sdet = "";
													$citykab = $data[$i][14];
													$citykabname = $data[$i][$y];
													if(checkCityKab($province, $citykab, $citykabname) == 0){
														$errorcitykab++;
														$numerror++;
														$errordef[$idfolder]['errorcitykab'] = 1;
														$errordef[$idfolder]['cellnumcitykab'] = numToB26($y).($i);
														if(isset($arrfolder[$idfolder]['logcell'])){
															$arrfolder[$idfolder]['logcell'] .= 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y).$xx .' : Data Kota/Kabupaten tidak ditemukan<br>';
														}else{
															$arrfolder[$idfolder]['logcell'] = 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y).$xx .' : Data Kota/Kabupaten tidak ditemukan<br>';
														}
													}else{
														$errordef[$idfolder]['errorcitykab'] = 0;
													}
												}else if($y == 16){ //Dokumen Original - Column O => $y == 15 - Dokumen Original
													$ss = "";
													if($data[$i][$y] == 'Y'){
														$origdoc = 'OR';
													}else{
														$origdoc = 'CP';
													}
													$origdoc = "'". $origdoc ."', ";
												}else if($y == 17){ //Link Address - Column P => $y == 16 - Link Address
													$ss = "";
													$src_path = $data[$i][$y];
													if(!file_exists($src_path) OR strpos(strtolower($src_path), "pdf") == false){
														$arrfolder[$idfolder]['failed']++;
														$errorfile++;
														$errordef[$idfolder]['errorfile'] = 1;
														$errordef[$idfolder]['cellnumfile'] = numToB26($y).($i);
														$numerror++;
													}else{
														$errordef[$idfolder]['errorfile'] = 0;
														$targetDir1 = $doc_folder;
														if(!is_dir($targetDir1)) @mkdir($targetDir1, 0755, true);
														$targetDir2 = $doc_folder .'/PERMIT_TEMP';
														if(!is_dir($targetDir2)) @mkdir($targetDir2, 0755, true);
														$fileContent = $targetDir = $doc_folder .'/PERMIT_TEMP/'. $newDir .'/';
														if(!is_dir($targetDir)) @mkdir($targetDir, 0755, true);
														$targetFilePath = $targetDir . $fileDir . ".pdf";
														// Membaca isi file sumber
														$fileContent = file_get_contents($src_path);
														if ($fileContent === false) {
															$arrfolder[$idfolder]['failed']++;
															$errorfile++;
															$errordef[$idfolder]['errorfile'] = 1;
															$errordef[$idfolder]['cellnumfile'] = numToB26($y).($i);
															$numerror++;
														    //echo "Gagal membaca file di: " . $src_path;
														} else {
														    // Menulis konten yang dibaca ke file target
														    if (file_put_contents($targetFilePath, $fileContent)) {
														        //echo "File berhasil disalin.";
														    } else {
																$arrfolder[$idfolder]['failed']++;
																$errorfile++;
																$errordef[$idfolder]['errorfile'] = 1;
																$errordef[$idfolder]['cellnumfile'] = numToB26($y).($i);
																$numerror++;
														        //echo "Gagal menulis konten ke: " . $targetFilePath;
														    }
														}
													}
													$sdet = "'". $src_path ."',". $origdoc ."'N', '$xlsfile', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE()";
												}else{
													$ss="";
												}
											}
										}else{
											if($y == 11){ //Nama PT - Column J
												$errorPT++;
												$numerror++;
												$errordef[$idfolder]['errorPT'] = 1;
												$errordef[$idfolder]['cellnumPT'] = numToB26($y).($i);													
												$kodePT = '-';
												$ss = "'-', ";
												$sdet = "";
											}else if($y == 12){ //Nama Proyek - Column K
												$ss = "'-', ";
												$errordef[$idfolder]['errorPC'] = 0;
												$t2 = "'-', ";
												$sdet = "";
											}else if($y == 13){ //Nama Provinsi - Column L
												$errorprovince++;
												$numerror++;
												$errordef[$idfolder]['errorprovince'] = 1;
												$errordef[$idfolder]['cellnumprovince'] = numToB26($y).($i);
												$ss = "'-', ";
												$sdet = "";
											}else if($y == 14){ //Nama Kota/Kabupaten - Column N
												$errorcitykab++;
												$numerror++;
												$errordef[$idfolder]['errorcitykab'] = 1;
												$errordef[$idfolder]['cellnumcitykab'] = numToB26($y).($i);
												$ss = "'-', ";
												$sdet = "";
											}
										}
									}
									$sql .= $ss;
									$sqlins .= $ss;
									$sqldet .= $sdet;
									$sqlinsdet .= $sdet;
									// echo "INI SQL: ". $sql ."<br/>";
		 							// echo "INI SQL INS: ". $sqlins ."<br/>";
									// echo "INI SQL DET: ". $sqldet ."<br/>";
									// echo "INI SQL INS DET: ". $sqlinsdet ."<br/>";
								}
							}
							$sqlins = rtrim($sqlins, ", ");
							$sql = rtrim($sql, ", ");
							$sqlins .= ");\n";
							$sql .= ");\n";
							$sqlinsdet = rtrim($sqlinsdet, ", ");
							$sqldet = rtrim($sqldet, ", ");
							$sqlinsdet .= ");\n";
							$sqldet .= ");\n";
							// echo "INI SQL: ". $sql ."<br/>";die;
								// echo "kesini <br/>";
								// echo $errordef[$idfolder]['errordate']."<br/>";
								// echo $errordef[$idfolder]['errortext']."<br/>";
								// echo $errordef[$idfolder]['errordpdetail']."<br/>";
								// echo $errordef[$idfolder]['errorfile']."<br/>";
								// echo $errordef[$idfolder]['errorsli']."<br/>";
								// echo $errordef[$idfolder]['errorPT']."<br/>";
								// echo $errordef[$idfolder]['errorPC']."<br/>";
								// echo $errordef[$idfolder]['errorprovince']."<br/>";
								// echo $errordef[$idfolder]['errorcitykab']."<br/>";die;
							if(($errordef[$idfolder]['errordate'] < 1) && ($errordef[$idfolder]['errortext'] < 1) && ($errordef[$idfolder]['errordpdetail'] < 1) && ($errordef[$idfolder]['errorfile'] < 1) && ($errordef[$idfolder]['errorsli'] < 1) && ($errordef[$idfolder]['errorPT'] < 1) && ($errordef[$idfolder]['errorPC'] < 1) && ($errordef[$idfolder]['errorsli'] < 1) && ($errordef[$idfolder]['errorprovince'] < 1) && ($errordef[$idfolder]['errorcitykab'] < 1)){
								// echo "kesini errordef";
								$sqlcheckheader = "SELECT COUNT(*) as jum FROM dbo.Template_Upload_Header WHERE Doc_Type='PRB' AND Tmp_Folder='". $idfolder ."'";
// echo"<br/>". $sqlcheckheader ."<br/>";
								$rescheckheader = runSQL_srv_amecs($sqlcheckheader);
								$rowcheckheader = $rescheckheader->fetch( PDO::FETCH_ASSOC );
								if($rowcheckheader['jum'] == 0){
									try{
										// echo "kesini berhasil";
// echo"<br/>". $sql ."<br/>";
										runSQL_srv_amecs($sql); //INSERT Template_Upload_Header
									}catch(Exception $e) {
										array_push($skippedfolder, $idfolder);
									}
									$sqlcheckdetailbrdg = "SELECT COUNT(*) AS jum FROM dbo.Template_Upload_Detail_Bridge WHERE Doc_Type='PRB' AND Tmp_Folder='". $idfolder ."'";
									$sqlcheckdetailbrdg .= " AND Flow_Type='DOC' AND DP_Group_Code='TDC' AND DP_Detail_Code='". $docgroupcode ."' AND Tmp_Col_Varchar1='". $docgroupname ."'";
									$rescheckdetailbrdg = runSQL_srv_amecs($sqlcheckdetailbrdg);
									$rowcheckdetailbrdg = $rescheckdetailbrdg->fetch( PDO::FETCH_ASSOC );
									if($rowcheckdetailbrdg['jum'] == 0){
										try{
// echo"<br/>". $sqldet ."<br/>";
									runSQL_srv_amecs($sqldet); //INSERT Template_Upload_Detail_Bridge
										}catch(Exception $e) {
											array_push($skippedfolder, $idfolder);
										}
									}
								}else{
									$errordef[$idfolder]['errordup'] = "Data ". $idfolder ." is already exist";
									array_push($skippedfolder, $idfolder);
								}
							}else{
								// echo "kesini <br/>";
								// echo $errordef[$idfolder]['errordate']."<br/>";
								// echo $errordef[$idfolder]['errortext']."<br/>";
								// echo $errordef[$idfolder]['errordpdetail']."<br/>";
								// echo $errordef[$idfolder]['errorfile']."<br/>";
								// echo $errordef[$idfolder]['errorsli']."<br/>";
								// echo $errordef[$idfolder]['errorPT']."<br/>";
								// echo $errordef[$idfolder]['errorPC']."<br/>";
								// echo $errordef[$idfolder]['errorprovince']."<br/>";
								// echo $errordef[$idfolder]['errorcitykab']."<br/>";
								array_push($skippedfolder, $idfolder);
							}
							$itemp = $i - 1;
							$pct = intval(($itemp) / $jm * 100);
							if($pct < 100){
								$arr_content['percent'] = $pct;
								$arr_content['message'] = "Processing Data Permit-BP-1... ". $itemp ." of ". $jm ."(". $pct ."%)";
							}else{
								$arr_content['percent'] = $pct;
								$arr_content['message'] = "Processing Data Permit-BP-2... done";
							}
							file_put_contents("uploads/" . $prfile . ".txt", json_encode($arr_content));
						}
					}
				}
			}
// echo "INI SQL: ". $sqlins ."<br/><br/>";
// echo "<br/><br/>Errordate: ". $errordate .", errornum: ". $errornum .", errortext: ". $errortext .", errorfile: ". $errorfile .", errorsli: ". $errorsli .", errorPT: ". $errorPT .", errorPC: ". $errorPC .", errorprovince: ". $errorprovince .", errorcitykab: ". $errorcitykab 	.", errorkecamatan: ". $errorkecamatan .", errorkelurahan: ". $errorkelurahan .", errordate: ". $errordate . ", errornum: ". $errornum .", errortext: ". $errortext .", errorfile: ". $errorfile .", errorDPDetail: ". $errorDPDetail .", errorDPColumn: ". $errorDPColumn ."<br/><br/>";
			// die;
			if(($errordate < 1) && ($errornum < 1) && ($errortext < 1) && ($errorfile < 1) && ($errorsli < 1) && ($errorPT < 1) && ($errorPC < 1) && ($errorprovince < 1) && ($errorcitykab < 1) && ($errorkecamatan < 1) && ($errorkelurahan < 1) && ($errordate < 1) && ($errornum < 1) && ($errortext < 1) && ($errorfile < 1) && ($errorDPDetail < 1) && ($errorDPColumn < 1)){
				// echo "kesini";
				$arr_content['percent'] = 100;
				$arr_content['message'] = "Processing Data Permit-BP-3... done";
				file_put_contents("uploads/" . $prfile . ".txt", json_encode($arr_content));
				$sqlcntheader = "SELECT COUNT(*) AS jumtmpheader FROM dbo.Template_Upload_Header WHERE Tmp_Folder in( ";
				$sqltmpheaders = "SELECT * FROM dbo.Template_Upload_Header WHERE Tmp_Folder IN ( ";
				foreach ($listfolder as $key=>$item){
					$allfolder[$key] = "'". $item ."'";
				}
				$sqltmpheaders .= implode(",", $allfolder);
				$sqltmpheaders .= ")";
				$sqlcntheader .= implode(",", $allfolder);
				$sqlcntheader .= ")";
				$rescntheader = runSQL_srv_amecs($sqlcntheader);
				$rowcntheader = $rescntheader->fetch( PDO::FETCH_ASSOC );
				$restmpheader = runSQL_srv_amecs($sqltmpheaders);
				$rowcheckheader = $restmpheader->fetch( PDO::FETCH_ASSOC );
				$jm = $rowcntheader['jumtmpheader'];
				$restmpheader = runSQL_srv_amecs($sqltmpheaders);
				$itemp = 0;
				// echo"<br/>". $sqlcntheader ."<br/>";
				// echo"<br/>". $sqltmpheaders ."<br/>";die;
				WHILE($rowtmpheader = $restmpheader->fetch( PDO::FETCH_ASSOC )){
					$i = 1;
					$itemp++;
					$pct = intval(($i) / $jm * 100);
					$sqlchecklandheader = "SELECT COUNT(*) AS jumlandheader FROM dbo.Trx_Land_Header WHERE Doc_Type='PRB' AND Land_Folder='". $rowtmpheader['Tmp_Folder'] ."' AND Land_CC_Owner='". $user_cc ."'";
// echo"<br/>". $sqlchecklandheader ."<br/>";
					$reschecklandheader = runSQL_srv_amecs($sqlchecklandheader);
					$rowchecklandheader = $reschecklandheader->fetch( PDO::FETCH_ASSOC );
					$sqlinslandheader = "INSERT INTO dbo.Trx_Land_Header VALUES ";
					$sqlinslandheader .= "('PRB', '". $rowtmpheader['Tmp_Folder'] ."', '$userEC', '$userPC', '$userCC', '$userCC_Class', '". $rowtmpheader['Flow_Type'] ."', 'JKT01', '". $rowtmpheader['Tmp_Doc_Group'] ."', '". $rowtmpheader['Tmp_Doc_Group_Name'] ."', ";
					$sqlinslandheader .= "'". $rowtmpheader['Tmp_DIN'] ."', '". $rowtmpheader['Tmp_EC_Loc'] ."', '". $rowtmpheader['Tmp_PC_Loc'] ."', ";
					$sqlinslandheader .= "'". $rowtmpheader['Tmp_Desc'] ."', '". $rowtmpheader['Tmp_Loc_File'] ."', '". $rowtmpheader['Tmp_Floor_File'] ."', '". $rowtmpheader['Tmp_Cabinet_File'] ."', '". $rowtmpheader['Tmp_Drawer_File'] ."', ";
					$sqlinslandheader .= "'". $rowtmpheader['Tmp_Folder_No_File'] ."', '". $rowtmpheader['Tmp_SLI'] ."', '". $rowtmpheader['DTE'] ."', '". $rowtmpheader['Tmp_Street'] ."', '-', '". $rowtmpheader['Tmp_Desa'] ."', ";
					$sqlinslandheader .= "'". $rowtmpheader['Tmp_Kec'] ."', '". $rowtmpheader['Tmp_Kel'] ."', '". $rowtmpheader['Tmp_City_Kab'] ."', '".$rowtmpheader['Tmp_City_Kab_Name'] ."', '". $rowtmpheader['Tmp_RT'] ."', ";
					$sqlinslandheader .= "'". $rowtmpheader['Tmp_RW'] ."', '". $rowtmpheader['Tmp_Province'] ."', '". $rowtmpheader['Tmp_Blok'] ."', '". $rowtmpheader['Tmp_Area'] ."', '". $rowtmpheader['Tmp_Field_Map_No'] ."', '". $rowtmpheader['Tmp_PIC_Owner'] ."', ";
					$sqlinslandheader .= "'". $rowtmpheader['Tmp_Issued_By'] ."', '". $rowtmpheader['Tmp_Issued_Date'] ."', '". $rowtmpheader['Tmp_Expired_Date'] ."', '-', '-', '-', '". $rowtmpheader['Tmp_Level'] ."', '-', '". $rowtmpheader['Tmp_Folder_Ref'] ."', ";
					$sqlinslandheader .= "'". $rowtmpheader['Tmp_Class'] ."', '". $rowtmpheader['Tmp_Group'] ."', '". $rowtmpheader['Tmp_Model'] ."', '". $rowtmpheader['Tmp_Loc_Doc'] ."', ";
					$sqlinslandheader .= "'', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE());";
// echo"<br/>". $sqlinslandheader ."<br/>";
// echo '<pre>' . htmlspecialchars($sqlinslandheader) . '</pre>';
					$sqlinsdacoll = "INSERT INTO dbo.Trx_DA_Collection_Doc VALUES ('PRB', '". $rowtmpheader['Tmp_Folder'] ."', '$userEC', '$userPC', '$userCC', '$userCC_Class', 'DOC', 'JKT01', '". $rowtmpheader['DTE'] ."', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE());";
					if($rowchecklandheader['jumlandheader'] == 0){
						try{
// echo"<br/>". $sqlinsdacoll ."<br/>";
// echo '<pre>' . htmlspecialchars($sqlinsdacoll) . '</pre>';
							runSQL_srv_amecs($sqlinsdacoll); //INSERT Trx_DA_Collection_Doc
							runSQL_srv_amecs($sqlinslandheader); //INSERT Trx_Land_Header
						}catch(Exception $e) {
							array_push($skippedfolder, $idfolder);
							$errordef[$idfolder]['errorheader'] = 'Error : '. $e->getMessage() ." -- QRY = ". $sqlinslandheader;
						}
						$sqltmpbridge = "SELECT * FROM dbo.Template_Upload_Detail_Bridge WHERE Doc_Type='PRB' AND Tmp_Folder='". $rowtmpheader['Tmp_Folder'] ."' AND Tmp_Upload_Flag='N'";
						$restmpbridge = runSQL_srv_amecs($sqltmpbridge);
						WHILE($rowtmpbridge = $restmpbridge->fetch( PDO::FETCH_ASSOC )){
							$sqlupddetailbridge = "UPDATE dbo.Template_Upload_Detail_Bridge SET Tmp_Upload_Flag='Y' WHERE Tmp_Folder='". $rowtmpbridge['Tmp_Folder'] ."' and Tmp_Upload_Flag='N'";
//echo"<br/>". $sqlupddetailbridge ."<br/>";
							runSQL_srv_amecs($sqlupddetailbridge); //UPDATE Template_Upload_Detail_Bridge
							$sqlinstmpdetail = "INSERT INTO dbo.Template_Upload_Detail VALUES ";
							$sqlinstmpdetail .= "('PRB', '". $rowtmpbridge['Tmp_Folder'] ."', '$userEC', '$userPC', '$userCC', '$userCC_Class', '". $rowtmpbridge['DP_Group_Code'] ."', '". $rowtmpbridge['DP_Detail_Code'] ."', ";
							$sqlinstmpdetail .= $i .", '". $rowtmpbridge['Flow_Type'] ."', '". $rowtmpbridge['Tmp_Col_Varchar1'] ."', '". $rowtmpbridge['Tmp_Col_Varchar2'] ."', ";
							$sqlinstmpdetail .= "'". $rowtmpbridge['Tmp_Col_Varchar3'] ."', '". $rowtmpbridge['Tmp_Col_Varchar4'] ."', '". $rowtmpbridge['Tmp_Col_Varchar5'] ."', ";
							$sqlinstmpdetail .= "'". $rowtmpbridge['Tmp_Col_Varchar6'] ."', '". $rowtmpbridge['Tmp_Col_Varchar7'] ."', '". $rowtmpbridge['Tmp_Col_Varchar8'] ."', ";
							$sqlinstmpdetail .= "'". $rowtmpbridge['Tmp_Col_Varchar9'] ."', '". $rowtmpbridge['Tmp_Col_Varchar10'] ."', '". $rowtmpbridge['Tmp_Col_Varchar11'] ."', ";
							$sqlinstmpdetail.="'".$rowtmpbridge['Tmp_Col_Varchar12']."','".$rowtmpbridge['Tmp_Col_Varchar13']."','".$rowtmpbridge['Tmp_Col_Varchar14']."',";
							$sqlinstmpdetail.="'".$rowtmpbridge['Tmp_Col_Varchar15']."','".$rowtmpbridge['Tmp_Col_Varchar16']."','".$rowtmpbridge['Tmp_Col_Varchar17']."',";
							$sqlinstmpdetail.="'".$rowtmpbridge['Tmp_Col_Varchar18']."','".$rowtmpbridge['Tmp_Col_Varchar19']."','".$rowtmpbridge['Tmp_Col_Varchar20']."',";
							$sqlinstmpdetail .= ($rowtmpbridge['Tmp_Col_Integer1'] ? $rowtmpbridge['Tmp_Col_Integer1']:'NULL') .", ". ($rowtmpbridge['Tmp_Col_Integer2'] ? $rowtmpbridge['Tmp_Col_Integer2']:'NULL') .", ". ($rowtmpbridge['Tmp_Col_Integer3'] ? $rowtmpbridge['Tmp_Col_Integer3']:'NULL') .", ";
							$sqlinstmpdetail .= ($rowtmpbridge['Tmp_Col_Integer4'] ? $rowtmpbridge['Tmp_Col_Integer4']:'NULL') .", ". ($rowtmpbridge['Tmp_Col_Integer5'] ? $rowtmpbridge['Tmp_Col_Integer5']:'NULL') .", ". ($rowtmpbridge['Tmp_Col_Integer6'] ? $rowtmpbridge['Tmp_Col_Integer6']:'NULL') .", ";
							$sqlinstmpdetail .= ($rowtmpbridge['Tmp_Col_Integer7'] ? $rowtmpbridge['Tmp_Col_Integer7']:'NULL') .", ". ($rowtmpbridge['Tmp_Col_Integer8'] ? $rowtmpbridge['Tmp_Col_Integer8']:'NULL') .", ". ($rowtmpbridge['Tmp_Col_Integer9'] ? $rowtmpbridge['Tmp_Col_Integer9']:'NULL') .", ". ($rowtmpbridge['Tmp_Col_Integer10'] ? $rowtmpbridge['Tmp_Col_Integer10']:'NULL') .", ";
							$sqlinstmpdetail .= ($rowtmpbridge['Tmp_Col_Numeric1'] ? $rowtmpbridge['Tmp_Col_Numeric1']:'NULL') .", ". ($rowtmpbridge['Tmp_Col_Numeric2'] ? $rowtmpbridge['Tmp_Col_Numeric2']:'NULL') .", ". ($rowtmpbridge['Tmp_Col_Numeric3'] ? $rowtmpbridge['Tmp_Col_Numeric3']:'NULL') .", ";
							$sqlinstmpdetail .= ($rowtmpbridge['Tmp_Col_Numeric4'] ? $rowtmpbridge['Tmp_Col_Numeric4']:'NULL') .", ". ($rowtmpbridge['Tmp_Col_Numeric5'] ? $rowtmpbridge['Tmp_Col_Numeric5']:'NULL') .", ". ($rowtmpbridge['Tmp_Col_Numeric6'] ? $rowtmpbridge['Tmp_Col_Numeric6']:'NULL') .", ";
							$sqlinstmpdetail .= ($rowtmpbridge['Tmp_Col_Numeric7'] ? $rowtmpbridge['Tmp_Col_Numeric7']:'NULL') .", ". ($rowtmpbridge['Tmp_Col_Numeric8'] ? $rowtmpbridge['Tmp_Col_Numeric8']:'NULL') .", ". ($rowtmpbridge['Tmp_Col_Numeric9'] ? $rowtmpbridge['Tmp_Col_Numeric9']:'NULL') .", ". ($rowtmpbridge['Tmp_Col_Numeric10'] ? $rowtmpbridge['Tmp_Col_Numeric10']:'NULL') . ", ";
							$sqlinstmpdetail .= "' ". $rowtmpbridge['Tmp_Col_Datetime1'] ."', '". $rowtmpbridge['Tmp_Col_Datetime2'] ."', '". $rowtmpbridge['Tmp_Col_Datetime3'] ."', '". $rowtmpbridge['Tmp_Col_Datetime4'] ."', ";
							$sqlinstmpdetail .= "'". $rowtmpbridge['Tmp_Col_Datetime5'] ."', '". $rowtmpbridge['Tmp_Col_Datetime6'] ."', '". $rowtmpbridge['Tmp_Col_Datetime7'] ."', ";
							$sqlinstmpdetail .= "'". $rowtmpbridge['Tmp_Col_Datetime8'] ."', '". $rowtmpbridge['Tmp_Col_Datetime9'] ."', '". $rowtmpbridge['Tmp_Col_Datetime10'] ."', ";
							$sqlinstmpdetail .= "'". $rowtmpbridge['Tmp_Link_Path'] ."', '". $rowtmpbridge['Tmp_Doc_Auth'] ."', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE());";
							$sqlcheckdetail = "SELECT COUNT(*) AS jum FROM dbo.Template_Upload_Detail WHERE Doc_Type='PRB' AND Tmp_Folder='". $rowtmpbridge['Tmp_Folder'] ."'";
							$sqlcheckdetail .= " AND Flow_Type='DOC' AND DP_Group_Code='". $rowtmpbridge['DP_Group_Code'] ."' AND DP_Detail_Code='". $rowtmpbridge['DP_Detail_Code'] ."'";
							$rescheckdetail = runSQL_srv_amecs($sqlcheckdetail);
							$rowcheckdetail = $rescheckdetail->fetch( PDO::FETCH_ASSOC );
							$sqldpcol = "SELECT * FROM ST_DP_Column WHERE Doc_Type='PRB' AND DP_Group_Code='". $rowtmpbridge['DP_Group_Code'] ."' AND DP_Detail_Code='". $rowtmpbridge['DP_Detail_Code'] ."'";
//echo"<br/>". $sqldpcol ."<br/>";
							$resdpcol = runSQL_srv_amecs($sqldpcol); //INSERT Template_Upload_Detail
							if($rowcheckdetail['jum'] == 0){
								$seq = 1;
								try{
//echo"<br/>". $sqlinstmpdetail ."<br/>";
									runSQL_srv_amecs($sqlinstmpdetail); //INSERT Template_Upload_Detail
								}catch(Exception $e) {
								}
								$ndcgrp = get_DP_Detail_Name('PRB', $rowtmpbridge['DP_Group_Code'], $rowtmpbridge['DP_Detail_Code']);
								$ndcgrp = str_replace("/", "-", $ndcgrp);
								WHILE($rowdpcol = $resdpcol->fetch( PDO::FETCH_ASSOC )){
									$sqlinslanddet = "INSERT INTO dbo.Trx_Land_Detail VALUES ('PRB', '$userEC', '$userPC', '$userCC', '$userCC_Class', '". $rowtmpbridge['Tmp_Folder'] ."', '". $rowtmpbridge['DP_Group_Code'] ."', '";
									$sqlinslanddet .= $rowtmpbridge['DP_Detail_Code'] ."', '". $rowdpcol['Col_Name1'] ."', ". $seq .", '". $rowdpcol['Col_Setup'] ."', '". $rowdpcol['Col_Desc'] ."', ";
									if(strpos($rowdpcol['Col_Setup'], 'Varchar')){
										$sqlinslanddet .= ($rowtmpbridge[$rowdpcol['Col_Setup']] ? "'". $rowtmpbridge[$rowdpcol['Col_Setup']] . "'":'NULL') .", NULL, NULL, NULL, '-', ". ($rowtmpbridge['Tmp_Doc_Auth'] ? "'". $rowtmpbridge['Tmp_Doc_Auth'] . "'":'NULL') . ", 'I', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE());";
									}else if(strpos($rowdpcol['Col_Setup'], 'Integer')){
										$sqlinslanddet .= "NULL, ". ($rowtmpbridge[$rowdpcol['Col_Setup']] ? $rowtmpbridge[$rowdpcol['Col_Setup']]:'NULL') .", NULL, NULL, '-', ". ($rowtmpbridge['Tmp_Doc_Auth'] ? "'". $rowtmpbridge['Tmp_Doc_Auth'] ."'":'NULL') .", 'I', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE());";
									}else if(strpos($rowdpcol['Col_Setup'], 'Numeric')){
										$sqlinslanddet .= "NULL, NULL, ". ($rowtmpbridge[$rowdpcol['Col_Setup']] ? $rowtmpbridge[$rowdpcol['Col_Setup']]:'NULL') .", NULL, '-', ". ($rowtmpbridge['Tmp_Doc_Auth'] ? "'". $rowtmpbridge['Tmp_Doc_Auth'] ."'":'NULL') .", 'I', 'A', '$user_cc' ,GETDATE(), '$user_cc', GETDATE());";
									}else if(strpos($rowdpcol['Col_Setup'], 'Datetime')){
										$sqlinslanddet .= "NULL, NULL, NULL, ". ($rowtmpbridge[$rowdpcol['Col_Setup']] ? "'". $rowtmpbridge[$rowdpcol['Col_Setup']] ."'":'NULL') .", '-', ". ($rowtmpbridge['Tmp_Doc_Auth'] ? "'".$rowtmpbridge['Tmp_Doc_Auth'] ."'":'NULL') .", 'I', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE());";
									}
									try{
// echo"<br/>". $sqlinslanddet ."<br/>";
										runSQL_srv_amecs($sqlinslanddet); //INSERT Trx_Land_Detail
									}catch(Exception $e) {
									}
								}
								$cols = get_Attach_ColName555('PRB', $rowtmpbridge['DP_Group_Code'], $rowtmpbridge['DP_Detail_Code']);
								$colname = $cols['Col_Name1'];
								$q = explode("?",$rowtmpbridge['Tmp_Link_Path']);
								$filenames = basename($q[0]);
								$filenames=str_replace("%20", " ", $filenames);
								$info = new SplFileInfo($filenames);
								$filenamereal = $info->getBasename('.'. $info->getExtension());
								$filename = $rowtmpbridge['Tmp_Folder'] .'-'. $ndcgrp;
								$fileext = $info->getExtension();
//								if($dir_sep == "/"){
									$dir_sep = "/";
									$srcpath  = $doc_folder . $dir_sep .'PERMIT_TEMP'.  $dir_sep . $rowtmpbridge['Tmp_Folder'];
									$filepath1= $doc_folder;
									$filepath2= $doc_folder . $dir_sep .'DA_FILES';
									$filepath = $doc_folder . $dir_sep .'DA_FILES'. $dir_sep . $rowtmpbridge['Tmp_Folder'];
									$filepathx= $doc_folderx. $dir_sep .'DA_FILES'. $dir_sep . $rowtmpbridge['Tmp_Folder'];
									$file_src = $srcpath . $dir_sep . $filename .".". $fileext;
									$file_des = $filepath . $dir_sep . $filename .".". $fileext;
									if(!is_dir($filepath1)) @mkdir($filepath1, 0755, true);
									if(!is_dir($filepath2)) @mkdir($filepath2, 0755, true);
									if(!is_dir($filepath)) @mkdir($filepath, 0755, true);
//echo"<br/>filepath1: ". $filepath1;
//echo"<br/>filepath2: ". $filepath2;
//echo"<br/>filepath: ". $filepath;
/*
								}else{
									$dir_sep = "\\";
									$srcpath1 = $doc_folder;
									$srcpath2 = $doc_folder . $dir_sep .'PERMIT_TEMP';
									$srcpath  = $doc_folder . $dir_sep .'PERMIT_TEMP'.  $dir_sep . $rowtmpbridge['Tmp_Folder'];
									$filepath = $doc_folder . $dir_sep .'PERMIT_FILES'. $dir_sep . $rowtmpbridge['Tmp_Folder'];
									$file_src = $srcpath . $dir_sep . $filename .".". $fileext;
									$file_des = $filepath . $dir_sep . $filename .".". $fileext;
									if(!is_dir($srcpath1)) @mkdir($srcpath1, 0755, true);
									if(!is_dir($srcpath2)) @mkdir($srcpath2, 0755, true);
									if(!is_dir($srcpath)) @mkdir($srcpath, 0755, true);
								}
*/
//echo"<br/>filepath1: ". $filepath1;
//echo"<br/>filepath2: ". $filepath2;
//echo"<br/>filepath: ". $filepath;
//echo"<br/><br/>";
//echo"<br/>file_src: ". $file_src;
//echo"<br/>file_des: ". $file_des;
//echo"<br/><br/>";
								//recurse_copy($srcpath, $filepath);
//								rename($file_src, $file_des);
								copy($file_src, $file_des);
								$sqlinslandatt = "INSERT INTO dbo.Trx_Land_Attach VALUES ('PRB', '". $rowtmpbridge['Tmp_Folder'] ."', '$userEC', '$userPC', '$userCC', '$userCC_Class', '". $rowtmpbridge['DP_Group_Code'] ."', '";
								$sqlinslandatt .= $rowtmpbridge['DP_Detail_Code'] ."', ". $seq .", '". $colname ."', 1, '". $ndcgrp ."', '-', '";
								$sqlinslandatt .= $filepathx ."', '". $filename ."', '". $fileext ."', ";
								$sqlinslandatt .= "'A', '$user_cc', GETDATE(), '$user_cc', GETDATE());";
								try{
//echo"<br/>". $sqlinslandatt ."<br/>";
									runSQL_srv_amecs($sqlinslandatt); //INSERT Trx_Land_Attach
								}catch(Exception $e) {
								}
							}else{
								//$log.=$sqlinstmpdetail.'<br>';
							}
							$i++;
						}
					}else{
						$errordef[$rowtmpheader['Tmp_Folder']]['errordup'] = "Data ". $rowtmpheader['Tmp_Folder'] ." is already exist";
						array_push($skippedfolder, $rowtmpheader['Tmp_Folder']);
					}
				}
			}else{
				$arr_content['percent'] = 100;
				$arr_content['message'] = "Processing Data Permit-BP-4... done with error";
				file_put_contents("uploads/". $prfile .".txt", json_encode($arr_content));
			}
			//cleaning temp upload
			foreach(array_keys($arrfolder) as $idfolder){
				if($idfolder<>""){
					$sqldelbridge = "DELETE FROM dbo.Template_Upload_Detail_Bridge WHERE Doc_Type='PRB' AND Tmp_File_Name='$xlsfile' AND Tmp_Folder='$idfolder'";
					$sqldeldetail = "DELETE FROM dbo.Template_Upload_Detail WHERE Doc_Type='PRB' AND Tmp_Folder='$idfolder'";
					$sqldelheader = "DELETE FROM dbo.Template_Upload_Header WHERE Doc_Type='PRB' AND Tmp_File_Name='$xlsfile' AND Tmp_Folder='$idfolder'";
					// runSQL_srv_amecs($sqldelbridge); //DELETE
					// runSQL_srv_amecs($sqldeldetail); //DELETE
					// runSQL_srv_amecs($sqldelheader); //DELETE
					if($dir_sep=="/"){
						$dirp = $doc_folder . $dir_sep .'PERMIT_TEMP'. $dir_sep . $idfolder . $dir_sep;						
					}else{
						$dir_sep = "\\";
						$dirp = $doc_folder . $dir_sep .'PERMIT_TEMP'. $dir_sep . $idfolder . $dir_sep;
					}
					if(is_dir($dirp)){
						closedir(opendir($dirp));
						rrmdir($dirp);
					}
				}
			}
			$numrows=count($arrfolder);
			$sqcntfile = "SELECT COUNT(*) AS jumlog FROM dbo.Template_Log_Status WHERE Doc_Type='PRB' AND Tmp_File_Name='". $_POST['filename'] ."'";
			$rescntfile = runSQL_srv_amecs($sqcntfile);
			$rowcntfile = $rescntfile->fetch( PDO::FETCH_ASSOC );
			$fileseqn = $rowcntfile['jumlog'] + 1;
			if($numerror > 0){
				$stupl = 'F';
			}else{
				$stupl = 'C';
			}
			$sqllogst = "INSERT INTO dbo.Template_Log_Status VALUES ('PRB', '". $_POST['filename'] ."', 'Summary', $fileseqn, 'DOC', GETDATE(), $numrows, $numerror, '$stupl', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE())";
			runSQL_srv_amecs($sqllogst);

			foreach(array_keys($arrfolder) as $idfolder){
				foreach(array_keys($errordef[$idfolder]) as $errornya){
					if((strpos($errornya, 'error') !== false)&&($errordef[$idfolder][$errornya] > 0)){
						$varcell = str_replace('error', 'cellnum', $errornya);
						$cellnum = isset($errordef[$idfolder][$varcell]) ? $errordef[$idfolder][$varcell] : '';
						$rownum = filter_var($cellnum, FILTER_SANITIZE_NUMBER_INT);
						$errordesc = $msg[$errornya];
						$doctype = $errordef[$idfolder]['doctype'];
						if(!empty($cellnum) OR $rownum<>0){
						$sqllogerr = "INSERT INTO dbo.Template_Log_Error VALUES ('PRB', '".$_POST['filename']."', $fileseqn, 'Summary','".$rownum."','".$cellnum."', GETDATE(), '".$idfolder."', 'DOC', 'PRB','".$doctype."', '".$errordesc."', 'H', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE())";
						//echo"<br/>". $sqllogerr ."<br/>";
						runSQL_srv_amecs($sqllogerr);
						}
					}
				}
			}
			$log .= 'File yang diproses  : '.$_POST['filename'].'<br>';
			$log .= 'Tanggal diproses  : '.date('d-M-Y H:i').'<br>';
			$log .= 'Total Folder : '.$numrows.'<br>';
			$proc = count($arrfolder) - count($skippedfolder);
			$cntskip = count($skippedfolder);
			foreach(array_keys($arrfolder) as $idfolder){
				if((is_array($arrfolder[$idfolder])) && (!in_array($idfolder, $skippedfolder, true))){
					foreach(array_keys($arrfolder[$idfolder]) as $idgroup){
						if(is_array($arrfolder[$idfolder][$idgroup])){
							foreach(array_keys($arrfolder[$idfolder][$idgroup]) as $idtype){
								//$log.= 'Data error : '.$idgroup.'-'.$idtype.'<br>';
								//$log.=$arrfolder[$idfolder][$idgroup][$idtype]['logcelldesc'];
							}
						}
					}
				}
				$unmapCmd = 'net use X: /delete /y';
    			exec($unmapCmd, $unmapOutput, $unmapReturn);
				$unmapCmd = 'net use Z: /delete /y';
    			exec($unmapCmd, $unmapOutput, $unmapReturn);
			}
		}else{
			$arr_content['percent'] = 100;
			$arr_content['message'] = "Error, file yang diupload bukan template Data Permit-BP-5<br>";
			file_put_contents("uploads/". $prfile .".txt", json_encode($arr_content));
		}
		$reader->close();
		echo $log;
	}
	if(isset($_POST['action'])){
		$path = "uploads/".$_POST['filedelete'];
		unlink($path);
		echo "deleted";
		$unmapCmd = 'net use Z: /delete';
		exec($unmapCmd);
	}
?>