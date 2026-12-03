<?php require_once __DIR__ . '/env.php';
if(!headers_sent() && (session_id() == '' || !isset($_SESSION) || session_status() === PHP_SESSION_NONE)) {
	// session isn't started
	session_start();
}
$database = env('DB_NAME');
$uname = env('DB_USER');
$pw = env('DB_PASS');

$serverName = env('DB_HOST');
$setup = array( "Database"=>$database, "UID"=>$uname, "PWD"=>$pw );
$conn = sqlsrv_connect( $serverName, $setup );
if( $conn === false ){
    echo "Error in connection.\n";
    die( print_r( sqlsrv_errors(), true));
}
/*
$cek = "P:\ATTACHMENT\PERMIT\PERMIT_FILES\P.XX02.00311\P.XX02.00311-Other Permit Documents.pdf";
	if(file_exists($cek)){
		echo"File: ". $cek ." ketemu<br/>";
	}
die;
*/

$stmt = "SELECT File_Folder FROM dbo.Temp_Hapus_File";
echo$stmt;
$query = sqlsrv_query($conn, $stmt);
$no=0;
WHILE($result = sqlsrv_fetch_array($query)){
	$File_Folder = $result['File_Folder'];
	$File_Folder = str_replace("\\\\apps.intiland.com", "P:", $File_Folder);
//echo "<br/>". $File_Folder ."<br/>";
	if(file_exists($File_Folder)){
		$no++;
		echo"<br/>". $no .". File Terbaca: ". $File_Folder;
		if(Unlink ($File_Folder)){
			echo"<br/>-----> File Terhapus<br/>";
		}else{
			echo"<br/>-----> File Gagal<br/>";
		}
	}else{
		echo"<br/>". $no .". File Tidak Terbaca: ". $File_Folder;
	}
}

?>