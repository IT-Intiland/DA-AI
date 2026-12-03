<?php require_once __DIR__ . '/env.php';
// Credentials and paths
$user = env('SP_USER');
$pass = env('SP_PASS');
//$networkShare = '\\\\int-nas01\\sources';
$networkShare = "\\\\int-nas01\\Corporate Permit";
$mapCmd = 'net use Z: "' . $networkShare . '" /user:' . $user . ' "' . $pass . '"';
echo$mapCmd;die;
exec($mapCmd, $mapOutput, $mapResult);

//$file="z:\\ChromeSetup.exe";
//$file="\\\\int-nas01\\sources\\ChromeSetup.exe";
//$file="\\\\int-nas01\\Corporate Permit\\1 - DATA PROYEK INTILAND\\1. SOUTH QUARTER atau SQ OFFICE\\41, PT Buana Nusantara Propertindo\\Dokumen PT Buana Nusantara Propertindo dari Bu Fatma\\SHBG No 2156 PT Buana Nusantara Propertindo.pdf";
$file="\\\\INT-NAS01\\Corporate Permit\\1 - DATA PROYEK INTILAND\\1. SOUTH QUARTER atau SQ OFFICE\\43. SKK Kebakaran SQ\\SKK 2024 - 3 APRIL 2025.pdf";
// cek file
if(file_exists($file)){
	echo "File ketemu";
}else{
	echo "File gagal";
}

$unmapCmd = 'net use Z: /delete';
exec($unmapCmd);
?>