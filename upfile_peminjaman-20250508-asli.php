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
			$sheetName[]=$sheet->getName();
			array_push($tmpName, $sheet->getName());
		}
		if (in_array("Peminjaman", $tmpName)){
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
				if($sheet->getName() == "Peminjaman"){
$t_Nama_Table = "temp_peminjaman_". date('Ymd');	// ."_". rand(10,1000);
$sql = ("
	If exists(
		SELECT *
		FROM INFORMATION_SCHEMA.TABLES
		WHERE TABLE_SCHEMA = 'dbo'
		AND TABLE_TYPE='BASE TABLE' AND 
		TABLE_NAME = '$t_Nama_Table'
	) DELETE FROM $t_Nama_Table 
	If not exists(
		SELECT *
		FROM INFORMATION_SCHEMA.TABLES
		WHERE TABLE_SCHEMA = 'dbo'
		AND TABLE_TYPE='BASE TABLE' AND 
		TABLE_NAME = '$t_Nama_Table'
	)
	CREATE TABLE $t_Nama_Table ( 
		row BIGINT, t_Kode_Pengajuan VARCHAR(30), t_Nama VARCHAR(50), t_Proyek VARCHAR(200), t_Jenis_Pengajuan VARCHAR(50), t_Tanggal_Pengajuan DATETIME, t_Tanggal_Kebutuhan DATETIME, t_Tanggal_Pengembalian DATETIME, t_ID VARCHAR(30), t_Kategori VARCHAR(200), t_Type_Dokumen VARCHAR(30), t_Unit VARCHAR(50), t_Keterangan VARCHAR(200), t_Untuk_Keperluan VARCHAR(100), t_Tanggal_Keluar_Actual DATETIME, t_Tanggal_Pengembalian_Actual DATETIME 
	)
"); runSQL_srv_amecs($sql);
echo"<br/>".$sql."<br/>";
$sql = ("
	If exists(
		SELECT *
		FROM INFORMATION_SCHEMA.TABLES
		WHERE TABLE_SCHEMA = 'dbo'
		AND TABLE_TYPE='BASE TABLE' AND 
		TABLE_NAME = 'e_Template_Log_Error'
	) DELETE FROM $t_Nama_Table 
	If not exists(
		SELECT *
		FROM INFORMATION_SCHEMA.TABLES
		WHERE TABLE_SCHEMA = 'dbo'
		AND TABLE_TYPE='BASE TABLE' AND 
		TABLE_NAME = 'e_Template_Log_Error'
	)
	CREATE TABLE e_Template_Log_Error ( 
		e_Doc_Type VARCHAR(5), e_Tmp_File_Name VARCHAR(200), e_File_Seqn INT, e_Sheet_Name VARCHAR(60), e_Row_Number INT, e_Cell_Name VARCHAR(5), e_Upload_Date DATETIME, e_Folder_No VARCHAR(30), e_Flow_Type VARCHAR(30), e_DP_Group_Code VARCHAR(3), e_DP_Detail_Code VARCHAR(3), e_Error_Desc VARCHAR(1000), e_Error_Type VARCHAR(1), e_Sts_Record VARCHAR(1) 
	)
"); runSQL_srv_amecs($sql);
echo"<br/>".$sql."<br/>";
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
						}else if($i >= 3){
							$insert_pinjam1 = $insert_pinjam2 = '';
							foreach ($row->getCells() as $cell) {
								$y++;
								$data[$i][$y] = $cell->getValue();
								if($y == 1){ //Column-A - Kedo Pengajuan
									$insert_pinjam1 .= "t_Kode_Pengajuan, ";
									$arrfolder[$data[$i][$y]] = array();
									$t_Kode_Pengajuan = $idfolder = LTRIM(RTRIM($data[$i][$y]));
									$errordef[$idfolder] = array();
									array_push($listfolder, $t_Kode_Pengajuan);
									$arrfolder[$idfolder]['numfile'] = 0;
									$arrfolder[$idfolder]['success'] = 0;
									$arrfolder[$idfolder]['failed'] = 0;								
									$insert_pinjam2 .= "'$t_Kode_Pengajuan', ";
								}
								if($y == 2){ //Column-B - Nama
									$insert_pinjam1 .= "t_Nama, ";
									$t_Nama = LTRIM(RTRIM($data[$i][$y]));
									$jml_panjang = strlen(LTRIM(RTRIM($data[$i][$y])));
									if($jml_panjang <= 50){
										$insert_pinjam2 .= "'$t_Nama', ";
									}else{
										$errordef[$idfolder]['errordpdetail'] = 1;
										$errordef[$idfolder]['cellnumdpdetail'] = numToB26($y).($i);
										$errorDPDetail++;
										$numerror++;
										$insert_pinjam2 .= "'-', ";
									}
								}
								if($y == 3){ //Column-C - Proyek/Div/Dept
									$insert_pinjam1 .= "t_Proyek, ";
									$t_Proyek = $data[$i][$y];
									$jml_panjang = strlen(LTRIM(RTRIM($data[$i][$y])));
									if($jml_panjang <= 50){
										$insert_pinjam2 .= "'$t_Proyek', ";
									}else{
										$errordef[$idfolder]['errordpdetail'] = 1;
										$errordef[$idfolder]['cellnumdpdetail'] = numToB26($y).($i);
										$errorDPDetail++;
										$numerror++;
										$insert_pinjam2 .= "'-', ";
									}
								}
								if($y == 4){ //Column-D - Jenis Pengajuan
									$insert_pinjam1 .= "t_Jenis_Pengajuan, ";
									$t_Jenis_Pengajuan = $data[$i][$y];
									$insert_pinjam2 .= "'$t_Jenis_Pengajuan', ";
								}
								if($y == 5){ //Column-E - Tanggal Pengajuan
									$t_Tanggal_Pengajuan = $data[$i][$y];

									$insert_pinjam1 .= "t_Tanggal_Pengajuan, ";
									$errordef[$idfolder]['errordate'] = 0;
									if ($data[$i][$y] instanceof DateTime){
										$insert_pinjam2 .= "'". $data[$i][$y]->format('Y-m-d H:i:s') ."', "; //"'$t_Tanggal_Pengajuan', ";
									}else{
										$errordef[$idfolder]['errordate'] = 1;
										if(($data[$i][$y]<>'')&&($data[$i][$y] <> '-')){
											$xx = $i + 1;
											$e_Error_Desc = 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y) . $xx . ' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
											$sql = ("
												INSERT INTO e_Template_Log_Error 
												VALUES (
													'PRB', '". $xlsfile ."', '1', 'Peminjaman', '". $xx ."', '". numToB26($y) . $xx ."', getdate(), '". $t_Kode_Pengajuan ."', 'DOC', 'PRB', '001', '$e_Error_Desc', 'H', 'A' 
												)
											"); runSQL_srv_amecs($sql);
											$insert_pinjam2 .= "getdate(), "; //"'$t_Tanggal_Pengajuan', ";
											$errordate++;
											$numerror++;
										}else{
											$insert_pinjam2 .= "getdate(), "; //"'$t_Tanggal_Pengajuan', ";
										}
									}
								}
								if($y == 6){ //Column-F
									$insert_pinjam1 .= "t_Tanggal_Kebutuhan, ";
									$t_Tanggal_Kebutuhan = $data[$i][$y];
									$insert_pinjam2 .= "getdate(), "; //"'$t_Tanggal_Kebutuhan', ";
								}
								if($y == 7){ //Column-G
									$insert_pinjam1 .= "t_Tanggal_Pengembalian, ";
									$t_Tanggal_Pengembalian = $data[$i][$y];
									$insert_pinjam2 .= "getdate(), "; //"'$t_Tanggal_Pengembalian', ";
								}
								if($y == 8){ //Column-H
									$insert_pinjam1 .= "t_ID, ";
									$t_ID = $data[$i][$y];
									$insert_pinjam2 .= "'$t_ID', ";
								}
								if($y == 9){ //Column-I
									$insert_pinjam1 .= "t_Kategori, ";
									$t_Kategori = $data[$i][$y];
									$insert_pinjam2 .= "'$t_Kategori', ";
								}
								if($y == 10){ //Column-J
									$insert_pinjam1 .= "t_Type_Dokumen, ";
									$t_Type_Dokumen = $data[$i][$y];
									$insert_pinjam2 .= "'$t_Type_Dokumen', ";
								}
								if($y == 11){ //Column-K
									$insert_pinjam1 .= "t_Unit, ";
									$t_Unit = $data[$i][$y];
									$insert_pinjam2 .= "'$t_Unit', ";
								}
								if($y == 12){ //Column-L
									$insert_pinjam1 .= "t_Keterangan, ";
									$t_Keterangan = $data[$i][$y];
									$insert_pinjam2 .= "'$t_Keterangan', ";
								}
								if($y == 13){ //Column-M
									$insert_pinjam1 .= "t_Untuk_Keperluan, ";
									$t_Untuk_Keperluan = $data[$i][$y];
									$insert_pinjam2 .= "'$t_Untuk_Keperluan', ";
								}
								if($y == 14){ //Column-N
									$insert_pinjam1 .= "t_Tanggal_Keluar_Actual, ";
									$t_Tanggal_Keluar_Actual = $data[$i][$y];
									$insert_pinjam2 .= "getdate(), "; //"'$t_Tanggal_Keluar_Actual', ";
								}
								if($y == 15){ //Column-O
									$insert_pinjam1 .= "t_Tanggal_Pengembalian_Actual, ";
									$t_Tanggal_Pengembalian_Actual= $data[$i][$y];
									$insert_pinjam2 .= "getdate(), "; //"'$t_Tanggal_Pengembalian_Actual', ";
								}
							}
							$row = $i;
							$insert_pinjam1 = "row, ". rtrim($insert_pinjam1, ", ");
							$insert_pinjam2 = "'$row', ". rtrim($insert_pinjam2, ", ");
							$sql = ("
								INSERT INTO [dbo].[$t_Nama_Table] (
									$insert_pinjam1 
								) VALUES (
									$insert_pinjam2
								)
							"); 
echo"<br/>".$sql."<br/>";//die;
							runSQL_srv_amecs($sql);

							if(($errordef[$idfolder]['errordate'] < 1) ){
								$sqlcheckheader = "SELECT COUNT(*) as jum FROM dbo.Template_Upload_Header WHERE Doc_Type='PRB' AND Tmp_Folder='". $idfolder ."'";
								$rescheckheader = runSQL_srv_amecs($sqlcheckheader);
								$rowcheckheader = $rescheckheader->fetch( PDO::FETCH_ASSOC );
								if($rowcheckheader['jum'] == 0){
									try{
										runSQL_srv_amecs($sql); //INSERT Template_Upload_Header
									}catch(Exception $e) {
										array_push($skippedfolder, $idfolder);
									}
/*
									$sqlcheckdetailbrdg = "SELECT COUNT(*) AS jum FROM dbo.Template_Upload_Detail_Bridge WHERE Doc_Type='PRB' AND Tmp_Folder='". $idfolder ."'";
									$sqlcheckdetailbrdg .= " AND Flow_Type='DOC' AND DP_Group_Code='TDC' AND DP_Detail_Code='". $docgroupcode ."' AND Tmp_Col_Varchar1='". $docgroupname ."'";
									$rescheckdetailbrdg = runSQL_srv_amecs($sqlcheckdetailbrdg);
									$rowcheckdetailbrdg = $rescheckdetailbrdg->fetch( PDO::FETCH_ASSOC );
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
								$arr_content['message'] = "Processing Data Permit-550-1... ". $itemp ." of ". $jm ."(". $pct ."%)";
							}else{
								$arr_content['percent'] = $pct;
								$arr_content['message'] = "Processing Data Permit-550-2... done";
							}
							file_put_contents("uploads/" . $prfile . ".txt", json_encode($arr_content));
						}
					}
				}
			}

echo "<br/><br/>Errordate: ". $errordate .", errornum: ". $errornum .", errortext: ". $errortext .", errorfile: ". $errorfile .", errorsli: ". $errorsli .", errorPT: ". $errorPT .", errorPC: ". $errorPC .", errorprovince: ". $errorprovince .", errorcitykab: ". $errorcitykab 	.", errorkecamatan: ". $errorkecamatan .", errorkelurahan: ". $errorkelurahan .", errordate: ". $errordate . ", errornum: ". $errornum .", errortext: ". $errortext .", errorfile: ". $errorfile .", errorDPDetail: ". $errorDPDetail .", errorDPColumn: ". $errorDPColumn ." XXX<br/><br/>";

			if(($errordate < 1) && ($errornum < 1) && ($errortext < 1) && ($errorfile < 1) && ($errorsli < 1) && ($errorPT < 1) && ($errorPC < 1) && ($errorprovince < 1) && ($errorcitykab < 1) && ($errorkecamatan < 1) && ($errorkelurahan < 1) && ($errordate < 1) && ($errornum < 1) && ($errortext < 1) && ($errorfile < 1) && ($errorDPDetail < 1) && ($errorDPColumn < 1)){
				$arr_content['percent'] = 100;
				$arr_content['message'] = "Processing Data Peminjaman-3... done";
				file_put_contents("uploads/" . $prfile . ".txt", json_encode($arr_content));
				$sqlcntheader = "SELECT COUNT(*) AS jumtmpheader FROM dbo.Template_Upload_Header WHERE Tmp_Folder in( ";
				$sqltmpheaders = "SELECT * FROM dbo.Template_Upload_Header WHERE Tmp_Folder IN ( ";
				foreach ($listfolder as $key=>$item){
					$allfolder[$key] = "'". $item ."'";
				}
			}else{
				$arr_content['percent'] = 100;
				$arr_content['message'] = "Processing Data Peminjaman-4... done with error";
				file_put_contents("uploads/". $prfile .".txt", json_encode($arr_content));
			}
			//cleaning temp upload
			foreach(array_keys($arrfolder) as $idfolder){
				if($idfolder<>""){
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
			$sqllogst = "INSERT INTO dbo.Template_Log_Status VALUES ('PRB', '". $_POST['filename'] ."', 'Peminjaman', $fileseqn, 'DOC', GETDATE(), $numrows, $numerror, '$stupl', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE())";
			runSQL_srv_amecs($sqllogst);
echo"<br/>". $sqllogst ."<br/>";
echo"<br/><br/>";
print_r($arrfolder);
echo"<br/><br/>";
print_r($errordef);
echo"<br/><br/>";
			foreach(array_keys($arrfolder) as $idfolder){
				foreach(array_keys($errordef[$idfolder]) as $errornya){
					if((strpos($errornya, 'error') !== false)&&($errordef[$idfolder][$errornya] > 0)){
						$varcell=str_replace('error', 'cellnum', $errornya);
						$cellnum = $errordef[$idfolder][$varcell];
						$rownum = filter_var($cellnum, FILTER_SANITIZE_NUMBER_INT);
						$errordesc = $msg[$errornya];
						$doctype = $errordef[$idfolder]['doctype'];
						$sqllogerr = "INSERT INTO dbo.Template_Log_Error VALUES ('PRB', '".$_POST['filename']."', $fileseqn, 'Summary','".$rownum."','".$cellnum."', GETDATE(), '".$idfolder."', 'DOC', 'PRB','".$doctype."', '".$errordesc."', 'H', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE())";
						runSQL_srv_amecs($sqllogerr);
echo"<br/>". $sqllogerr ."<br/>";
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
								$log.= 'Data error : '.$idgroup.'-'.$idtype.'<br>';
								$log.=$arrfolder[$idfolder][$idgroup][$idtype]['logcelldesc'];
							}
						}
					}
				}
			}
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