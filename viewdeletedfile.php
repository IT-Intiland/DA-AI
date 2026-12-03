<?php
/**
 * Shows a deleted attachment (from datarestorefile.php) in the browser.
 *   viewdeletedfile.php?key=DocType;Folder;Group;Detail;Seqn;AttachSeqn
 * The file path is built from the DB record (never from user input): first DELETED_FILE,
 * then the original folder (files deleted before the move feature existed).
 */
include "assets/func.php";
session_start();
$logged=!empty($_SESSION['userid']);
session_write_close(); // don't keep the session locked while the file streams

function fail($code,$msg){
	http_response_code($code);
	header('Content-Type: text/plain; charset=utf-8');
	exit($msg);
}
function okCode($v){
	return is_string($v) && preg_match('/^[A-Za-z0-9._\-]{1,60}$/',$v)===1;
}

if(!$logged){ fail(403,"Sesi berakhir, silakan login ulang."); }
$k=explode(";",(string)(isset($_GET['key']) ? $_GET['key'] : ''));
if(count($k)!=6 || !in_array($k[0],array('TNH','PRB'),true) || !okCode($k[1]) || !okCode($k[2]) || !okCode($k[3]) || !ctype_digit($k[4]) || !ctype_digit($k[5])){
	fail(400,"Parameter tidak valid.");
}
list($dt,$fo,$gr,$de)=array($k[0],$k[1],$k[2],$k[3]);
$sq=(int)$k[4]; $aq=(int)$k[5];

$row=runSQL_srv_amecs("select File_Path,Attach_File_Name,File_Ext from Trx_Land_Attach where Doc_Type='$dt' and Land_Folder='$fo' and DP_Group_Code='$gr' and DP_Detail_Code='$de' and Detail_Seqn=$sq and Attach_Seqn=$aq and Sts_Record in ('X','A')")->fetch(PDO::FETCH_ASSOC);
if(!$row){ fail(404,"Data tidak ditemukan."); }

$cfg=runSQL_srv_amecs("SELECT File_Path FROM [DILD_MASTER].[dbo].[ST_General_Config] WHERE (App_Code = '$app_name')")->fetch(PDO::FETCH_ASSOC);
$root=rtrim(str_replace('/','\\',(string)$cfg['File_Path']),'\\');
$rel='\\'.trim(str_replace('/','\\',(string)$row['File_Path']),'\\');
if($root==='' || stripos($rel.'\\','\\DA\\')!==0 || stripos($rel.'\\','\\DA\\DELETED_FILE\\')===0 || strpos($rel,'..')!==false){
	fail(400,"Path file tidak valid.");
}
$ext=($row['File_Ext']!=='' && $row['File_Ext']!==null) ? '.'.$row['File_Ext'] : '';
$names=array_unique(array($row['Attach_File_Name'].$ext, str_replace('/','-', (string)$row['Attach_File_Name']).$ext));
$dirs=array($root.'\\DA\\DELETED_FILE\\'.substr($rel,4), $root.$rel);

$path='';
foreach($dirs as $d){
	foreach($names as $n){
		if(is_file($d.'\\'.$n)){ $path=$d.'\\'.$n; break 2; }
	}
}
if($path===''){ fail(404,"File tidak ditemukan."); }

$types=array('pdf'=>'application/pdf','jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','gif'=>'image/gif','bmp'=>'image/bmp','webp'=>'image/webp','txt'=>'text/plain; charset=utf-8');
$e=strtolower(pathinfo($path,PATHINFO_EXTENSION));
$inline=isset($types[$e]);
$mime=$inline ? $types[$e] : 'application/octet-stream';
$dlname=str_replace(array('"',"\r","\n"),'',basename($path));

header('Content-Type: '.$mime);
header('Content-Length: '.filesize($path));
header('Content-Disposition: '.($inline ? 'inline' : 'attachment').'; filename="'.$dlname.'"');
header('X-Content-Type-Options: nosniff');
readfile($path);
