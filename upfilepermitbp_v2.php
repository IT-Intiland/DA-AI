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
$doc_folder="P:/ATTACHMENT/DA";
$doc_folderx="\\\\INT-APPS02\\ATTACHMENT\\DA";

// All uploads (regardless of module) are unified under the DA share, split per-userCC
$topFolderName = 'DA';
$tempFolderName = $userCC.'_TEMP';
$filesFolderName = $userCC;

$user = env('SHARE_USER');
$pass = env('SHARE_PASS');
// Source PDFs referenced by the "Link Address" column live on \\int-nas01\Document Archive
// (not on $doc_folder, which is only the destination/temp path) - this authenticates the
// UNC session so file_exists()/file_get_contents() against that share succeeds. Matches the
// still-working mapping in upfiletanah_v2.php; do not remove.
$networkShare = "\\\\int-nas01\\Document Archive";
$mapCmd = 'net use Z: "' . $networkShare . '" /user:' . $user . ' "' . $pass . '"';
exec($mapCmd, $mapOutput, $mapResult);
$user_cc=$_SESSION['userid'];
//if(is_dir('P:/ATTACHMENT/PERMIT/PERMIT_TEMP')) echo"ada"; else echo"gagal"; die;
//print_r(scandir('P:/ATTACHMENT/DA/DA_TES/'));//die;
//echo"<br/><br/>";
//print_r(scandir('P:/ATTACHMENT/PERMIT/PERMIT_FILES'));die;
//print_r(scandir('P:/ATTACHMENT/PERMIT/PERMIT_TEMP'));die;
//$serverFile = 'https://apps.intiland.com/Star_Dev1/testSHGB.xlsx'; $localFile = 'P:/ATTACHMENT/PERMIT/PERMIT_TEMP/testSHGB.xlsx'; $content = file_get_contents($serverFile); if(file_put_contents($localFile, $content)) echo "File berhasil disimpan di lokal!";else echo "File gagal disimpan di lokal!";die;

	// Temporary breadcrumb trail for the "TCP Provider timeout" investigation - the failure
	// happens with no visible SQL Server session and no caught exception reaching any of the
	// existing per-statement error logs, so this pins down exactly which statement/folder was
	// in flight when the connection dies. Safe to remove once the root cause is confirmed.
	function traceStep($label){
		file_put_contents("uploads/promo_trace.txt", date('H:i:s.u')." ".$label."\n", FILE_APPEND | LOCK_EX);
	}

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

		// Bersihkan sisa staging (Template_Upload_Header/Detail/Detail_Bridge) milik user & tanggal
		// yang sama sebelum mulai, supaya folder yang gagal di percobaan sebelumnya tidak selamanya
		// dianggap "already exist" dan di-skip diam-diam pada percobaan upload berikutnya.
		foreach(array('Template_Upload_Detail_Bridge','Template_Upload_Detail','Template_Upload_Header') as $cleanupTbl){
			try{
				runSQL_srv_amecs("DELETE FROM dbo.".$cleanupTbl." WHERE Doc_Type='PRB' AND UE='".$user_cc."' AND CONVERT(date,DTE)=CONVERT(date,GETDATE())");
			}
			catch(Exception $e){
				file_put_contents("uploads/cleanup_error.txt", "[".$cleanupTbl."] ".$e->getMessage()."\n", FILE_APPEND | LOCK_EX);
			}
		}

		// Deskripsi error dipakai untuk mengisi Error_Desc di Template_Log_Error dan kolom
		// "Keterangan Error" di error-table pada halaman upload.
		$msg = array(
			'errordate' => 'Format tanggal (Tanggal Terbit) tidak valid, harus format tanggal.',
			'errortext' => 'Format data seharusnya text, ditemukan format datetime.',
			'errornum' => 'Format data tidak valid.',
			'errorfile' => 'File PDF pada Link Address tidak ditemukan / tidak bisa dibaca / gagal disalin.',
			'errorsli' => 'Format No. SLI tidak valid.',
			'errorPT' => 'Nama PT tidak ditemukan di master data.',
			'errorPC' => 'Nama Proyek tidak ditemukan di master data.',
			'errorprovince' => 'Data Provinsi tidak ditemukan.',
			'errorcitykab' => 'Data Kota/Kabupaten tidak ditemukan.',
			'errordpdetail' => 'Tipe Dokumen tidak ditemukan di master data.',
			'errordup' => 'ID Folder sudah pernah diupload sebelumnya.',
			'errorheader' => 'Gagal menyimpan header dokumen (Trx_Land_Header).',
			'errordetailbrdg' => 'Gagal menyimpan data detail dokumen (Template_Upload_Detail_Bridge).'
		);
		// Tanggal Terbit / Tanggal Berakhir are only auto-recognized as dates when Excel
		// stored the cell as a real date-typed value. If the user typed the date as plain
		// text (e.g. "20-Jan-1997"), Spout hands it back as a string, not a DateTime - so
		// without this fallback, a perfectly valid typed date was always rejected as invalid.
		// Returns: DateTime on success, null for blank/'-' (valid, no date), false if truly invalid.
		function permitBP_parseDateText($rawValue){
			$value = trim((string)$rawValue);
			$value = preg_replace('/[\x00-\x1F\x7F\xA0]/u', '', $value);
			if($value === '' || $value === '-'){
				return null;
			}
			// Require an actual 4-digit year in the text before attempting to parse it.
			// createFromFormat is lenient about digit count even for 'Y' (and 2-digit 'y'
			// has no century windowing), so without this "20-Jan-97" would silently
			// parse as year 97 AD instead of being rejected.
			if(!preg_match('/(?<!\d)(1[89]\d{2}|20\d{2})(?!\d)/', $value)){
				return false;
			}
			foreach(array('d-M-Y', 'd-m-Y', 'd/m/Y', 'd F Y', 'd M Y') as $fmt){
				$dt = DateTime::createFromFormat($fmt, $value);
				if($dt !== false){
					// createFromFormat also silently rolls over invalid calendar dates
					// (e.g. "31-02-2024" becomes March 2nd) instead of rejecting them -
					// getLastErrors() catches that overflow.
					$errors = DateTime::getLastErrors();
					if($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)){
						continue;
					}
					$dt->setTime(0, 0, 0);
					return $dt;
				}
			}
			return false;
		}
		$filesWrittenThisRun = array();

		dbconnect_sql_amecs_trans();
		$conn_sql_amecs_trans->beginTransaction();
		try {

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

			foreach ($reader->getSheetIterator() as $sheet) {
				if($sheet->getName() == "Summary"){
					$i = 0;
					$sheetname = $sheet->getName();
					$rowsi = iterator_to_array($sheet->getRowIterator(), false);
					$jm = count($rowsi) - 1;
					$sqlins = "";				
					$sqlinsdet = "";
					$skippedfolder = array();
					$listfolder = array();				
					$arr_content['percent'] = "0";
					$arr_content['message'] = "Processing...<br>";	
					//file_put_contents("uploads/" . session_id() . ".txt", json_encode($arr_content));
					file_put_contents("uploads/". $prfile .".txt", json_encode($arr_content));

					// PRE-VALIDATION: cek ID Folder duplikat di sheet Summary sebelum diproses.
					// Duplikat menyebabkan flag error per-folder tertimpa baris berikutnya untuk
					// folder yang sama, sehingga kegagalan validasi jadi tidak terlihat padahal
					// transaksi akan tetap dibatalkan seluruhnya. Berhenti lebih awal dan tampilkan
					// folder duplikat secara eksplisit di error-table.
					$folderRowMapChk = array();
					$iiChk = 0;
					foreach ($rowsi as $rowChk) {
						$iiChk++;
						if($iiChk == 1){
							continue;
						}
						$cellsChkRaw = $rowChk->getCells();
						$cellsChk = is_array($cellsChkRaw) ? $cellsChkRaw : iterator_to_array($cellsChkRaw, false);
						$folderIdChk = trim((string)($cellsChk[0]->getValue() ?? ''));
						if($folderIdChk === ''){
							continue;
						}
						$folderRowMapChk[$folderIdChk][] = $iiChk;
					}
					$duplicateFoldersChk = array();
					foreach($folderRowMapChk as $fidChk => $rowsFoundChk){
						if(count($rowsFoundChk) > 1){
							$duplicateFoldersChk[] = array('folder' => $fidChk, 'rows' => $rowsFoundChk);
						}
					}
					if(count($duplicateFoldersChk) > 0){
						$folderDetailDup = array();
						$detailListDup = array();
						foreach($duplicateFoldersChk as $dupItemChk){
							$errMsgChk = 'ID Folder duplikat di sheet Summary pada baris: '.implode(', ', $dupItemChk['rows']);
							$folderDetailDup[] = array(
								'folder' => $dupItemChk['folder'],
								'status' => 'Gagal',
								'file_success' => 0,
								'file_failed' => 0,
								'error' => $errMsgChk
							);
							$detailListDup[] = array(
								'folder' => $dupItemChk['folder'],
								'type' => 'Header',
								'group' => '-',
								'file' => '-',
								'status' => 'Gagal',
								'error' => $errMsgChk
							);
						}
						$arr_content['percent'] = 100;
						$arr_content['message'] = "Upload dibatalkan - ditemukan ID Folder duplikat di sheet Summary, semua perubahan telah di-rollback.<br>";
						$arr_content['summary'] = array(
							'total_folder' => count($rowsi) - 1,
							'total_processed' => 0,
							'total_skipped' => 0,
							'total_error_folder' => count($duplicateFoldersChk),
							'total_file_success' => 0,
							'total_file_failed' => 0,
							'folders' => $folderDetailDup,
							'details' => $detailListDup
						);
						file_put_contents("uploads/" . $prfile . ".txt", json_encode($arr_content));
						$conn_sql_amecs_trans->rollBack();
						dbclose_sql_amecs_trans();
						$reader->close();
						echo $log;
						exit;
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
							// Validate the header row matches the expected template (name and
							// order) before trusting any column position below. Without this,
							// a template missing/reordering a column (e.g. no "Remarks" column)
							// silently shifts every field after it instead of failing clearly.
							$expectedColumnsPermitBP = array(
								1 => 'ID', 2 => 'Type Dokumen', 3 => 'Nama Dokumen', 4 => 'No Dokumen',
								5 => 'No SLI', 6 => 'Lokasi Dokumen', 7 => 'Remarks', 8 => 'Diterbitkan Oleh',
								9 => 'Tanggal Terbit', 10 => 'Tanggal Berakhir', 11 => 'PT', 12 => 'Proyek',
								13 => 'Provinsi', 14 => 'Kota/Kabupaten', 15 => 'Nama Kota/Kabupaten',
								16 => 'Dokumen Original', 17 => 'Link Address'
							);
							$templateMismatch = array();
							$actualColCount = count($coldescdt);
							$expectedColCount = count($expectedColumnsPermitBP);
							if($actualColCount !== $expectedColCount){
								$templateMismatch[] = array('cell' => '-', 'msg' => "Jumlah kolom template tidak sesuai: ditemukan ".$actualColCount." kolom, seharusnya ".$expectedColCount." kolom.");
							}
							foreach($expectedColumnsPermitBP as $colIdx => $expectedName){
								$actualNameRaw = isset($coldescdt[$colIdx]) ? trim((string)$coldescdt[$colIdx]) : null;
								// Header cells commonly carry a trailing type hint - "ID (TEXT)",
								// "ID TEXT", "No. SLI TEXT", "Tanggal Terbit (DATE)", "... FREE TEXT",
								// "Dokumen Original (Y/N)" - rather than enumerate every hint phrase,
								// just check the header starts with the expected label (ignoring case,
								// periods, and extra whitespace); anything trailing is a type hint, not
								// a real mismatch, but a genuinely wrong/shifted column still won't match.
								$actualNameNorm = ($actualNameRaw === null) ? null : trim(preg_replace('/\s+/', ' ', str_replace('.', '', strtolower($actualNameRaw))));
								$expectedNameNorm = trim(preg_replace('/\s+/', ' ', str_replace('.', '', strtolower($expectedName))));
								// Template_Log_Error.Cell_Name is varchar(5) - numToB26 output stays
								// within a couple of letters, so "<col>1" (e.g. "G1") always fits.
								$cellRef = numToB26($colIdx).'1';
								if($actualNameNorm === null || $actualNameNorm === ''){
									$templateMismatch[] = array('cell' => $cellRef, 'msg' => "Kolom ke-".$colIdx." (".numToB26($colIdx).") seharusnya '".$expectedName."' tapi tidak ditemukan.");
								}else if(strpos($actualNameNorm, $expectedNameNorm) !== 0){
									$templateMismatch[] = array('cell' => $cellRef, 'msg' => "Kolom ke-".$colIdx." (".numToB26($colIdx).") seharusnya '".$expectedName."' tapi ditemukan '".$actualNameRaw."'.");
								}
							}
							if(count($templateMismatch) > 0){
								// Use the autocommit connection (not the transactional one) so these
								// log rows survive the rollBack() that always follows a template error.
								// File_Seqn is derived from MAX(), not COUNT(), across BOTH log tables -
								// a plain count can drift out of sync with what's actually been used
								// (e.g. rows logged before this fix existed, or any other historical
								// gap), and a COUNT that undercounts recomputes an already-used seqn.
								// Even so, two near-simultaneous submissions (e.g. a double click) could
								// still race to the same value, so the INSERT itself retries forward on
								// a primary-key collision instead of trusting the precomputed number.
								$sqmaxfileHeaderChk = "SELECT ISNULL(MAX(seqn), 0) AS maxseqn FROM (
									SELECT File_Seqn AS seqn FROM dbo.Template_Log_Status WHERE Doc_Type='PRB' AND Tmp_File_Name='". $_POST['filename'] ."'
									UNION ALL
									SELECT File_Seqn AS seqn FROM dbo.Template_Log_Error WHERE Doc_Type='PRB' AND Tmp_File_Name='". $_POST['filename'] ."'
								) AS combinedseqn";
								$resmaxfileHeaderChk = runSQL_srv_amecs($sqmaxfileHeaderChk);
								$rowmaxfileHeaderChk = $resmaxfileHeaderChk->fetch(PDO::FETCH_ASSOC);
								$fileseqnHeaderChk = $rowmaxfileHeaderChk['maxseqn'] + 1;
								// Record this attempt in Template_Log_Status so a re-upload of the same
								// filename computes a fresh File_Seqn next time, instead of recomputing
								// this same one and colliding with the rows just inserted below.
								for($fileseqnRetryChk = 0; $fileseqnRetryChk < 20; $fileseqnRetryChk++){
									try{
										$sqllogstHeaderChk = "INSERT INTO dbo.Template_Log_Status VALUES ('PRB', '".$_POST['filename']."', 'Summary', $fileseqnHeaderChk, 'DOC', GETDATE(), ".(count($rowsi) - 1).", ".count($templateMismatch).", 'F', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE())";
										runSQL_srv_amecs($sqllogstHeaderChk);
										break;
									}catch(Exception $eSeqRetry){
										if(strpos($eSeqRetry->getMessage(), 'PRIMARY KEY') !== false){
											$fileseqnHeaderChk++;
											continue;
										}
										throw $eSeqRetry;
									}
								}
								$detailListHeaderChk = array();
								foreach($templateMismatch as $mismatchItem){
									$mismatchMsg = $mismatchItem['msg'];
									$mismatchMsgEsc = str_replace("'", "''", $mismatchMsg);
									$sqllogerrHeaderChk = "INSERT INTO dbo.Template_Log_Error VALUES ('PRB', '".$_POST['filename']."', $fileseqnHeaderChk, 'Summary', 1, '".$mismatchItem['cell']."', GETDATE(), '-', 'DOC', 'PRB', '-', '".$mismatchMsgEsc."', 'H', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE())";
									runSQL_srv_amecs($sqllogerrHeaderChk);
									$detailListHeaderChk[] = array(
										'folder' => '-',
										'type' => 'Header',
										'group' => '-',
										'file' => '-',
										'status' => 'Gagal',
										'error' => $mismatchMsg
									);
								}
								$arr_content['percent'] = 100;
								$arr_content['message'] = "Urutan kolom tidak tepat<br>";
								$arr_content['summary'] = array(
									'total_folder' => count($rowsi) - 1,
									'total_processed' => 0,
									'total_skipped' => 0,
									'total_error_folder' => count($rowsi) - 1,
									'total_file_success' => 0,
									'total_file_failed' => 0,
									'folders' => array(array(
										'folder' => '-',
										'status' => 'Gagal',
										'file_success' => 0,
										'file_failed' => 0,
										'error' => 'Urutan kolom tidak tepat'
									)),
									'details' => $detailListHeaderChk
								);
								file_put_contents("uploads/" . $prfile . ".txt", json_encode($arr_content));
								$conn_sql_amecs_trans->rollBack();
								dbclose_sql_amecs_trans();
								$reader->close();
								echo $log;
								exit;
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
									// Columns 9 (Tanggal Terbit) and 10 (Tanggal Berakhir) are meant to hold
									// dates and are handled by their own dedicated logic further down (which
									// needs the raw DateTime object, or the raw text if the user typed the
									// date instead); columns 11+ already validate an unexpected DateTime
									// themselves with their own error message. Columns before 9 have no such
									// handling, so a DateTime object leaking in there (Excel auto-formatting,
									// misaligned columns, etc.) is concatenated into a SQL string as-is
									// further down and throws "Object of class DateTime could not be
									// converted to string" - convert it to plain text here first.
									if (($data[$i][$y] instanceof DateTime) AND ($y < 9)){
										$data[$i][$y] = $data[$i][$y]->format('Y-m-d H:i:s');
									}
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
											$sdet = "'" . $docgroupcode ."', 1, '$userEC', '$userPC', '$userCC', ";
											$errordef[$idfolder]['errordpdetail'] = 0;
										}else{
											$ss = "'-', ";
											$docgroupname = '-';
											$newdocgroupname = '-';
											$sdet = "'-', 1, '$userEC', '$userPC', '$userCC', ";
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
									}else if($y == 7){//Remarks - Column G
										$remarks = $data[$i][$y];
										$ss = "";
										$sdet = "";
									}else if($y == 8){//Diterbitkan Oleh - Column H
										$ss = "";
										$ss8 = "'". $data[$i][$y] ."', ";
										$sdet = "";
									}else if($y == 9){//Tanggal Terbit - Column I
										$errordef[$idfolder]['errordate'] = 0;
										if ($i >= 2 AND $data[$i][$y] instanceof DateTime){
											$ss = "'". $data[$i][$y]->format('Y-m-d H:i:s') ."', ". $ss8;
											$sdet = "'". $data[$i][$y]->format('Y-m-d H:i:s') ."', ";
										}else{
											$parsedDate = ($i >= 2) ? permitBP_parseDateText($data[$i][$y]) : false;
											if($parsedDate instanceof DateTime){
												$ss = "'". $parsedDate->format('Y-m-d H:i:s') ."', ". $ss8;
												$sdet = "'". $parsedDate->format('Y-m-d H:i:s') ."', ";
											}else if($parsedDate === null){
												$ss = "NULL, ". $ss8;
												$sdet = "NULL, ";
											}else{
												$xx = $i + 1;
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
											}
										}
									}else if($y == 10){//Tanggal Berakhir - Column J
										if ($i >= 2 AND $data[$i][$y] instanceof DateTime){
											$ss = "'". $data[$i][$y]->format('Y-m-d H:i:s') ."', ";
											$sdet = "'". $data[$i][$y]->format('Y-m-d H:i:s') ."', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ";
										}else if ($i >= 2){
											$parsedDate = permitBP_parseDateText($data[$i][$y]);
											if($parsedDate instanceof DateTime){
												$ss = "'". $parsedDate->format('Y-m-d H:i:s') ."', ";
												$sdet = "'". $parsedDate->format('Y-m-d H:i:s') ."', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ";
											}else if($parsedDate === null){
												// Valid/blank Tanggal Berakhir must not clear an error that
												// Tanggal Terbit (Y=9) already recorded on the shared 'errordate' flag.
												$ss = " NULL, ";
												$sdet = "NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ";
											}else{
												$xx = $i + 1;
												if(isset($arrfolder[$idfolder]['logcell'])){
													$arrfolder[$idfolder]['logcell'] .= 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y) . $xx .' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
												}else{
													$arrfolder[$idfolder]['logcell'] = 'Kolom '. $coldescdt[$y] .' - Cell '. numToB26($y) . $xx .' adalah text, seharusnya format tanggal sesuai ketentuan.<br>';
												}
												$ss = "NULL, ";
												$sdet = "NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ";
												$errordate++;
												$errordef[$idfolder]['errordate'] = 1;
												$errordef[$idfolder]['cellnumdate'] = numToB26($y).($i);
												$numerror++;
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
												if($y == 11){ //PT - Column K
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
												}else if($y == 12){ //Proyek - Column L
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
												}else if($y == 13){//Provinsi - Column M
													$ss = "'". $data[$i][$y] ."',";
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
												}else if($y == 14){//Kota/Kabupaten - Column N
													$ss = "'". $data[$i][$y] ."', ";
													$sdet = "";
												}else if($y == 15){//Nama Kota/Kabupaten - Column O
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
												}else if($y == 16){ //Dokumen Original - Column P
													$ss = "";
													if($data[$i][$y] == 'Y'){
														$origdoc = 'OR';
													}else{
														$origdoc = 'CP';
													}
													$origdoc = "'". $origdoc ."', ";
												}else if($y == 17){ //Link Address - Column Q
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
														$targetDir2 = $doc_folder .'/'. $tempFolderName;
														if(!is_dir($targetDir2)) @mkdir($targetDir2, 0755, true);
														$fileContent = $targetDir = $doc_folder .'/'. $tempFolderName .'/'. $newDir .'/';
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
											if($y == 11){ //PT - Column K
												$errorPT++;
												$numerror++;
												$errordef[$idfolder]['errorPT'] = 1;
												$errordef[$idfolder]['cellnumPT'] = numToB26($y).($i);													
												$kodePT = '-';
												$ss = "'-', ";
												$sdet = "";
											}else if($y == 12){ //Proyek - Column L
												$ss = "'-', ";
												$errordef[$idfolder]['errorPC'] = 0;
												$t2 = "'-', ";
												$sdet = "";
											}else if($y == 13){ //Provinsi - Column M
												$errorprovince++;
												$numerror++;
												$errordef[$idfolder]['errorprovince'] = 1;
												$errordef[$idfolder]['cellnumprovince'] = numToB26($y).($i);
												$ss = "'-', ";
												$sdet = "";
											}else if($y == 14){ //Kota/Kabupaten - Column N
												$ss = "'-', ";
												$sdet = "";
											}else if($y == 15){ //Nama Kota/Kabupaten - Column O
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
								$rescheckheader = runSQL_srv_amecs_trans($sqlcheckheader);
								$rowcheckheader = $rescheckheader->fetch( PDO::FETCH_ASSOC );
								if($rowcheckheader['jum'] == 0){
									try{
										// echo "kesini berhasil";
// echo"<br/>". $sql ."<br/>";
										runSQL_srv_amecs_trans($sql); //INSERT Template_Upload_Header
									}catch(Exception $e) {
										array_push($skippedfolder, $idfolder);
										$errordef[$idfolder]['errorheader'] = 'Template_Upload_Header insert failed for '.$idfolder.': '.$e->getMessage();
										file_put_contents("uploads/header_error.txt", "[PermitBP] ".$errordef[$idfolder]['errorheader']."\nSQL: ".$sql."\n", FILE_APPEND | LOCK_EX);
										$numerror++;
									}
									$sqlcheckdetailbrdg = "SELECT COUNT(*) AS jum FROM dbo.Template_Upload_Detail_Bridge WHERE Doc_Type='PRB' AND Tmp_Folder='". $idfolder ."'";
									$sqlcheckdetailbrdg .= " AND Flow_Type='DOC' AND DP_Group_Code='TDC' AND DP_Detail_Code='". $docgroupcode ."' AND Tmp_Col_Varchar1='". $docgroupname ."'";
									$rescheckdetailbrdg = runSQL_srv_amecs_trans($sqlcheckdetailbrdg);
									$rowcheckdetailbrdg = $rescheckdetailbrdg->fetch( PDO::FETCH_ASSOC );
									if($rowcheckdetailbrdg['jum'] == 0){
										try{
// echo"<br/>". $sqldet ."<br/>";
									runSQL_srv_amecs_trans($sqldet); //INSERT Template_Upload_Detail_Bridge
										}catch(Exception $e) {
											array_push($skippedfolder, $idfolder);
											$errordef[$idfolder]['errordetailbrdg'] = 'Template_Upload_Detail_Bridge insert failed for '.$idfolder.': '.$e->getMessage();
											file_put_contents("uploads/detailbridge_error.txt", "[PermitBP] ".$errordef[$idfolder]['errordetailbrdg']."\nSQL: ".$sqldet."\n", FILE_APPEND | LOCK_EX);
											$numerror++;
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
								// Jangan izinkan 100 di sini - kalau boleh, polling di browser langsung
								// berhenti sebelum tahap promosi ke Trx_Land_Header/Detail/Attach dan
								// pembuatan ringkasan Berhasil/Gagal selesai, jadi error-table selalu kosong.
								$arr_content['percent'] = 99;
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
				// Jangan izinkan 100 di sini - proses promosi ke Trx_Land_Header/Detail/Attach dan
				// pembuatan ringkasan Berhasil/Gagal belum selesai, baru mau dimulai di bawah ini.
				$arr_content['percent'] = 99;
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
				traceStep("before sqlcntheader");
				$rescntheader = runSQL_srv_amecs_trans($sqlcntheader);
				$rowcntheader = $rescntheader->fetch( PDO::FETCH_ASSOC );
				traceStep("before first sqltmpheaders");
				$restmpheader = runSQL_srv_amecs_trans($sqltmpheaders);
				$rowcheckheader = $restmpheader->fetch( PDO::FETCH_ASSOC );
				$jm = $rowcntheader['jumtmpheader'];
				traceStep("before second sqltmpheaders");
				$restmpheader = runSQL_srv_amecs_trans($sqltmpheaders);
				$itemp = 0;
				// echo"<br/>". $sqlcntheader ."<br/>";
				// echo"<br/>". $sqltmpheaders ."<br/>";die;
				WHILE($rowtmpheader = $restmpheader->fetch( PDO::FETCH_ASSOC )){
					$i = 1;
					$itemp++;
					$pct = intval(($i) / $jm * 100);
					traceStep("outer loop folder=".$rowtmpheader['Tmp_Folder']." - before sqlchecklandheader");
					$sqlchecklandheader = "SELECT COUNT(*) AS jumlandheader FROM dbo.Trx_Land_Header WHERE Doc_Type='PRB' AND Land_Folder='". $rowtmpheader['Tmp_Folder'] ."' AND Land_CC_Owner='". $user_cc ."'";
// echo"<br/>". $sqlchecklandheader ."<br/>";
					$reschecklandheader = runSQL_srv_amecs_trans($sqlchecklandheader);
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
							runSQL_srv_amecs_trans($sqlinsdacoll); //INSERT Trx_DA_Collection_Doc
						}catch(Exception $e) {
							file_put_contents("uploads/dacoll_error.txt", "[PermitBP] Trx_DA_Collection_Doc insert failed for ".$rowtmpheader['Tmp_Folder'].": ".$e->getMessage()."\n", FILE_APPEND | LOCK_EX);
						}
						try{
// echo"<br/>". $sqlinslandheader ."<br/>";
							runSQL_srv_amecs_trans($sqlinslandheader); //INSERT Trx_Land_Header
						}catch(Exception $e) {
							array_push($skippedfolder, $rowtmpheader['Tmp_Folder']);
							$errordef[$rowtmpheader['Tmp_Folder']]['errorheader'] = 'Error : '. $e->getMessage() ." -- QRY = ". $sqlinslandheader;
							file_put_contents("uploads/landheader_error.txt", "[PermitBP] ".$errordef[$rowtmpheader['Tmp_Folder']]['errorheader']."\n", FILE_APPEND | LOCK_EX);
							$numerror++;
						}
						traceStep("folder=".$rowtmpheader['Tmp_Folder']." - before sqltmpbridge select");
						$sqltmpbridge = "SELECT * FROM dbo.Template_Upload_Detail_Bridge WHERE Doc_Type='PRB' AND Tmp_Folder='". $rowtmpheader['Tmp_Folder'] ."' AND Tmp_Upload_Flag='N'";
						$restmpbridge = runSQL_srv_amecs_trans($sqltmpbridge);
						WHILE($rowtmpbridge = $restmpbridge->fetch( PDO::FETCH_ASSOC )){
							traceStep("folder=".$rowtmpheader['Tmp_Folder']." - before sqlupddetailbridge update");
							$sqlupddetailbridge = "UPDATE dbo.Template_Upload_Detail_Bridge SET Tmp_Upload_Flag='Y' WHERE Tmp_Folder='". $rowtmpbridge['Tmp_Folder'] ."' and Tmp_Upload_Flag='N'";
//echo"<br/>". $sqlupddetailbridge ."<br/>";
							runSQL_srv_amecs_trans($sqlupddetailbridge); //UPDATE Template_Upload_Detail_Bridge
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
							traceStep("folder=".$rowtmpheader['Tmp_Folder']." - before sqlcheckdetail");
							$sqlcheckdetail = "SELECT COUNT(*) AS jum FROM dbo.Template_Upload_Detail WHERE Doc_Type='PRB' AND Tmp_Folder='". $rowtmpbridge['Tmp_Folder'] ."'";
							$sqlcheckdetail .= " AND Flow_Type='DOC' AND DP_Group_Code='". $rowtmpbridge['DP_Group_Code'] ."' AND DP_Detail_Code='". $rowtmpbridge['DP_Detail_Code'] ."'";
							$rescheckdetail = runSQL_srv_amecs_trans($sqlcheckdetail);
							$rowcheckdetail = $rescheckdetail->fetch( PDO::FETCH_ASSOC );
							traceStep("folder=".$rowtmpheader['Tmp_Folder']." - before sqldpcol");
							$sqldpcol = "SELECT * FROM ST_DP_Column WHERE Doc_Type='PRB' AND DP_Group_Code='". $rowtmpbridge['DP_Group_Code'] ."' AND DP_Detail_Code='". $rowtmpbridge['DP_Detail_Code'] ."'";
//echo"<br/>". $sqldpcol ."<br/>";
							$resdpcol = runSQL_srv_amecs_trans($sqldpcol); //INSERT Template_Upload_Detail
							if($rowcheckdetail['jum'] == 0){
								$seq = 1;
								try{
//echo"<br/>". $sqlinstmpdetail ."<br/>";
									runSQL_srv_amecs_trans($sqlinstmpdetail); //INSERT Template_Upload_Detail
								}catch(Exception $e) {
									file_put_contents("uploads/tmpdetail_error.txt", "[PermitBP] Template_Upload_Detail insert failed for ".$rowtmpbridge['Tmp_Folder'].": ".$e->getMessage()."\n", FILE_APPEND | LOCK_EX);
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
										runSQL_srv_amecs_trans($sqlinslanddet); //INSERT Trx_Land_Detail
									}catch(Exception $e) {
										file_put_contents("uploads/landdetail_error.txt", "[PermitBP] Trx_Land_Detail insert failed for ".$rowtmpbridge['Tmp_Folder'].": ".$e->getMessage()."\n", FILE_APPEND | LOCK_EX);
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
									$srcpath  = $doc_folder . $dir_sep . $tempFolderName .  $dir_sep . $rowtmpbridge['Tmp_Folder'];
									$filepath1= $doc_folder;
									$filepath2= $doc_folder . $dir_sep . $filesFolderName;
									$filepath = $doc_folder . $dir_sep . $filesFolderName . $dir_sep . 'PRB' . $dir_sep . $rowtmpbridge['Tmp_Folder'];
									$filepathx= '\\'. $topFolderName .'\\'. $filesFolderName . '\\PRB\\' . $rowtmpbridge['Tmp_Folder'].'\\';
									$file_src = $srcpath . $dir_sep . $filename .".". $fileext;
									$file_des = $filepath . $dir_sep . $filename .".". $fileext;
									if(!is_dir($filepath1)) @mkdir($filepath1, 0755, true);
									if(!is_dir($filepath2)) @mkdir($filepath2, 0755, true);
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
								traceStep("folder=".$rowtmpheader['Tmp_Folder']." - before file copy, src=".$file_src);
								if(file_exists($file_src)){
									if(!is_dir($filepath)) @mkdir($filepath, 0755, true);
									if(copy($file_src, $file_des)){
										$filesWrittenThisRun[] = $file_des;
									}
								}
								traceStep("folder=".$rowtmpheader['Tmp_Folder']." - after file copy, before sqlinslandatt");
								$sqlinslandatt = "INSERT INTO dbo.Trx_Land_Attach VALUES ('PRB', '". $rowtmpbridge['Tmp_Folder'] ."', '$userEC', '$userPC', '$userCC', '$userCC_Class', '". $rowtmpbridge['DP_Group_Code'] ."', '";
								$sqlinslandatt .= $rowtmpbridge['DP_Detail_Code'] ."', ". $seq .", '". $colname ."', 1, '". $ndcgrp ."', '-', '";
								$sqlinslandatt .= $filepathx ."', '". $filename ."', '". $fileext ."', ";
								$sqlinslandatt .= "'A', '$user_cc', GETDATE(), '$user_cc', GETDATE());";
								try{
//echo"<br/>". $sqlinslandatt ."<br/>";
									runSQL_srv_amecs_trans($sqlinslandatt); //INSERT Trx_Land_Attach
								}catch(Exception $e) {
									file_put_contents("uploads/landattach_error.txt", "[PermitBP] Trx_Land_Attach insert failed for ".$rowtmpbridge['Tmp_Folder'].": ".$e->getMessage()."\n", FILE_APPEND | LOCK_EX);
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
				// Jangan izinkan 100 di sini juga - ringkasan Berhasil/Gagal dibuat di bawah,
				// setelah blok "cleaning temp upload" ini, terlepas dari cabang mana yang dieksekusi.
				$arr_content['percent'] = 99;
				$arr_content['message'] = "Processing Data Permit-BP-4... done with error";
				file_put_contents("uploads/". $prfile .".txt", json_encode($arr_content));
			}
			$numrows=count($arrfolder);
			// Staging-table cleanup (Template_Upload_Header/Detail/Detail_Bridge) used to run
			// here via the autocommit connection while $conn_sql_amecs_trans still held an open,
			// uncommitted transaction on these same rows - a second connection deleting rows the
			// first hadn't committed yet blocked until the 120s query timeout, surfacing as
			// SQLSTATE[08S01] TCP Provider Timeout (confirmed via promo_trace.txt: exactly 120s
			// between "before sqldelbridge/detail/header" and the caught timeout). Moved to run
			// after commit/rollBack below instead - see there.
			traceStep("promotion loop finished - before final sqmaxfile/log write");
			// Use the autocommit connection (not the transactional one) for status/error
			// logging - otherwise these rows get wiped out by the rollBack() below on
			// exactly the runs that have errors, which is the only time they matter.
			// File_Seqn derived from MAX() across both log tables, with the insert itself
			// retrying forward on a primary-key collision - see the header-check block
			// above for why a plain COUNT() isn't safe here.
			$sqmaxfile = "SELECT ISNULL(MAX(seqn), 0) AS maxseqn FROM (
				SELECT File_Seqn AS seqn FROM dbo.Template_Log_Status WHERE Doc_Type='PRB' AND Tmp_File_Name='". $_POST['filename'] ."'
				UNION ALL
				SELECT File_Seqn AS seqn FROM dbo.Template_Log_Error WHERE Doc_Type='PRB' AND Tmp_File_Name='". $_POST['filename'] ."'
			) AS combinedseqn";
			$resmaxfile = runSQL_srv_amecs($sqmaxfile);
			$rowmaxfile = $resmaxfile->fetch( PDO::FETCH_ASSOC );
			$fileseqn = $rowmaxfile['maxseqn'] + 1;
			if($numerror > 0){
				$stupl = 'F';
			}else{
				$stupl = 'C';
			}
			for($fileseqnRetry = 0; $fileseqnRetry < 20; $fileseqnRetry++){
				try{
					$sqllogst = "INSERT INTO dbo.Template_Log_Status VALUES ('PRB', '". $_POST['filename'] ."', 'Summary', $fileseqn, 'DOC', GETDATE(), $numrows, $numerror, '$stupl', 'A', '$user_cc', GETDATE(), '$user_cc', GETDATE())";
					runSQL_srv_amecs($sqllogst);
					break;
				}catch(Exception $eSeqRetry){
					if(strpos($eSeqRetry->getMessage(), 'PRIMARY KEY') !== false){
						$fileseqn++;
						continue;
					}
					throw $eSeqRetry;
				}
			}

			foreach(array_keys($arrfolder) as $idfolder){
				foreach(array_keys($errordef[$idfolder]) as $errornya){
					if((strpos($errornya, 'error') !== false)&&($errordef[$idfolder][$errornya] > 0)){
						$varcell = str_replace('error', 'cellnum', $errornya);
						$cellnum = isset($errordef[$idfolder][$varcell]) ? $errordef[$idfolder][$varcell] : '';
						$rownum = filter_var($cellnum, FILTER_SANITIZE_NUMBER_INT);
						$errordesc = isset($msg[$errornya]) ? $msg[$errornya] : $errordef[$idfolder][$errornya];
						$errordesc = str_replace("'", "''", $errordesc);
						$doctype = isset($errordef[$idfolder]['doctype']) ? $errordef[$idfolder]['doctype'] : '-';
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

			// Bangun ringkasan per folder (status Berhasil/Gagal) untuk error-table di halaman upload,
			// mengikuti pola yang sama dengan upfiletanah_v2.php.
			$folderDetail = array();
			foreach($listfolder as $idfolder){
				if($idfolder == ''){
					continue;
				}
				$isSkipped = in_array($idfolder, $skippedfolder, true);
				$errorMsgs = array();
				if(isset($errordef[$idfolder]) && is_array($errordef[$idfolder])){
					foreach($errordef[$idfolder] as $errkey => $errval){
						if($errval === '' || $errval === 0 || $errval === null || $errval === false){
							continue;
						}
						if($errkey == 'doctype'){
							continue;
						}
						$msgtext = is_string($errval) ? $errval : (isset($msg[$errkey]) ? $msg[$errkey] : '');
						if($msgtext !== ''){
							$errorMsgs[] = $msgtext;
						}
					}
				}
				$errorMsgs = array_values(array_unique($errorMsgs));
				$folderDetail[] = array(
					'folder' => $idfolder,
					'status' => ($isSkipped || !empty($errorMsgs)) ? 'Gagal' : 'Berhasil',
					'file_success' => ($isSkipped || !empty($errorMsgs)) ? 0 : 1,
					'file_failed' => ($isSkipped || !empty($errorMsgs)) ? 1 : 0,
					'error' => implode('; ', $errorMsgs)
				);
			}
			$detailList = array();
			foreach($folderDetail as $fd){
				$detailList[] = array(
					'folder' => $fd['folder'],
					'type' => 'Dokumen',
					'group' => isset($errordef[$fd['folder']]['doctype']) ? $errordef[$fd['folder']]['doctype'] : '-',
					'file' => '-',
					'status' => $fd['status'],
					'error' => $fd['error']
				);
			}
			$totalErrorFolder = 0;
			foreach($folderDetail as $fd){
				if($fd['status'] == 'Gagal'){
					$totalErrorFolder++;
				}
			}

			$arr_content['percent'] = 100;
			$arr_content['summary'] = array(
				'total_folder' => count($listfolder),
				'total_processed' => $proc,
				'total_skipped' => $cntskip,
				'total_error_folder' => $totalErrorFolder,
				'total_file_success' => $proc,
				'total_file_failed' => $cntskip,
				'folders' => $folderDetail,
				'details' => $detailList
			);

			// Catatan: jangan tambahkan count($skippedfolder) di sini. Folder yang di-skip karena
			// 'errordup' (sudah pernah berhasil diupload sebelumnya) itu bukan kegagalan batch -
			// folder itu sendiri akan tetap tampil Gagal di ringkasan, tapi folder LAIN yang
			// berhasil di run yang sama tidak boleh ikut di-rollback jadi Gagal semua.
			$totalErrors = $numerror;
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
					$fdRollback['status'] = 'Gagal';
					if($fdRollback['error'] === ''){
						$fdRollback['error'] = 'Dibatalkan (rollback) - ada error pada file ini';
					}
				}
				unset($fdRollback);
				foreach($detailList as &$dlRollback){
					$dlRollback['status'] = 'Gagal';
					if(empty($dlRollback['error'])){
						$dlRollback['error'] = 'Dibatalkan (rollback) - ada error pada file ini';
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
				$arr_content['message'] = "Upload berhasil diproses.<br>";
			}

			// Cleaning temp upload - deferred until after the commit/rollBack (and dbclose)
			// above, so this runs once $conn_sql_amecs_trans no longer holds locks on these rows.
			// Safe unconditionally: if we rolled back, the rows were already undone by the
			// rollback and these DELETEs are no-ops.
			foreach(array_keys($arrfolder) as $idfolder){
				if($idfolder<>""){
					traceStep("cleanup folder=".$idfolder." - before sqldelbridge/detail/header");
					$sqldelbridge = "DELETE FROM dbo.Template_Upload_Detail_Bridge WHERE Doc_Type='PRB' AND Tmp_File_Name='$xlsfile' AND Tmp_Folder='$idfolder'";
					$sqldeldetail = "DELETE FROM dbo.Template_Upload_Detail WHERE Doc_Type='PRB' AND Tmp_Folder='$idfolder'";
					$sqldelheader = "DELETE FROM dbo.Template_Upload_Header WHERE Doc_Type='PRB' AND Tmp_File_Name='$xlsfile' AND Tmp_Folder='$idfolder'";
					runSQL_srv_amecs($sqldelbridge); //DELETE
					runSQL_srv_amecs($sqldeldetail); //DELETE
					runSQL_srv_amecs($sqldelheader); //DELETE
					if($dir_sep=="/"){
						$dirp = $doc_folder . $dir_sep . $tempFolderName . $dir_sep . $idfolder . $dir_sep;						
					}else{
						$dir_sep = "\\";
						$dirp = $doc_folder . $dir_sep . $tempFolderName . $dir_sep . $idfolder . $dir_sep;
					}
					if(is_dir($dirp)){
						closedir(opendir($dirp));
						rrmdir($dirp);
					}
				}
			}
			traceStep("cleanup finished");

			file_put_contents("uploads/" . $prfile . ".txt", json_encode($arr_content));
		}else{
			$arr_content['percent'] = 100;
			$arr_content['message'] = "Error, file yang diupload bukan template Data Permit-BP-5<br>";
			file_put_contents("uploads/". $prfile .".txt", json_encode($arr_content));
			$conn_sql_amecs_trans->rollBack();
			dbclose_sql_amecs_trans();
		}
		$reader->close();
		echo $log;
		}
		catch(Throwable $e){
			traceStep("CAUGHT: ".$e->getMessage());
			// rollBack() itself talks to the DB - if the original error was a dead/stalled
			// connection (e.g. the TCP timeout this same catch is meant to report), calling
			// rollBack() here can throw a second time. Swallow that instead of letting it
			// escape uncaught, which would skip the file_put_contents below entirely and
			// leave the frontend polling a stale progress file forever (looks like an
			// endless spinner instead of the actual error).
			try{
				if($conn_sql_amecs_trans->inTransaction()){
					$conn_sql_amecs_trans->rollBack();
				}
			}catch(Throwable $eRollback){}
			dbclose_sql_amecs_trans();
			foreach($filesWrittenThisRun as $fw){
				@unlink($fw);
			}
			foreach(array_unique(array_map('dirname', $filesWrittenThisRun)) as $emptyDirCandidate){
				@rmdir($emptyDirCandidate);
			}
			$arr_content['percent'] = 100;
			$arr_content['message'] = "Upload dibatalkan, terjadi error tak terduga - semua perubahan telah di-rollback: ".$e->getMessage()."<br>";
			file_put_contents("uploads/" . $prfile . ".txt", json_encode($arr_content));
			echo $log;
		}
	}
	if(isset($_POST['action'])){
		$path = "uploads/".$_POST['filedelete'];
		unlink($path);
		echo "deleted";
	}
?>