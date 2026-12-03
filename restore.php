<?php
/**
 * Restore deleted data (Sts_Record 'X' -> 'A') AND move the attachment files back from
 *   \DA\DELETED_FILE\{CC}\{DocType}\{Folder}\   to   \DA\{CC}\{DocType}\{Folder}\
 * (the counterpart of the delete in core.php / moveAttachToDeleted()).
 *
 * Same calling convention as core.php (GET or POST):
 *   savedata = restoredatatanah      param = Land_Folder                    (TNH, whole ID folder)
 *              restoredatatanahall   param = array of Land_Folder           (TNH, selected folders)
 *              restoredatadptanah    param = Folder;DP_Group;DP_Detail;Seqn (TNH, one detail)
 *              restorepermitbp       param = Land_Folder                    (PRB, whole ID folder)
 *              restorepermitbpall    param = array of Land_Folder           (PRB, selected folders)
 * Only rows that are 'X' are touched ('Z' = permanently deleted stays as is).
 */
include "assets/func.php";
session_start();
header('Content-Type: text/plain; charset=utf-8');

if(empty($_SESSION['userid'])){
	http_response_code(403);
	exit("Sesi berakhir, silakan login ulang.");
}
$user=str_replace("'","''",(string)$_SESSION['userid']);
$action=isset($_POST['savedata']) ? $_POST['savedata'] : (isset($_GET['savedata']) ? $_GET['savedata'] : '');
$param=isset($_POST['param']) ? $_POST['param'] : (isset($_GET['param']) ? $_GET['param'] : '');

function okCode($v){
	return is_string($v) && preg_match('/^[A-Za-z0-9._\-]{1,60}$/',$v)===1;
}

/** Attachment root (same source the app uses to serve files). */
function attachRoot(){
	global $app_name;
	$cfg=runSQL_srv_amecs("SELECT File_Path FROM [DILD_MASTER].[dbo].[ST_General_Config] WHERE (App_Code = '$app_name')")->fetch(PDO::FETCH_ASSOC);
	return rtrim(str_replace('/','\\',(string)$cfg['File_Path']),'\\');
}

/**
 * Moves the files of the deleted ('X') attachments of a record back from DELETED_FILE.
 * Must be called BEFORE the attach rows are set back to 'A'. $extraWhere narrows the rows
 * (it is built from validated values only). Returns the number of files that could NOT be restored.
 */
function restoreAttachFromDeleted($docType,$folder,$extraWhere=""){
	$failed=0;
	$root=attachRoot();
	if($root===''){
		error_log("restoreAttachFromDeleted: attachment root not found in ST_General_Config");
		return 1;
	}
	$res=runSQL_srv_amecs("select File_Path,Attach_File_Name,File_Ext from Trx_Land_Attach where Doc_Type='$docType' and Land_Folder='$folder' and Sts_Record='X' ".$extraWhere);
	while($row=$res->fetch(PDO::FETCH_ASSOC)){
		$rel='\\'.trim(str_replace('/','\\', (string)$row['File_Path']),'\\');
		if(stripos($rel.'\\','\\DA\\')!==0 || stripos($rel.'\\','\\DA\\DELETED_FILE\\')===0){
			error_log("restoreAttachFromDeleted: unexpected File_Path '".$row['File_Path']."' ($docType $folder)");
			$failed++;
			continue;
		}
		$origDir=$root.$rel;
		$delDir=$root.'\\DA\\DELETED_FILE\\'.substr($rel,4);
		$ext=($row['File_Ext']!=='' && $row['File_Ext']!==null) ? '.'.$row['File_Ext'] : '';
		$names=array_unique(array($row['Attach_File_Name'].$ext, str_replace('/','-', (string)$row['Attach_File_Name']).$ext));

		// 1) exact name in DELETED_FILE, 2) name_N.ext (delete renamed it because of a duplicate) -> take the highest N
		$found='';
		foreach($names as $cand){
			if(is_file($delDir.'\\'.$cand)){ $found=$cand; break; }
		}
		if($found==='' && is_dir($delDir)){
			foreach($names as $cand){
				$pi=pathinfo($cand);
				$re='/^'.preg_quote($pi['filename'],'/').'_(\d+)'.(isset($pi['extension']) ? '\.'.preg_quote($pi['extension'],'/') : '').'$/i';
				$best=-1;
				foreach(scandir($delDir) as $fn){
					if(preg_match($re,$fn,$mm) && (int)$mm[1]>$best && is_file($delDir.'\\'.$fn)){ $best=(int)$mm[1]; $found=$fn; }
				}
				if($found!==''){ break; }
			}
		}
		if($found===''){
			// not in DELETED_FILE: fine when it is already back (or was never moved, e.g. deleted before this feature)
			$already=false;
			foreach($names as $cand){ if(is_file($origDir.'\\'.$cand)){ $already=true; break; } }
			if(!$already){
				error_log("restoreAttachFromDeleted: file not found in $delDir nor $origDir (".$row['Attach_File_Name'].$ext.")");
				$failed++;
			}
			continue;
		}
		// the stored name (without the _N duplicate suffix) is what the DB points to
		$destName=null;
		foreach($names as $cand){
			if($cand===$found || stripos($found,pathinfo($cand,PATHINFO_FILENAME).'_')===0){ $destName=$cand; break; }
		}
		if($destName===null){ $destName=$found; }
		if(!is_dir($origDir) && !@mkdir($origDir,0775,true) && !is_dir($origDir)){
			error_log("restoreAttachFromDeleted: cannot create folder $origDir");
			$failed++;
			continue;
		}
		if(file_exists($origDir.'\\'.$destName)){
			error_log("restoreAttachFromDeleted: $origDir\\$destName already exists, file left in $delDir\\$found");
			$failed++;
			continue;
		}
		$from=$delDir.'\\'.$found;
		$to=$origDir.'\\'.$destName;
		if(!@rename($from,$to)){
			if(@copy($from,$to)){
				@unlink($from);
			}
			else{
				error_log("restoreAttachFromDeleted: cannot move $from to $to");
				$failed++;
				continue;
			}
		}
		@rmdir($delDir); // only succeeds when the folder is empty now
	}
	return $failed;
}

/** Restores a whole TNH ID folder. Returns array(ok, filesFailed). */
function restoreTnhFolder($f,$user){
	$failed=0;
	$rescek=runSQL_srv_amecs("select Sts_Record from Trx_Land_Header where Doc_Type='TNH' and Land_Folder='$f'");
	$rowcek=$rescek->fetch(PDO::FETCH_ASSOC);
	if(!$rowcek){ return array(false,0); }
	if($rowcek["Sts_Record"]=='X'){
		// whole folder was deleted: bring back every deleted detail + attachment
		$failed+=restoreAttachFromDeleted('TNH',$f);
		runSQL_srv_amecs("update Trx_Land_Detail set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$f' and Sts_Record='X'");
		runSQL_srv_amecs("update Trx_Land_Attach set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$f' and Sts_Record='X'");
	}
	else{
		// folder itself is active: only its individually deleted details
		$resdetail=runSQL_srv_amecs("select DP_Group_Code,DP_Detail_Code,Detail_Seqn from Trx_Land_Detail where Doc_Type='TNH' and Land_Folder='$f' and Sts_Record='X'");
		$rows=$resdetail->fetchAll(PDO::FETCH_ASSOC);
		foreach($rows as $d){
			$w=" and DP_Group_Code='".$d['DP_Group_Code']."' and DP_Detail_Code='".$d['DP_Detail_Code']."' and Detail_Seqn=".(int)$d['Detail_Seqn'];
			$failed+=restoreAttachFromDeleted('TNH',$f,$w);
			runSQL_srv_amecs("update Trx_Land_Detail set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$f' and Sts_Record='X'".$w);
			runSQL_srv_amecs("update Trx_Land_Attach set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$f' and Sts_Record='X'".$w);
		}
	}
	$ok=(bool)runSQL_srv_amecs("update Trx_Land_Header set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$f'");
	if($ok){
		runSQL_srv_amecs("update Trx_DA_Collection_Doc set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Doc_Code='$f'");
	}
	return array($ok,$failed);
}

/** Restores a whole PRB (permit) ID folder. Returns array(ok, filesFailed). */
function restorePermitFolder($f,$user){
	$ok=(bool)runSQL_srv_amecs("update Trx_Land_Header set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Land_Folder='$f'");
	if(!$ok){ return array(false,0); }
	$failed=restoreAttachFromDeleted('PRB',$f);
	runSQL_srv_amecs("update Trx_Land_Detail set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Land_Folder='$f' and Sts_Record='X'");
	runSQL_srv_amecs("update Trx_Land_Attach set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Land_Folder='$f' and Sts_Record='X'");
	runSQL_srv_amecs("update Trx_DA_Collection_Doc set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Doc_Code='$f'");
	return array(true,$failed);
}

function restoreReply($ok,$filesfailed){
	if(!$ok){ return "Data gagal direstore!"; }
	$r="Data berhasil direstore!";
	if($filesfailed>0){ $r.=" ($filesfailed file gagal dikembalikan, cek error log)"; }
	return $r;
}

$response="Request tidak dikenal!";
switch($action){
	case "restoredatatanah":
		if(!okCode($param)){ $response="Parameter tidak valid!"; break; }
		list($ok,$ff)=restoreTnhFolder($param,$user);
		$response=restoreReply($ok,$ff);
		break;
	case "restoredatatanahall":
	case "restorepermitbpall":
		if(!is_array($param) || count($param)==0){ $response="Parameter tidak valid!"; break; }
		$errs=0; $ff=0;
		foreach($param as $idfolder){
			if(!okCode($idfolder)){ $errs++; continue; }
			list($ok,$f2)=($action=="restoredatatanahall") ? restoreTnhFolder($idfolder,$user) : restorePermitFolder($idfolder,$user);
			if(!$ok){ $errs++; }
			$ff+=$f2;
		}
		$response=restoreReply($errs<=0,$ff);
		break;
	case "restoredatadptanah":
		$prm=explode(";",(string)$param); // T.TH01.00730;BPS;006;2
		if(count($prm)!=4 || !okCode($prm[0]) || !okCode($prm[1]) || !okCode($prm[2]) || !ctype_digit($prm[3])){ $response="Parameter tidak valid!"; break; }
		$seqn=(int)$prm[3];
		$coldet=get_ColMainDetail_ColName('TNH',$prm[1],$prm[2]);
		$w=" and DP_Group_Code='$prm[1]' and DP_Detail_Code='$prm[2]' and Detail_Seqn=$seqn";
		$ok=(bool)runSQL_srv_amecs("update Trx_Land_Detail set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$prm[0]' and Sts_Record='X'".$w." and Col_Name1='".str_replace("'","''",(string)$coldet['Col_Name1'])."' and Col_Setup='".str_replace("'","''",(string)$coldet['Col_Setup'])."'");
		$ff=0;
		if($ok){
			$ff=restoreAttachFromDeleted('TNH',$prm[0],$w);
			runSQL_srv_amecs("update Trx_Land_Attach set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$prm[0]' and Sts_Record='X'".$w);
			runSQL_srv_amecs("update Trx_Land_Header set UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$prm[0]'");
		}
		$response=restoreReply($ok,$ff);
		break;
	case "restorefiles":
		// picked files from datarestorefile.php; key = DocType;Folder;Group;Detail;Seqn;AttachSeqn
		if(!is_array($param) || count($param)==0){ $response="Parameter tidak valid!"; break; }
		$okCount=0; $failCount=0; $reactivated=array();
		foreach($param as $key){
			$k=explode(";",(string)$key);
			if(count($k)!=6 || !in_array($k[0],array('TNH','PRB'),true) || !okCode($k[1]) || !okCode($k[2]) || !okCode($k[3]) || !ctype_digit($k[4]) || !ctype_digit($k[5])){
				$failCount++;
				continue;
			}
			list($dt,$fo,$gr,$de)=array($k[0],$k[1],$k[2],$k[3]);
			$sq=(int)$k[4]; $aq=(int)$k[5];
			$w=" and DP_Group_Code='$gr' and DP_Detail_Code='$de' and Detail_Seqn=$sq and Attach_Seqn=$aq";
			$chk=runSQL_srv_amecs("select count(*) from Trx_Land_Attach where Doc_Type='$dt' and Land_Folder='$fo' and Sts_Record='X'".$w)->fetchColumn();
			if((int)$chk==0){ $failCount++; continue; }
			// file first: the rows are only set back to 'A' when the file is back in its folder
			if(restoreAttachFromDeleted($dt,$fo,$w)>0){ $failCount++; continue; }
			runSQL_srv_amecs("update Trx_Land_Attach set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='$dt' and Land_Folder='$fo' and Sts_Record='X'".$w);
			runSQL_srv_amecs("update Trx_Land_Detail set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='$dt' and Land_Folder='$fo' and Sts_Record='X' and DP_Group_Code='$gr' and DP_Detail_Code='$de' and Detail_Seqn=$sq");
			// the folder must be active for the file to be reachable
			$hs=runSQL_srv_amecs("select Sts_Record from Trx_Land_Header where Doc_Type='$dt' and Land_Folder='$fo'")->fetchColumn();
			if($hs==='X'){
				runSQL_srv_amecs("update Trx_Land_Header set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='$dt' and Land_Folder='$fo'");
				runSQL_srv_amecs("update Trx_DA_Collection_Doc set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='$dt' and Doc_Code='$fo'");
				$reactivated[$dt.' '.$fo]=true;
			}
			else{
				runSQL_srv_amecs("update Trx_Land_Header set UU='$user',DTU=GETDATE() where Doc_Type='$dt' and Land_Folder='$fo'");
			}
			$okCount++;
		}
		$response="$okCount file berhasil direstore.";
		if(count($reactivated)>0){ $response.=" Folder diaktifkan kembali: ".implode(", ",array_keys($reactivated))."."; }
		if($failCount>0){ $response.=" $failCount file gagal (cek error log)."; }
		break;
	case "restorepermitbp":
		if(!okCode($param)){ $response="Parameter tidak valid!"; break; }
		list($ok,$ff)=restorePermitFolder($param,$user);
		$response=restoreReply($ok,$ff);
		break;
}
echo $response;
