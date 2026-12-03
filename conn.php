<?php require_once __DIR__ . '/env.php';
if(!headers_sent() && (session_id() == '' || !isset($_SESSION) || session_status() === PHP_SESSION_NONE)) {
	// session isn't started
	session_start();
}
$database = env('DB_NAME');
// $database = 'ZINT_STAR_TEST';
$uname = env('DB_USER');
$pw = env('DB_PASS');

$serverName = env('DB_HOST');
$setup = array( "Database"=>$database, "UID"=>$uname, "PWD"=>$pw);
$conn = sqlsrv_connect( $serverName, $setup);
// $conn2 = sqlsrv_connect( $serverName, $db2);
if( $conn === false){
    echo "Error in connection.\n";
    die( print_r( sqlsrv_errors(), true));
}

// $stmt = "SELECT * FROM dbo.Trx_Leret_Header";
// echo $stmt;
// $query = sqlsrv_query($conn, $stmt);
// WHILE($result = sqlsrv_fetch_array($query)){
//     $Land_Folder = $result['Land_Folder'];
// }
// echo $Land_Folder;

// $_SESSION['db_name'] = $database;

?>