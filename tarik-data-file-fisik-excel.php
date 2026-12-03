<?php require_once __DIR__ . '/env.php';
$user = env('SHARE_USER');
$pass = env('SHARE_PASS');
$networkPath = '\\\\apps.intiland.com\\ATTACHMENT\\DA\\DA_FILES';
$driveLetter = 'Z:';

shell_exec("net use $driveLetter \"$networkPath\" /user:$user $pass");
$baseDir = $driveLetter . '\\';

$rows = [];

$dir = new DirectoryIterator($baseDir);
foreach ($dir as $fileinfo) {
    if ($fileinfo->isDir() && !$fileinfo->isDot()) {
        $path = $fileinfo->getPathname();
        $displayPath = str_replace($baseDir, '', $path);

        $subdir = new DirectoryIterator($path);
        $hasChild = false;
        foreach ($subdir as $subinfo) {
            if (!$subinfo->isDot()) {
                $hasChild = true;
                $rows[] = [
                    'folder' => $displayPath,
                    'content' => $subinfo->getFilename()
                ];
            }
        }
        if (!$hasChild) {
            $rows[] = [
                'folder' => $displayPath,
                'content' => ''
            ];
        }
    }
}

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename="folders.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['Folder', 'Content']);
foreach ($rows as $row) {
    fputcsv($output, [$row['folder'], $row['content']]);
}
fclose($output);

shell_exec("net use $driveLetter /delete /y");
exit;
?>