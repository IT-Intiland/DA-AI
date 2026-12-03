<?php require_once __DIR__ . '/../env.php';
date_default_timezone_set("Asia/Bangkok");
use PHPMailer\PHPMailer\PHPMailer;
require 'vendor/autoload.php';
require 'dict.php';

global $conn_sql;

global $app_name,$doc_folder,$dir_sep;
$app_name='ZINT_AMECS';
/* $doc_folder="uploads";
$dir_sep="/"; */
// $doc_folder="P:\\\\ATTACHMENT\\DA";
$doc_folder="\\\\INT-APPS02\ATTACHMENT\DA";
$dir_sep="\\";

global $conn_sql_amecs_trans;

function sqlesc($v){
	if(is_array($v)){
		return array_map('sqlesc', $v);
	}
	return str_replace("'", "''", (string)$v);
}

function findReplaceBrace($string, $find, $replace){
    if (preg_match("/[a-zA-Z\_]+/", $find)) {
        return (string) preg_replace("/\{(\s+)?($find)(\s+)?\}/", $replace, $string);
    } else {
        throw new \Exception("Find statement must match regex pattern: /[a-zA-Z]+/");
    }
}

function debug_to_console($data, $context = 'Debug in Console') {

    // Buffering to solve problems frameworks, like header() in this and not a solid return.
    ob_start();

    $output  = 'console.info(\'' . $context . ':\');';
    $output .= 'console.log(' . json_encode($data) . ');';
    $output  = sprintf('<script>%s</script>', $output);

    echo $output;
}

function rrmdir(string $directory): bool{
	array_map(fn (string $file) => is_dir($file) ? rrmdir($file) : @unlink($file), glob($directory . '/' . '*'));
	return @rmdir($directory);
}

function xcopy($source, $dest, $permissions = 0755)
{
    $sourceHash = hashDirectory($source);
    // Check for symlinks
    if (is_link($source)) {
        return symlink(readlink($source), $dest);
    }

    // Simple copy for a file
    if (is_file($source)) {
        return copy($source, $dest);
    }

    // Make destination directory
    if (!is_dir($dest)) {
        mkdir($dest, $permissions);
    }

    // Loop through the folder
    $dir = dir($source);
    while (false !== $entry = $dir->read()) {
        // Skip pointers
        if ($entry == '.' || $entry == '..') {
            continue;
        }

        // Deep copy directories
        if($sourceHash != hashDirectory($source."/".$entry)){
             xcopy("$source/$entry", "$dest/$entry", $permissions);
        }
    }

    // Clean up
    $dir->close();
    return true;
}
function hashDirectory($directory){
    if (! is_dir($directory)){ return false; }

    $files = array();
    $dir = dir($directory);

    while (false !== ($file = $dir->read())){
        if ($file != '.' and $file != '..') {
            if (is_dir($directory . '/' . $file)) { $files[] = hashDirectory($directory . '/' . $file); }
            else { $files[] = md5_file($directory . '/' . $file); }
        }
    }

    $dir->close();

    return md5(implode('', $files));
}
	
function dbconnect_sql(){
	global $conn_sql;
	try {  
	   $conn_sql = new PDO( "sqlsrv:Server=" . env('DB_HOST') . ";Database=" . env('DB_MASTER_NAME'), env('DB_USER'), env('DB_PASS'));    
	   $conn_sql->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );  
	}  	  
	catch( PDOException $e ) {  
	   die( "Error connecting to SQL Server DILD_MASTER" );   
	}  
}

function dbclose_sql(){
	global $conn_sql;
	$conn_sql=null;
}

function runSQL_srv($rsql) {
	global $conn_sql;
	dbconnect_sql();	
	$req = $conn_sql->query( $rsql );
	return $req;
	dbclose_sql();
}

function get_DB_Config($appname){
	$sql = "select * from dbo.ST_General_Config where App_Code='$appname'";
	$rescf=runSQL_srv($sql);
	$rowcf=$rescf->fetch( PDO::FETCH_ASSOC );
	return $rowcf['App_DB_Name'];
}

function dbconnect_sql_amecs_trans(){
	global $conn_sql_amecs_trans;
	global $app_name;
	$DB_Name=get_DB_Config($app_name);
	try {  
	   //$conn_sql_amecs = new PDO( "sqlsrv:Server=" . env('DB_HOST') . ";Database=" . env('DB_NAME'), env('DB_USER'), env('DB_PASS')); 
	   $conn_sql_amecs_trans = new PDO( "sqlsrv:Server=" . env('DB_HOST') . ";Database=$DB_Name;LoginTimeout=15", env('DB_USER'), env('DB_PASS'));    
	   $conn_sql_amecs_trans->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );  
	   // Without this, a stalled/black-holed TCP session to INT-DB03 has no query-level
	   // bound and can hang for many minutes (governed by OS TCP retransmission timers)
	   // before finally surfacing as SQLSTATE[08S01] TCP Provider Timeout - this caps
	   // that wait so a hung request fails fast with a clear error instead of an endless spinner.
	   $conn_sql_amecs_trans->setAttribute( PDO::SQLSRV_ATTR_QUERY_TIMEOUT, 120 );
	}  	  
	catch( PDOException $e ) {  
	   die( "Error connecting to SQL Server Amecs" );   
	}  
}

function dbclose_sql_amecs_trans(){
	global $conn_sql_amecs_trans;
	$conn_sql_amecs_trans=null;
}

function dbconnect_sql_amecs(){
	global $conn_sql_amecs;
	global $app_name;
	$DB_Name=get_DB_Config($app_name);
	try {  
	   //$conn_sql_amecs = new PDO( "sqlsrv:Server=" . env('DB_HOST') . ";Database=" . env('DB_NAME'), env('DB_USER'), env('DB_PASS'));    
	   $conn_sql_amecs = new PDO( "sqlsrv:Server=" . env('DB_HOST') . ";Database=$DB_Name;LoginTimeout=15", env('DB_USER'), env('DB_PASS'));  
	   $conn_sql_amecs->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );  
	   $conn_sql_amecs->setAttribute( PDO::SQLSRV_ATTR_QUERY_TIMEOUT, 120 );
	}  	  
	catch( PDOException $e ) {  
	   die( "Error connecting to SQL Server Amecs" );   
	}  
}

function dbclose_sql_amecs(){
	global $conn_sql_amecs;
	$conn_sql_amecs=null;
}

function runSQL_srv_amecs($rsql) {
	global $conn_sql_amecs;
	dbconnect_sql_amecs();	
	$req = $conn_sql_amecs->query( $rsql );
	return $req;
	dbclose_sql_amecs();
}

function runSQL_srv_amecs_trans($rsql) {
	global $conn_sql_amecs_trans;
	return $conn_sql_amecs_trans->query( $rsql );
}

function dbconnect_sql_local(){
	global $conn_sql_local;
	try {  
	   $conn_sql_local = new PDO( "sqlsrv:Server=INT-HS-IT-NB11\LOCALDEV;Database=INT_AMECS", NULL, NULL);    
	   $conn_sql_local->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );  
	}  	  
	catch( PDOException $e ) {  
	   die( "Error connecting to SQL Server Local" );   
	}  
}

function dbclose_sql_local(){
	global $conn_sql_local;
	$conn_sql_local=null;
}

function runSQL_srv_local($rsql) {
	global $conn_sql_local;
	dbconnect_sql_local();	
	$req = $conn_sql_local->query( $rsql );
	return $req;
	dbclose_sql_local();
}

/* function get_EC($ecstring){
	$sql = "select * from dbo.ST_EC_Source where EC_Name='$ecstring'";
	$resec=runSQL_srv($sql);
	$rowec=$resec->fetch( PDO::FETCH_ASSOC );
	return $rowec['Entity_Code'];
}

function get_PC($pcstring){
	$sql = "select * from dbo.ST_PC_Source where PC_Name='$pcstring'";
	$respc=runSQL_srv($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	return $rowpc['PC_Code'];
} */

function get_EC($ecstring){
	$sql = "select * from dbo.MST_Company where EC_Name='$ecstring'";
	$resec=runSQL_srv_amecs($sql);
	$rowec=$resec->fetch( PDO::FETCH_ASSOC );
	//return $rowec['Entity_Code'];
	if($rowec){
		$Entity_Code=$rowec['Entity_Code'];
	}
	else{
		$Entity_Code='';
	}
	return $Entity_Code;
}

function get_PC($pcstring){
	$sql = "select * from dbo.MST_Profit_Center where Profit_Center_Name='$pcstring'";
	$respc=runSQL_srv_amecs($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	//return $rowpc['Profit_Center'];
	if($rowpc){
		$Profit_Center=$rowpc['Profit_Center'];
	}
	else{
		$Profit_Center='';
	}
	return $Profit_Center;
}

function get_EC_List(){
	$sql = "select * from dbo.MST_Company where Sts_Record='A'";
	$resec=runSQL_srv_amecs($sql);
	//$rowec=$resec->fetch( PDO::FETCH_ASSOC );
	return $resec;
}

function get_EC_Name($eccode){
	$sql = "select * from dbo.MST_Company where Entity_Code='$eccode'";
	$resec=runSQL_srv_amecs($sql);
	$rowec=$resec->fetch( PDO::FETCH_ASSOC );
	//return $rowec['EC_Name'];
	if($rowec){
		$EC_Name=$rowec['EC_Name'];
	}
	else{
		$EC_Name='';
	}
	return $EC_Name;
}

function get_PC_Name($pccode){
	$sql = "select * from dbo.MST_Profit_Center where Profit_Center='$pccode'";
	$respc=runSQL_srv_amecs($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	/* if($pccode=='-'){
		$rowpc['Profit_Center_Name']='-';
	}
	return $rowpc['Profit_Center_Name']; */
	if($rowpc){
		$Profit_Center=$rowpc['Profit_Center_Name'];
	}
	else{
		$Profit_Center='-';
	}
	return $Profit_Center;
}

function get_Folder_List($doctype){
	$sql = "select * from dbo.Trx_Land_Header where Doc_Type='$doctype' and Sts_Record='A'";
	$resfold=runSQL_srv_amecs($sql);
	//$rowec=$resec->fetch( PDO::FETCH_ASSOC );
	return $resfold;
}

function get_Doc_Type(){
	$sql = "select DP_Group_Code,DP_Group_Desc from dbo.ST_Group_DP_Header where Doc_Type='TNH' and Sts_Record='A'";
	$resfold=runSQL_srv_amecs($sql);
	//$rowec=$resec->fetch( PDO::FETCH_ASSOC );
	return $resfold;
}

function get_Doc_Type_Detail(){
	$sql = "select DP_Group_Code,DP_Detail_Code,DP_Name from dbo.ST_Group_DP_Detail where Doc_Type='TNH' and Sts_Record='A'";
	$resfold=runSQL_srv_amecs($sql);
	//$rowec=$resec->fetch( PDO::FETCH_ASSOC );
	return $resfold;
}

function get_Doc_Type_Detail_PRB(){
	$sql = "select Doc_Type_Detail,Doc_Type_Detail_Desc from dbo.ST_Doc_Type_Detail where Doc_Type='PRB' and Sts_Record='A'";
	$resfold=runSQL_srv_amecs($sql);
	//$rowec=$resec->fetch( PDO::FETCH_ASSOC );
	return $resfold;
}

function checkSLI($floorsli,$cabinetsli,$drawersli,$foldersli){
	$sql = "select COUNT(*) as countres from dbo.ST_Folder where Floor_Code='$floorsli' and Cabinet_Code='$cabinetsli' and Drawer_Code='$drawersli' and Folder_Code='$foldersli'";
	$respc=runSQL_srv_amecs($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	if($rowpc['countres']>0){
		return "OK";
	}
	else{
		return "Not OK";
	}
}

function checkProvince($province){
	$sql = "select COUNT(*) as countres from dbo.ST_Daerah_Source where Province='$province'";
	$respc=runSQL_srv($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	return $rowpc['countres'];
}

function checkCityKab($province,$citykab,$citykabname){
	$sql = "select COUNT(*) as countres from dbo.ST_Daerah_Source where Province='$province' and City_Kab='$citykab' and City_Kab_Name='$citykabname'";
	$respc=runSQL_srv($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	return $rowpc['countres'];
}

function checkKecamatan($province,$citykab,$citykabname,$kecamatan){
	$sql = "select COUNT(*) as countres from dbo.ST_Daerah_Source where Province='$province' and City_Kab='$citykab' and City_Kab_Name='$citykabname' and Kec_subDistrict='$kecamatan'";
	$respc=runSQL_srv($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	return $rowpc['countres'];
}



function checkKelurahan($province,$citykab,$citykabname,$kecamatan,$kelurahan){
	$sql = "select COUNT(*) as countres from dbo.ST_Daerah_Source where Province='$province' and City_Kab='$citykab' and City_Kab_Name='$citykabname' and Kec_subDistrict='$kecamatan' and Kelurahan_village='$kelurahan'";
	$respc=runSQL_srv($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	return $rowpc['countres'];
}

function checkQueryKelurahan($province,$citykab,$citykabname,$kecamatan,$kelurahan){
	$sql = "select COUNT(*) as countres from dbo.ST_Daerah_Source where Province='$province' and City_Kab='$citykab' and City_Kab_Name='$citykabname' and Kec_subDistrict='$kecamatan' and Kelurahan_village='$kelurahan'";
	$respc=runSQL_srv($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	return $sql;
}

function get_DPHeader_Code($dpdesc){
	$dpdesc=strtoupper(str_replace('_',' ',$dpdesc));
	$sql = "select * from dbo.ST_Group_DP_Header where upper(DP_Group_Desc)='$dpdesc'";
	$respc=runSQL_srv_amecs($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	//return $rowpc['DP_Group_Code'];
	if($rowpc){
		$DP_Group_Code=$rowpc['DP_Group_Code'];
	}
	else{
		$DP_Group_Code='';
	}
	return $DP_Group_Code;
}

function get_DPDetail_Code($dpcode,$dphdesc){
    $dphdesc = strtoupper(str_replace('_', ' ', $dphdesc));
    $dphdesc = trim(preg_replace('/\s+/', ' ', $dphdesc)); // Trim and remove extra enters/newlines
	$dphdesc = rtrim($dphdesc); // Remove blank space at the end
    $sql = "select * from dbo.ST_Group_DP_Detail where DP_Group_Code='$dpcode' and upper(DP_Name)='$dphdesc'";
    $respc = runSQL_srv_amecs($sql);
    $rowpc = $respc->fetch(PDO::FETCH_ASSOC);
    if ($rowpc) {
        $DP_Detail_Code = $rowpc['DP_Detail_Code'];
        $DP_Detail_Code = trim($DP_Detail_Code);
    } else {
        $DP_Detail_Code = '';
        $DP_Detail_Code = trim($DP_Detail_Code);
    }
    return $DP_Detail_Code;
}

function get_Doc_Group_Code($docdetdesc){
	$sql = "select * from ST_Doc_Group where Doc_Group_Name='$docdetdesc'";
	$respc=runSQL_srv_amecs($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	return $rowpc;
}

/* function get_Doc_Group_Code_Permit($docdetdesc){
	$sql = "select * from ST_Group_DP_Detail where Doc_Type='PRB' and DP_Name='$docdetdesc'";
	$respc=runSQL_srv_amecs($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	return $rowpc;
} */

function get_Doc_Group_Code_Permit($dphdesc){
	$dphdesc=strtoupper(str_replace('_',' ',$dphdesc));
	$sql = "select * from dbo.ST_Group_DP_Detail where Doc_Type='PRB' and DP_Group_Code='TDC' and upper(DP_Name)='$dphdesc'";
	$respc=runSQL_srv_amecs($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	//return $rowpc['DP_Detail_Code'];
	if($rowpc){
		$DP_Detail_Code=$rowpc['DP_Detail_Code'];
	}
	else{
		$DP_Detail_Code='';
	}
	return $DP_Detail_Code;
}

function get_Doc_Group_Code_Permit550($dphdesc){
	$dphdesc=strtoupper(str_replace('_',' ',$dphdesc));
	$sql = "select * from dbo.ST_Group_DP_Detail where Doc_Type='PRB' and DP_Group_Code='TDC' and upper(DP_Name)='$dphdesc'";
	$respc=runSQL_srv_amecs($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	//return $rowpc['DP_Detail_Code'];
	if($rowpc){
		$DP_Detail_Code=$rowpc['DP_Detail_Code'];
	}
	else{
		$DP_Detail_Code='';
	}
	return $DP_Detail_Code;
}

function get_Doc_Group($doctype,$docgroupcode){
	$sql = "select * from ST_Doc_Group where Doc_Type='$doctype' and Doc_Group_Code='$docgroupcode'";
	$respc=runSQL_srv_amecs($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	return $rowpc;
}

function get_DP_Detail_Name($doctype,$docgroupcode,$docdetailcode){
	$sql = "select * from dbo.ST_Group_DP_Detail where Doc_Type='$doctype' and DP_Group_Code='$docgroupcode' and DP_Detail_Code='$docdetailcode'";
	$respc=runSQL_srv_amecs($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	//return $rowpc['DP_Name'];
	if($rowpc){
		$DP_Name=$rowpc['DP_Name'];
	}
	else{
		$DP_Name='';
	}
	return $DP_Name;
}

function get_Attach_ColName($doctype,$docgroupcode,$docdetailcode){
	$sql = "select Col_Name1,Col_Setup from ST_DP_Column where Doc_Type='$doctype' and DP_Group_Code='$docgroupcode' and DP_Detail_Code='$docdetailcode' and Col_Attach='Y'";
	$respc=runSQL_srv_amecs($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	return $rowpc;
}
function get_Attach_ColName555($doctype,$docgroupcode,$docdetailcode){
	$sql = "select Col_Name1,Col_Setup from ST_DP_Column where Doc_Type='$doctype' and DP_Group_Code='$docgroupcode' and DP_Detail_Code='$docdetailcode' and Col_Attach='Y'";
	$respc=runSQL_srv_amecs($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	return $rowpc;
}

function get_ColMainDetail_ColName($doctype,$docgroupcode,$docdetailcode){
	$sql = "select Col_Name1,Col_Setup from ST_DP_Column where Doc_Type='$doctype' and DP_Group_Code='$docgroupcode' and DP_Detail_Code='$docdetailcode' and Col_Main='Y'";
	$respc=runSQL_srv_amecs($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	return $rowpc;
}

function get_Existing_FileName($doctype,$docgroupcode,$docdetailcode,$detailseqn,$landfolder){
	$sql = "select File_Path,Attach_File_Name,File_Ext from Trx_Land_Attach where Doc_Type='$doctype' and Land_Folder='$landfolder' and DP_Group_Code='$docgroupcode' and DP_Detail_Code='$docdetailcode' and Detail_Seqn=$detailseqn";
	$resfile=runSQL_srv_amecs($sql);
	$rowfile=$resfile->fetch( PDO::FETCH_ASSOC );
	return $rowfile;
}

function get_Col_Excel_EQ($kettype){
	$sql = "select Col_Setup from ST_Column_Excel_EQ where Col_EQ='$kettype'";
	$respc=runSQL_srv_amecs($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	return $rowpc['Col_Setup'];
}

function get_DP_Column($doctype,$dpgroup,$dpdetail){
	$sql = "select Col_Setup from ST_DP_Column where Doc_Type='$doctype' and DP_Group_Code='$dpgroup' and DP_Detail_Code='$dpdetail' AND Col_Attach='Y'";
	$respc=runSQL_srv_amecs($sql);
	return $respc;
}

function get_All_DP_Column($doctype,$dpgroup,$dpdetail){
	$sql = "select * from ST_DP_Column where Doc_Type='$doctype' and DP_Group_Code='$dpgroup' and DP_Detail_Code='$dpdetail' order by Col_Order";
	$respc=runSQL_srv_amecs($sql);
	return $respc;
}

function get_rename_format($doctype,$groupcode,$detailcode){
	$sql = "select * from dbo.ST_DP_Column where Doc_Type='$doctype' and DP_Group_Code='$groupcode' and DP_Detail_Code='$detailcode' and Col_Attach='Y'";
	$respc=runSQL_srv_amecs($sql);
	$rowpc=$respc->fetch( PDO::FETCH_ASSOC );
	if(!$rowpc){
		return '';
	}
	return $rowpc['Col_Format_FIle'];
}

function getattachedfiledisp($param,$user){
	global $app_name;
	$prm=explode(";",$param);
	// GET FILE_PATH DILD_MASTER
	$stmt_get_filepath_general_config = "SELECT    File_Path
											FROM      [DILD_MASTER].[dbo].[ST_General_Config]
											WHERE      (App_Code = '$app_name')";
	$query_get_filepath_general_config = runSQL_srv_amecs($stmt_get_filepath_general_config);
	$row_get_filepath_general_config = $query_get_filepath_general_config->fetch(PDO::FETCH_ASSOC);
	$doc_folder_general_config = $row_get_filepath_general_config['File_Path'];
	// GET FILE_PATH DILD_MASTER
	$sql="select * from Trx_Land_Attach where Doc_Type='$prm[0]' and Land_Folder='$prm[1]' and Detail_Seqn='$prm[2]' and Attach_Seqn='$prm[3]' and CC_Owner='$prm[4]'";
	$res=runSQL_srv_amecs($sql);
	$row =  $res->fetch( PDO::FETCH_ASSOC );

	if(!$row){
		return false;
	}

	$filepath=$doc_folder_general_config.$row["File_Path"].'\\'.$row["Attach_File_Name"].".".$row["File_Ext"];
	$userDir='uploads/tempfile/'.$user.'/';
	$targetDir='uploads/tempfile/'.$user.'/'.$prm[1].'/';
	if ( ! is_dir($userDir)) {
		mkdir($userDir,0777, true);
	}
	else if ( ! is_dir($targetDir)) {
		mkdir($targetDir,0777, true);
	}
	$filetemp=$targetDir.'/'.$row["Attach_File_Name"].'.'.$row["File_Ext"];
	@copy($filepath,$filetemp);
	return $filetemp;
}

function logsave_srv($tablename,$tableid,$eventname,$userlogin){
	$timenow=date('Y-m-d H:i:s');
	$ip=$_SERVER['REMOTE_ADDR'];
	//$sqllog="insert into hrdata.logdata values ('$tablename','$tableid','$eventname','$userlogin','$timenow','$ip')";
	//runSQL_srv($sqllog);
}


// encryptIt()/decryptIt() removed: they used mcrypt, which no longer exists in PHP 7.2+ (and nothing called them).

function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function ago($tgl){
	$recdate = date('Y-m-d H:i:s',strtotime($tgl));
	
	$now = date('Y-m-d H:i:s');

	$diff = abs(strtotime($now) - strtotime($recdate)); 
	
	$years   = floor($diff / (365*60*60*24)); 
	$months  = floor(($diff - $years * 365*60*60*24) / (30*60*60*24)); 
	$days    = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
	$hours   = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24)/ (60*60)); 
	$minutes  = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60);
	if(($diff > 0) && ($diff < 3600)){
		$tdif=$minutes." minutes ago";
	}
	elseif(($diff >= 3600) && ($diff < 86400)){
		$tdif=$hours." hours ago";
	}
	elseif(($diff >= 86400) && ($diff < 172800)){
		$tdif="Yesterday";
	}
	elseif($diff >= 86400){
		$tdif=$days." days ago";
	}
	return $tdif;
}

function getsplit($var){
	$tmp1=str_replace("{","",$var);
	$tmp2=str_replace("}","",$tmp1);
	$mem=str_replace(";",",",$tmp2);
	return $mem;
}

function includeWithVariables($filePath, $variables = array(), $print = true)
{
    $output = NULL;
    if(file_exists($filePath)){
        // Extract the variables to a local namespace
        extract($variables);

        // Start output buffering
        ob_start();

        // Include the template file
        include $filePath;

        // End buffering and return its contents
        $output = ob_get_clean();
    }
    if ($print) {
        print $output;
    }
    return $output;

}

function penyebut($nilai) {
	$nilai = abs($nilai);
	$huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
	$temp = "";
	if ($nilai < 12) {
	$temp = " ". $huruf[$nilai];
	} else if ($nilai <20) {
	$temp = penyebut($nilai - 10). " belas";
	} else if ($nilai < 100) {
	$temp = penyebut($nilai/10)." puluh". penyebut($nilai % 10);
	} else if ($nilai < 200) {
	$temp = " seratus" . penyebut($nilai - 100);
	} else if ($nilai < 1000) {
	$temp = penyebut($nilai/100) . " ratus" . penyebut($nilai % 100);
	} else if ($nilai < 2000) {
	$temp = " seribu" . penyebut($nilai - 1000);
	} else if ($nilai < 1000000) {
	$temp = penyebut($nilai/1000) . " ribu" . penyebut($nilai % 1000);
	} else if ($nilai < 1000000000) {
	$temp = penyebut($nilai/1000000) . " juta" . penyebut($nilai % 1000000);
	} else if ($nilai < 1000000000000) {
	$temp = penyebut($nilai/1000000000) . " milyar" . penyebut(fmod($nilai,1000000000));
	} else if ($nilai < 1000000000000000) {
	$temp = penyebut($nilai/1000000000000) . " trilyun" . penyebut(fmod($nilai,1000000000000));
	}     
	return $temp;
}
 
function terbilang($nilai) {
	if($nilai<0) {
	$hasil = "minus ". trim(penyebut($nilai));
	} else {
	$hasil = trim(penyebut($nilai));
	}     
	return $hasil;
}
?>