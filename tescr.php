<?php
include "assets/func.php";
function test(){
	global $doc_folder,$dir_sep;
	$res = $doc_folder."-".$dir_sep;
	return $res;
}

echo test();
?>