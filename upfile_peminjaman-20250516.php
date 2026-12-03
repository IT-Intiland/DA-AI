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
$doc_folder="P:/ATTACHMENT/PINJAM";
$doc_folderx="\\\\INT-APPS02.INTILAND.COM\\ATTACHMENT\\PINJAM";
$user = env('SP_USER');
$pass = env('SP_PASS');
$user_cc=$_SESSION['userid'];
//if(is_dir('P:/ATTACHMENT/PINJAM/PINJAM_TEMP')) echo"ada"; else echo"gagal"; die;
//print_r(scandir('P:/ATTACHMENT/DA/DA_TES/'));//die;
//echo"<br/><br/>";
//print_r(scandir('P:/ATTACHMENT/PINJAM/PINJAM_FILES'));die;
//print_r(scandir('P:/ATTACHMENT/PINJAM/PINJAM_TEMP'));die;
//$serverFile = 'https://apps.intiland.com/Star_Dev1/testSHGB.xlsx'; $localFile = 'P:/ATTACHMENT/PINJAM/PINJAM_TEMP/testSHGB.xlsx'; $content = file_get_contents($serverFile); if(file_put_contents($localFile, $content)) echo "File berhasil disimpan di lokal!";else echo "File gagal disimpan di lokal!";die;

$sqcntfile = "SELECT COUNT(*) AS jumlog FROM dbo.Template_Log_Status WHERE Doc_Type='PRB' AND Tmp_File_Name='". $_POST['filename'] ."'";
$rescntfile = runSQL_srv_amecs($sqcntfile);
$rowcntfile = $rescntfile->fetch( PDO::FETCH_ASSOC );
$fileseqn = $rowcntfile['jumlog'] + 1;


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
		$username = env('LEGACY_SP_USER');
		$password = env('LEGACY_SP_PASS');

		$credentials = new UserCredentials($username, $password);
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
		if (in_array("Peminjaman", $tmpName)){
			$panjang = 0;
			$errordate = 0;
			$errornum = 0;
			$errortext = 0;
			$errorpanjang = 0;
			$errorsli = 0;
			$errorPT = 0;
			$errorPC = 0;
			$errorprovince = 0;
			$errorcitykab = 0;
			$errorkecamatan = 0;
			$errorkelurahan = 0;
			$errorDPColumn = 0;
			//$errordef = array();
			$numerror = 0;
			//dbconnect_sql_amecs_trans();
			//$conn_sql_amecs_trans->beginTransaction();

			foreach ($reader->getSheetIterator() as $sheet) {
				if($sheet->getName() == "Peminjaman"){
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
								else if(strstr($data[$i][$y], "Peminjaman")){
									$colorigdoc = $y;
								}
							}
						}else if($i >= 2){
							$insert_pinjam1 = $insert_pinjam2 = '';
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
									$ss = $sdet = "";
									$xx = $i + 2;
//echo"<br/>". $i ." - ". $y;
									if($y == 1){ //Column-A - Kode Pengajuan 
										$insert_pinjam1 .= "t_Kode_Pengajuan, ";
										$data_ku = LTRIM(RTRIM($data[$i][$y]));
										$insert_pinjam2 .= "'". $data_ku ."', ";
										$arrfolder[$data[$i][$y]] = array();
										$idfolder = $data[$i][$y];
										$errordef[$idfolder] = array();
										array_push($listfolder, $data[$i][$y]);
										$errordef[$idfolder]['panjang'] = 0;
										$arrfolder[$idfolder]['numfile'] = 0;
										$arrfolder[$idfolder]['success'] = 0;
										$arrfolder[$idfolder]['failed'] = 0;								
									}
									if($y == 2){ //Column-B - Nama
										$insert_pinjam1 .= "t_Nama, ";
										$data_ku = LTRIM(RTRIM($data[$i][$y]));
										$insert_pinjam2 .= "'". $data_ku ."', ";
										$jml_panjang = strlen($data_ku);
echo"<br/>jml_panjang: ". $data_ku ." => ". $jml_panjang ."<br/>";
										if($jml_panjang <= 10){
											$errordef[$idfolder]['errorpanjang'] = 0;
										}else{
											$arrfolder[$idfolder]['failed']++;
											$errorpanjang++;
											$errordef[$idfolder]['errorpanjang'] = 1;
											$errordef[$idfolder]['cellnumpanjang'] = numToB26($y).($i);
											$numerror++;
											if(isset($arrfolder[$idfolder]['logcell'])){
												$arrfolder[$idfolder]['logcell'] .= 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y) . $xx . ' Null atau Lebih dari 10 karakter.<br>';
											}else{
												$arrfolder[$idfolder]['logcell'] = 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y) . $xx . ' Null atau Lebih dari 10 karakter.<br>';
											}
											$panjang++;
											$numerror++;
										}
										$errordef[$idfolder]['doctype'] = $data_ku;
									}else if($y == 3){ //Column-C - Proyek/Div/Dept
										$insert_pinjam1 .= "t_Proyek, ";
										$data_ku = LTRIM(RTRIM($data[$i][$y]));
										$insert_pinjam2 .= "'". $data_ku ."', ";
									}else if($y == 4){ //Column-D - Jenis Pengajuan
										$insert_pinjam1 .= "t_Proyek, ";
										$data_ku = LTRIM(RTRIM($data[$i][$y]));
										$insert_pinjam2 .= "'". $data_ku ."', ";
									}else if($y == 5){ //Column-E - Tanggal Pengajuan
										$insert_pinjam1 .= "t_Tanggal_Pengajuan, ";
										$data_ku = $data[$i][$y];
										$errordef[$idfolder]['errordate'] = 0;
										if ($data[$i][$y] instanceof DateTime){
//											$insert_pinjam2 .= "$data_ku, ";
echo"<br/>". $data_ku->format('Y-m-d H:i:s');
										}else{
echo"<br/>". $data_ku;
echo"<br/>errordate: ". $errordef[$idfolder]['errordate'];
											$errordef[$idfolder]['errordate'] = 1;
											if(($data[$i][$y]<>'')&&($data[$i][$y] <> '-')){
												$xx = $i + 1;
echo"<br/>Kesini";
echo"<br/>errordate: ". $errordef[$idfolder]['errordate'];
												$errordef[$idfolder]['cellnumdate'] = numToB26($y).($i);
												if(isset($arrfolder[$idfolder]['logcell'])){
echo"<br/>Kesinix";
													$arrfolder[$idfolder]['logcell'] .= 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y) . $xx . ' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
												}else{
echo"<br/>Kesanax";
													$arrfolder[$idfolder]['logcell'] = 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y) . $xx . ' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
												}
												$errordate++;
												$numerror++;
											}else{
echo"<br/>Kesana";
											}
										}
									}
									$sql .= $ss;
									$sqlins .= $ss;
									$sqldet .= $sdet;
									$sqlinsdet .= $sdet;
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
							if(($errordef[$idfolder]['errordate'] < 1) && ($errordef[$idfolder]['panjang'] < 1) /*&& ($errordef[$idfolder]['errortext'] < 1) && ($errordef[$idfolder]['panjang'] < 1) && ($errordef[$idfolder]['errorfile'] < 1) && ($errordef[$idfolder]['errorsli'] < 1) && ($errordef[$idfolder]['errorPT'] < 1) && ($errordef[$idfolder]['errorPC'] < 1) && ($errordef[$idfolder]['errorsli'] < 1) && ($errordef[$idfolder]['errorprovince'] < 1) && ($errordef[$idfolder]['errorcitykab'] < 1) */){
echo "<br/>SELECT COUNT(*) as jum FROM dbo.Template_Upload_Header WHERE Doc_Type='PRB' AND Tmp_Folder='". $idfolder ."'<br/>";
								$sqlcheckheader = "SELECT COUNT(*) as jum FROM dbo.Template_Upload_Header WHERE Doc_Type='PRB' AND Tmp_Folder='". $idfolder ."'";
								$rescheckheader = runSQL_srv_amecs($sqlcheckheader);
								$rowcheckheader = $rescheckheader->fetch( PDO::FETCH_ASSOC );
								if($rowcheckheader['jum'] == 0){
									try{
//										runSQL_srv_amecs($sql); //INSERT INTO Template_Upload_Header
									}catch(Exception $e) {
										array_push($skippedfolder, $idfolder);
									}
/*
									$sqlcheckdetailbrdg = "SELECT COUNT(*) AS jum FROM dbo.Template_Upload_Detail_Bridge WHERE Doc_Type='PRB' AND Tmp_Folder='". $idfolder ."'";
									$sqlcheckdetailbrdg .= " AND Flow_Type='DOC' AND DP_Group_Code='TDC' AND DP_Detail_Code='". $docgroupcode ."' AND Tmp_Col_Varchar1='". $docgroupname ."'";
									$rescheckdetailbrdg = runSQL_srv_amecs($sqlcheckdetailbrdg);
									$rowcheckdetailbrdg = $rescheckdetailbrdg->fetch( PDO::FETCH_ASSOC );

									if($rowcheckdetailbrdg['jum'] == 0){
										try{
//											runSQL_srv_amecs($sqldet); //INSERT INTO Template_Upload_Detail_Bridge
										}catch(Exception $e) {
											array_push($skippedfolder, $idfolder);
										}
									}
*/
								}else{
									$errordef[$idfolder]['errordup'] = "Data ". $idfolder ." is already exist";
									array_push($skippedfolder, $idfolder);
								}
							}else{
								array_push($skippedfolder, $idfolder);
							}
							$itemp = $i - 1;
							$pct = intval(($itemp) / $jm * 100);
							if($pct < 100){
								$arr_content['percent'] = $pct;
								$arr_content['message'] = "Processing Data Peminjaman-1... ". $itemp ." of ". $jm ."(". $pct ."%)";
							}else{
								$arr_content['percent'] = $pct;
								$arr_content['message'] = "Processing Data Peminjaman-2... done";
							}
							file_put_contents("uploads/" . $prfile . ".txt", json_encode($arr_content));
						}
					}
				}
			}

echo "<br/><br/>Errordate: ". $errordate .", errornum: ". $errornum .", errortext: ". $errortext .", errorpanjang: ". $errorpanjang .", errorsli: ". $errorsli .", errorPT: ". $errorPT .", errorPC: ". $errorPC .", errorprovince: ". $errorprovince .", errorcitykab: ". $errorcitykab 	.", errorkecamatan: ". $errorkecamatan .", errorkelurahan: ". $errorkelurahan .", errordate: ". $errordate . ", errornum: ". $errornum .", errortext: ". $errortext .", panjang: ". $panjang .", errorDPColumn: ". $errorDPColumn ." XXX<br/><br/>";

			if(($errordate < 1) && ($errornum < 1) && ($errortext < 1) && ($errorpanjang < 1) && ($errorsli < 1) && ($errorPT < 1) && ($errorPC < 1) && ($errorprovince < 1) && ($errorcitykab < 1) && ($errorkecamatan < 1) && ($errorkelurahan < 1) && ($errordate < 1) && ($errornum < 1) && ($errortext < 1) && ($panjang < 1) && ($errorDPColumn < 1)){
				$arr_content['percent'] = 100;
				$arr_content['message'] = "Processing Data Peminjaman-3... done";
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
				WHILE($rowtmpheader = $restmpheader->fetch( PDO::FETCH_ASSOC )){
					$i = 1;
					$itemp++;
					$pct = intval(($i) / $jm * 100);

					$sqlchecklandheader = "SELECT COUNT(*) AS jumlandheader FROM dbo.Trx_Land_Header WHERE Doc_Type='PRB' AND Land_Folder='". $rowtmpheader['Tmp_Folder'] ."'";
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

					$sqlinsdacoll = "INSERT INTO dbo.Trx_DA_Collection_Doc VALUES ('PRB', '". $rowtmpheader['Tmp_Folder'] ."', '$userEC', '$userPC', '$userCC', '$userCC_Class', 'DOC', 'JKT01', '". $rowtmpheader['DTE'] ."', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE());";
					if($rowchecklandheader['jumlandheader'] == 0){
						try{
//							runSQL_srv_amecs($sqlinsdacoll); //INSERT INTO Trx_DA_Collection_Doc
//							runSQL_srv_amecs($sqlinslandheader); //INSERT INTO Trx_Land_Header
						}catch(Exception $e) {
							array_push($skippedfolder, $idfolder);
							$errordef[$idfolder]['errorheader'] = 'Error : '. $e->getMessage() ." -- QRY = ". $sqlinslandheader;
						}
						$sqltmpbridge = "SELECT * FROM dbo.Template_Upload_Detail_Bridge WHERE Doc_Type='PRB' AND Tmp_Folder='". $rowtmpheader['Tmp_Folder'] ."' AND Tmp_Upload_Flag='N'";
						$restmpbridge = runSQL_srv_amecs($sqltmpbridge);
						WHILE($rowtmpbridge = $restmpbridge->fetch( PDO::FETCH_ASSOC )){
							$sqlupddetailbridge = "UPDATE dbo.Template_Upload_Detail_Bridge SET Tmp_Upload_Flag='Y' WHERE Tmp_Folder='". $rowtmpbridge['Tmp_Folder'] ."' and Tmp_Upload_Flag='N'";
//							runSQL_srv_amecs($sqlupddetailbridge); //UPDATE Template_Upload_Detail_Bridge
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
							$resdpcol = runSQL_srv_amecs($sqldpcol);
							if($rowcheckdetail['jum'] == 0){
								$seq = 1;
								try{
//									runSQL_srv_amecs($sqlinstmpdetail); //INSERT INTO Template_Upload_Detail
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
//										runSQL_srv_amecs($sqlinslanddet); //INSERT INTO Trx_Land_Detail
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
									$srcpath  = $doc_folder . $dir_sep .'PINJAM_TEMP'.  $dir_sep . $rowtmpbridge['Tmp_Folder'];
									$filepath1= $doc_folder;
									$filepath2= $doc_folder . $dir_sep .'PINJAM_FILES';
									$filepath = $doc_folder . $dir_sep .'PINJAM_FILES'. $dir_sep . $rowtmpbridge['Tmp_Folder'];
									$filepathx= $doc_folderx. $dir_sep .'PINJAM_FILES'. $dir_sep . $rowtmpbridge['Tmp_Folder'];
									$file_src = $srcpath . $dir_sep . $filename .".". $fileext;
									$file_des = $filepath . $dir_sep . $filename .".". $fileext;
									if(!is_dir($filepath1)) @mkdir($filepath1, 0755, true);
									if(!is_dir($filepath2)) @mkdir($filepath2, 0755, true);
									if(!is_dir($filepath)) @mkdir($filepath, 0755, true);
/*
								}else{
									$dir_sep = "\\";
									$srcpath1 = $doc_folder;
									$srcpath2 = $doc_folder . $dir_sep .'PINJAM_TEMP';
									$srcpath  = $doc_folder . $dir_sep .'PINJAM_TEMP'.  $dir_sep . $rowtmpbridge['Tmp_Folder'];
									$filepath = $doc_folder . $dir_sep .'PINJAM_FILES'. $dir_sep . $rowtmpbridge['Tmp_Folder'];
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
								$sqlinslandatt .= "'A', '$user_cc', GETDATE(), '$user_Cc', GETDATE());";
								try{
//									runSQL_srv_amecs($sqlinslandatt); //INSERT INTO Trx_Land_Attach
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
				$arr_content['message'] = "Processing Data Peminjaman-4... done with error";
				file_put_contents("uploads/". $prfile .".txt", json_encode($arr_content));
			}
			//cleaning temp upload
			foreach(array_keys($arrfolder) as $idfolder){
				if($idfolder<>""){
/*
					$sqldelbridge = "DELETE FROM dbo.Template_Upload_Detail_Bridge WHERE Doc_Type='PRB' AND Tmp_File_Name='$xlsfile' AND Tmp_Folder='$idfolder'";
					$sqldeldetail = "DELETE FROM dbo.Template_Upload_Detail WHERE Doc_Type='PRB' AND Tmp_Folder='$idfolder'";
					$sqldelheader = "DELETE FROM dbo.Template_Upload_Header WHERE Doc_Type='PRB' AND Tmp_File_Name='$xlsfile' AND Tmp_Folder='$idfolder'";
					runSQL_srv_amecs($sqldelbridge); //DELETE
					runSQL_srv_amecs($sqldeldetail); //DELETE
					runSQL_srv_amecs($sqldelheader); //DELETE
					if($dir_sep=="/"){
						$dirp = $doc_folder . $dir_sep .'PINJAM_TEMP'. $dir_sep . $idfolder . $dir_sep;						
					}else{
						$dir_sep = "\\";
						$dirp = $doc_folder . $dir_sep .'PINJAM_TEMP'. $dir_sep . $idfolder . $dir_sep;
					}
					if(is_dir($dirp)){
						closedir(opendir($dirp));
						rrmdir($dirp);
					}
*/
				}
			}
echo"<br/>arrfolder: ";
print_r($arrfolder);
			$numrows=count($arrfolder);
/*
			$sqcntfile = "SELECT COUNT(*) AS jumlog FROM dbo.Template_Log_Status WHERE Doc_Type='PRB' AND Tmp_File_Name='". $_POST['filename'] ."'";
			$rescntfile = runSQL_srv_amecs($sqcntfile);
			$rowcntfile = $rescntfile->fetch( PDO::FETCH_ASSOC );
			$fileseqn = $rowcntfile['jumlog'] + 1;
			if($numerror > 0){
				$stupl = 'F';
			}else{
				$stupl = 'C';
			}
			$sqllogst = "INSERT INTO dbo.Template_Log_Status VALUES ('PRB', '". $_POST['filename'] ."', 'Peminjaman', $fileseqn, 'LND', GETDATE(), $numrows, $numerror, '$stupl', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE())";
echo"<br/><br/>". $sqllogst ."<br/><br/>";
			runSQL_srv_amecs($sqllogst);
*/
//print_r($arrfolder);
//echo"<br/><br/>";
//print_r($errordef);
//echo"<br/><br/>";
/*
			foreach(array_keys($arrfolder) as $idfolder){
				foreach(array_keys($errordef[$idfolder]) as $errornya){
					if((strpos($errornya, 'error') !== false) && ($errordef[$idfolder][$errornya] > 0)){
						$varcell=str_replace('error', 'cellnum', $errornya);
						$cellnum = $errordef[$idfolder][$varcell];
						$rownum = filter_var($cellnum, FILTER_SANITIZE_NUMBER_INT);
						$errordesc = $msg[$errornya];
						$doctype = $errordef[$idfolder]['doctype'];
						$doctype = 'LND';
//						$sqllogerr = "INSERT INTO dbo.Template_Log_Error VALUES ('PRB', '". $_POST['filename'] ."', $fileseqn, 'Peminjaman','". $rownum ."','". $cellnum ."', GETDATE(), '". $idfolder ."', 'LND', 'PRB','". $doctype ."', '". $errordesc ."', 'H', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE())";
//echo"<br/>". $sqllogerr ."<br/>";
//						runSQL_srv_amecs($sqllogerr);
					}
				}
			}
*/
/*
						$sqllogerr = "INSERT INTO dbo.Template_Log_Error VALUES ('PRB', '". $_POST['filename'] ."', $fileseqn, 'Peminjaman','$fileseqn','Zxx', GETDATE(), 'Folder', 'LND', 'PRB','LND', 'Errornya ke sini', 'H', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE())";
echo"<br/>". $sqllogerr ."<br/>";
						runSQL_srv_amecs($sqllogerr);
*/
			$log .= 'File yang diproses  : '.$_POST['filename'].'<br>';
			$log .= 'Tanggal diproses  : '.date('d-M-Y H:i').'<br>';
			$log .= 'Total Folder : '.$numrows.'<br>';
			$proc = count($arrfolder) - count($skippedfolder);
			$cntskip = count($skippedfolder);
/*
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
			}
*/
		}else{
			$arr_content['percent'] = 100;
			$arr_content['message'] = "Error, file yang diupload bukan template Data Peminjaman-5<br>";
			file_put_contents("uploads/". $prfile .".txt", json_encode($arr_content));
		}
		$reader->close();
		echo $log;
	}
	if(isset($_POST['action'])){
		$path = "uploads/".$_POST['filedelete'];
		unlink($path);
		echo "deleted";
	}
?>