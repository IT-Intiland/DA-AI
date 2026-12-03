<?php require_once __DIR__ . '/env.php';
if(!headers_sent() && (session_id() == '' || !isset($_SESSION) || session_status() === PHP_SESSION_NONE)) {
	// session isn't started
	session_start();
}
$database = env('DB_LEGACY_NAME');
$uname = env('DB_USER');
$pw = env('DB_LEGACY_PASS');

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

$stmt = "SELECT Link_Server, Link_Benar, File_PATH, FILE_NAME, EXE, LINK_KOMPLIT
FROM [INT_AMECS].[dbo].[Temp_Ganti_File]";
//echo$stmt;
$query = sqlsrv_query($conn, $stmt);
$no=0;
WHILE($result = sqlsrv_fetch_array($query)){
	$Link_Server = $result['Link_Server'];
	$Link_Benar = $result['Link_Benar'];
	$FILE_NAME = $result['FILE_NAME'];
//echo "<br/>Link_Server: ". $Link_Server ." - FILE_NAME: ". $FILE_NAME ."<br/>";
	if(file_exists($Link_Benar)){
		$no++;
		echo"<br/>VVV===> ". $no .". File Fisik Terbaca: ". $Link_Benar;
		$sql=("
			SELECT File_Path, Attach_File_Name, File_Ext FROM Trx_Land_Attach 
			WHERE File_Path +'\'+ Attach_File_Name +'.'+ File_Ext = '$Link_Server'
		");
		$get_section = sqlsrv_query($conn,$sql);
		$get_sectionx = sqlsrv_fetch($get_section);
		$File_Path = sqlsrv_get_field($get_section, 0);
		$Attach_File_Name = sqlsrv_get_field($get_section, 1);
		$File_Ext = sqlsrv_get_field($get_section, 2);
//		echo"<br/><br/>". $sql;
		if(!empty($Attach_File_Name)){
			echo"<br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;===> File Table beda dgn Fisik: ". $Attach_File_Name ."<br/>";
			echo"<font color='green'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;===> NAH DI SINI BIKIN Query UPDATE Trx_Land_Attach SET Attach_File_Name='Attach_File_Name' WHERE File_Path+Attach_File_Name + File_Ext = 'Link_Server'<br/></font>";

			$sql=("
			 UPDATE Trx_Land_Attach SET Attach_File_Name='$FILE_NAME' WHERE File_Path +'\'+ Attach_File_Name +'.'+ File_Ext = '$Link_Server'
			");
			// sqlsrv_query($conn,$sql);
			echo $sql."<br/>";
		}else{
			$sql=("
				SELECT File_Path, Attach_File_Name, File_Ext FROM Trx_Land_Attach 
				WHERE File_Path +'\'+ Attach_File_Name +'.'+ File_Ext = '$Link_Benar'
			");
			$get_section = sqlsrv_query($conn,$sql);
			$get_sectionx = sqlsrv_fetch($get_section);
			$File_Pathx = sqlsrv_get_field($get_section, 0);
			$Attach_File_Namex = sqlsrv_get_field($get_section, 1);
			$File_Extx = sqlsrv_get_field($get_section, 2);
			if(!empty($Attach_File_Namex)){
				echo"<br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;===> File Table Sudah Sesuai fisik: ". $Attach_File_Namex ."<br/>";
			}else{
				echo"<font color='red'><br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;===> File Table Tidak ada: ". $Attach_File_Name ."<br/></font>";
			}
		}
	}else{
		echo"<font color='red'><br/>XXX===> ". $no .". File Fisik Tidak Ada: ". $Link_Benar ."</font>";
	}
}

?>