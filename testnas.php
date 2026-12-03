<? require_once __DIR__ . '/env.php';
function recurse_copy($src, $dst) {

  $dir = opendir($src);
  $result = ($dir === false ? false : true);

  if ($result !== false) {
    $result = @mkdir($dst);

    if ($result === true) {
      while(false !== ( $file = readdir($dir)) ) { 
        if (( $file != '.' ) && ( $file != '..' ) && $result) { 
          if ( is_dir($src . '/' . $file) ) { 
            $result = recurse_copy($src . '/' . $file,$dst . '/' . $file); 
          }     else { 
            $result = copy($src . '/' . $file,$dst . '/' . $file); 
          } 
        } 
      } 
      closedir($dir);
    }
  }

  return $result;
}

function xcopy($source, $dest, $permissions = 0755)
{
    $sourceHash = hashDirectory($source);
    // Check for symlinks
    if (is_link($source)) {
        return symlink(readlink($source), $dest);
    }

    // Simple copy for a file
    if (is_file($source)) {
        return copy($source, $dest);
    }

    // Make destination directory
    if (!is_dir($dest)) {
        mkdir($dest, $permissions);
    }

    // Loop through the folder
    $dir = dir($source);
    while (false !== $entry = $dir->read()) {
        // Skip pointers
        if ($entry == '.' || $entry == '..') {
            continue;
        }

        // Deep copy directories
        if($sourceHash != hashDirectory($source."/".$entry)){
             xcopy("$source/$entry", "$dest/$entry", $permissions);
        }
    }

    // Clean up
    $dir->close();
    return true;
}
function hashDirectory($directory){
    if (! is_dir($directory)){ return false; }

    $files = array();
    $dir = dir($directory);

    while (false !== ($file = $dir->read())){
        if ($file != '.' and $file != '..') {
            if (is_dir($directory . '/' . $file)) { $files[] = hashDirectory($directory . '/' . $file); }
            else { $files[] = md5_file($directory . '/' . $file); }
        }
    }

    $dir->close();

    return md5(implode('', $files));
}

$txt='Test create file';
/* if(file_put_contents("Z:\\test.txt", $txt, FILE_APPEND | LOCK_EX)){
	echo "Success";
}
else{
	echo "Failed";
} */
try{
	$user=env('TEST_NAS_USER');
	//$targetDir="D:\\\\\laragon\\www\\Document_Archive\\uploads\\".$user.'\\';
	//$targetDir="P:\\\\username\\";
	//$targetDir = 'P:\\\\ATTACHMENT\\DA\\'.$user.'\\';	P:\\ATTACHMENT\DA\DA_TEMP\T.TH01.00771
	$targetDir="P:\\\\ATTACHMENT\\DA\\DA_TEMP\\T.TH01.00684\\";
	mkdir($targetDir, 0755);
	//$file2=$targetDir."test.txt";
	$file2=$targetDir."test.txt";
	file_put_contents($file2, $txt, FILE_APPEND | LOCK_EX);
	echo "Success";
	//echo getcwd();
}
catch(Exception $e){
	echo "Failed";
}
/* 
$srcdir = "P:\\\\ATTACHMENT\\DA\\DA_TEMP\\T.TH01.00771\\";
$dstdir = "P:\\\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00771\\";
$filename = "P:\\\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00771\\Bukti-Catatan.pdf"; */

/* try{
	xcopy($srcdir,$dstdir);
}
catch(Exception $e){
	echo "Failed";
}

if (file_exists($filename)) {
    echo "The file $filename exists";
} else {
    echo "The file $filename does not exist";
} */
?>