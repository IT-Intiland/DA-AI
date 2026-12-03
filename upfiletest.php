<?php require_once __DIR__ . '/env.php';
require 'vendor/autoload.php';

use Box\Spout\Reader\Common\Creator\ReaderEntityFactory;
use Office365\Runtime\Auth\UserCredentials;
use Office365\SharePoint\ClientContext;
use Office365\SharePoint\File;
use Office365\SharePoint\Folder;

//session_start();
	
	function downloadFileSharePoint($credentials, $srcPath){
		if($srcPath<>''){
			$q=explode("?",$srcPath);
			$filenames=basename($q[0]);
			$q[1]=str_replace($filenames,"",$q[0]);
			$q[1]=str_replace(":p:/r/","",$q[1]);
			$q[1]=str_replace("%20"," ",$q[1]);
			$url=parse_url($q[1]);
			$filenames=str_replace("%20"," ",$filenames);
			$t = explode('/', $url['path']);
			$urlcredentials=$url['scheme']."://".$url['host'].$t[0]."/".$t[1]."/".$t[2]."/";
			$fileUrl = $url['path'].$filenames;
			$info = new SplFileInfo($filenames);
			$filenamereal = $info->getBasename('.'.$info->getExtension());
			$appenddate = date('ymd-His');
			$filenamenew = $filenamereal.'-'.$appenddate.'.'.$info->getExtension();
			//$dest_path = "uploads/".$filenames;
			$targetFilePath = "uploads/".$filenamenew;
			$ctx = (new ClientContext($urlcredentials))->withCredentials($credentials);
			$fileContent = Office365\SharePoint\File::openBinary($ctx,$fileUrl);
			echo $fileContent;
			//print "File {$fileUrl} has been downloaded successfully\r\n";
		}
		else{
			throw new Exception("Empty file URL");
		}
	}

	$username = env('LEGACY_SP_USER');
	$password = env('LEGACY_SP_PASS');
	$credentials = new UserCredentials($username, $password);
	$srcPath="https://intiland.sharepoint.com/:b:/r/sites/DokumenTanah/Shared%20Documents/RM01%2057Promanade/Softcopy%20Dokumen%20Pembebasan%20Tanah%20PT%20Intiland%20Development%20Tbk/ID01.00105/Nyai%20-%2062,00/Copy%20-%20KTP%20Pemilik.pdf?csf=1&web=1&e=opKG32";
	$q=explode("?",$srcPath);
	$filenames=basename($q[0]);
	$q[1]=str_replace($filenames,"",$q[0]);
	$q[1]=str_replace(":b:/r/","",$q[1]);
	$q[1]=str_replace("%20"," ",$q[1]);
	$url=parse_url($q[1]);
	$filenames=str_replace("%20"," ",$filenames);
	$t = explode('/', $url['path']);
	$urlcredentials=$url['scheme']."://".$url['host'].$t[0]."/".$t[1]."/".$t[2]."/";
	$fileUrl = $url['path'].$filenames;
	try{
		//downloadFileSharePoint($credentials,$src_path);
		$ctx = (new ClientContext($urlcredentials))->withCredentials($credentials);
		$fileContent = Office365\SharePoint\File::openBinary($ctx,$fileUrl);
	}
	catch(Exception $e) {
		echo 'Authentication failed: ',  $e->getMessage(), "\n";
	}

?>