<?php require_once __DIR__ . '/env.php';
require 'vendor/autoload.php';

use Box\Spout\Reader\Common\Creator\ReaderEntityFactory;
use Office365\Runtime\Auth\UserCredentials;
use Office365\SharePoint\ClientContext;
use Office365\SharePoint\File;
use Office365\SharePoint\Folder;

$filenames = "https://intiland.sharepoint.com/:b:/s/DokumenTanah/ERfjmQV74pVFmlDOv3ob8F8BAyeGxEq_p6qDvVJTIEJXgg?e=DIvzTT";
echo$filenames;
// Validate file extension
$info = new SplFileInfo($filenames);
$FILE_EXT = $info->getExtension();

echo$FILE_EXT;die;
// Define credentials and SharePoint context
$username = env('SP_USER');
$password = env('SP_PASS');
$siteUrl = "https://intiland.sharepoint.com/sites/DokumenTanah";
$credentials = new UserCredentials($username, $password);
$ctx = (new ClientContext($siteUrl))->withCredentials($credentials);

// Validate file URL before opening
if (empty($filenames)) {
    throw new Exception("Empty file URL");
	echo"<br/>Empty file URL";die;
} else {
    $fileContent = File::openBinary($ctx, $filenames);
echo"<br/>".$fileContent;die;
}
echo"<br/>Hendra";die;
?>