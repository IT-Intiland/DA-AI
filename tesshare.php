<?php require_once __DIR__ . '/env.php';
  require 'vendor/autoload.php';
  
	use Office365\Runtime\Auth\UserCredentials;
	use Office365\SharePoint\ClientContext;
	use Office365\SharePoint\File;
	use Office365\SharePoint\Folder;
	/*
	$settings['ClientId'] = env('LEGACY_SP_USER');
	$settings['ClientSecret'] = env('LEGACY_SP_PASS');
	$settings['Url'] = "https://intiland-my.sharepoint.com/sites/ProjectAnnexe/";

	$credentials = new UserCredentials($settings['ClientId'], $settings['ClientSecret']);
	$siteUrl = $settings['Url'];
	$ctx = (new ClientContext($siteUrl))->withCredentials($credentials);*/	
	
	$credentials = new UserCredentials(env('LEGACY_SP_USER'), env('LEGACY_SP_PASS'));
	//$ctx = (new ClientContext("https://intiland-my.sharepoint.com/personal/<user>/"))->withCredentials($credentials);
	
	$f[0] = env('TESSHARE_URL_0');
	$f[1] = env('TESSHARE_URL_1');
	$f[2] = env('TESSHARE_URL_2');
	$f[3] = env('TESSHARE_URL_3');
	
	for($i=0;$i<=3;$i++){
		$q[$i]=explode("?", (string)$f[$i]);
		$filenames[$i]=basename((string)$q[$i][0]);
		$q[$i][1]=str_replace($filenames[$i],"", (string)$q[$i][0]);
		$q[$i][1]=str_replace(":p:/r/","", (string)$q[$i][1]);
		$q[$i][1]=str_replace("%20"," ", (string)$q[$i][1]);
		$url[$i]=parse_url($q[$i][1]);
		$filenames[$i]=str_replace("%20"," ", (string)$filenames[$i]);
		//echo $filenames[$i]."<br>";		
		$t = explode('/', (string)$url[$i]['path']);
		$urlcredentials[$i]=$url[$i]['scheme']."://".$url[$i]['host'].$t[0]."/".$t[1]."/".$t[2]."/";
		//echo $url['scheme']."//".$url['host']."/".$t[0]."/".$t[1]."/".$t[2]."<br>";
	}
	
	for($j=0;$j<=3;$j++){
		$targetFile = "uploads/".$filenames[$j];
		$fileurl = $url[$j]['path'].$filenames[$j];
		$ctx = (new ClientContext($urlcredentials[$j]))->withCredentials($credentials);
		downloadFile($ctx,$fileurl,$targetFile);
	}
	
	function downloadFile(ClientContext $ctx, $fileUrl, $targetFilePath){
		$fileContent = Office365\SharePoint\File::openBinary($ctx,$fileUrl);
		file_put_contents($targetFilePath, $fileContent);
		//print "File {$fileUrl} has been downloaded successfully\r\n";
	}
?>