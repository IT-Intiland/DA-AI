<?php
$arrfolder=array();
$arrfolder['ID01']=array();
$arrfolder['ID02']=array();
$arrfolder['ID03']=array();
$arrfolder['ID04']=array();
$arrfolder['ID01']['numfile']=4;
$arrfolder['ID02']['numfile']=5;
$arrfolder['ID03']['numfile']=6;
$arrfolder['ID04']['numfile']=7;
if(isset($arrfolder['ID01']['G01']['T01']['logdesc'])){
	$arrfolder['ID01']['G01']['T01']['logdesc'].="Error di kolom 1<br>";
}
else{
	$arrfolder['ID01']['G01']['T01']['logdesc']="Error di kolom 1<br>";
}
if(isset($arrfolder['ID01']['G01']['T01']['logdesc'])){
	$arrfolder['ID01']['G01']['T01']['logdesc'].="Error di kolom 2<br>";
}
else{
	$arrfolder['ID01']['G01']['T01']['logdesc']="Error di kolom 2<br>";
}
if(isset($arrfolder['ID01']['G02']['T01']['logdesc'])){
	$arrfolder['ID01']['G02']['T01']['logdesc'].="Error di kolom 5<br>";
}
else{
	$arrfolder['ID01']['G02']['T01']['logdesc']="Error di kolom 5<br>";
}
if(isset($arrfolder['ID01']['G03']['T02']['logdesc'])){
	$arrfolder['ID01']['G03']['T02']['logdesc'].="Error di kolom 3<br>";
}
else{
	$arrfolder['ID01']['G03']['T02']['logdesc']="Error di kolom 3<br>";
}

foreach(array_keys($arrfolder) as $idfolder){
	foreach(array_keys($arrfolder[$idfolder]) as $idgroup){
    	//var_dump($arrfolder[$idfolder][$idgroup]);
		//print_r($arrfolder[$idfolder]);
        //echo $arrfolder[$idfolder][$idgroup];
		
		//if(array_key_exists($idgroup,$arrfolder[$idfolder][$idgroup])){
		if(is_array($arrfolder[$idfolder][$idgroup])){
			foreach(array_keys($arrfolder[$idfolder][$idgroup]) as $idtype){
				echo $idfolder.'-'.$idgroup.'-'.$idtype.'<br>';
				echo $arrfolder[$idfolder][$idgroup][$idtype]['logdesc'];
			}
		}
		/*
		foreach(array_keys($arrfolder[$idfolder][$idgroup]) as $idtype){
			echo $idfolder.'-'.$idgroup.'-'.$idtype.'<br>';
			echo $arrfolder[$idfolder][$idgroup][$idtype]['logdesc'];
		}*/
    }
}
/*
print_r($arrfolder['ID01']);
echo "<br><br>";
print_r($arrfolder['ID01']['G01']);
echo "<br><br>";
print_r($arrfolder['ID01']['G01']['T01']);*/
?>