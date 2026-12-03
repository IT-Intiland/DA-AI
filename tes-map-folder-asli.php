<?php require_once __DIR__ . '/env.php';
// Credentials and paths
$user = env('SP_USER');
$pass = env('SP_PASS');
$networkShare = '\\\\int-nas01\\sources';
// 1. Map the network drive with credentials
$mapCmd = 'net use Z: "' . $networkShare . '" /user:' . $user . ' "' . $pass . '"';
exec($mapCmd, $mapOutput, $mapResult);

// cek file
//$file="z:\\ChromeSetup.exe";
$file="\\\\int-nas01\\sources\\ChromeSetup.exe";
if(file_exists($file)){
	echo "File ketemu";
}else{
	echo "File gagal";
}

$unmapCmd = 'net use Z: /delete';
exec($unmapCmd);
?>