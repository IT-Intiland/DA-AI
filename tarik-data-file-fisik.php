<?php require_once __DIR__ . '/env.php';
// Define credentials
include 'conn.php';
$user = env('SHARE_USER');
$pass = env('SHARE_PASS');
$networkPath = '\\\\apps.intiland.com\\ATTACHMENT\\DA\\DA_FILES';
$driveLetter = 'Z:';

// Map network drive
shell_exec("net use $driveLetter \"$networkPath\" /user:$user $pass");

// Use the mapped drive
$baseDir = $driveLetter . '\\';

$rows = [];

$dir = new DirectoryIterator($baseDir);
foreach ($dir as $fileinfo) {
    if ($fileinfo->isDir() && !$fileinfo->isDot()) {
        $folderPath = $fileinfo->getPathname();
        $displayPath = str_replace($baseDir, '', $folderPath);

        // Get contents of this folder
        $subdir = new DirectoryIterator($folderPath);
        $hasChild = false;
        foreach ($subdir as $subinfo) {
            if (!$subinfo->isDot()) {
                $hasChild = true;
                $filePath = $subinfo->getPathname();
                $displayFilePath = str_replace($baseDir, '', $filePath);
                $rows[] = [
                    'folder' => $displayPath,
                    'content' => $subinfo->getFilename(),
                    'file_path' => $displayFilePath
                ];
            }
        }
        // If folder is empty, still show the folder with empty content
        if (!$hasChild) {
            $rows[] = [
                'folder' => $displayPath,
                'content' => '',
                'file_path' => ''
            ];
        }
    }
}
$total = count($rows);
?>

<?php 
$stmt_get_count = "SELECT COUNT(*) AS total_data FROM Trx_Land_Attach";
$query_get_count = sqlsrv_query($conn, $stmt_get_count);
$row_count = sqlsrv_fetch_array($query_get_count, SQLSRV_FETCH_ASSOC);
$total_data_db = $row_count['total_data'];
?>

<!-- Centered container -->
<div style="display: flex; flex-direction: column; align-items: center; margin-top: 30px;">
    <button id="exportExcelBtn" class="btn btn-success">Export to Excel</button>
    <?php
    // Output as table
    echo "<div style='font-weight:bold; margin-bottom:20px;'>Total Output: $total</div>";
    echo "<div style='font-weight:bold; margin-bottom:20px;'>Total Data in DB: $total_data_db</div>";
    echo "<table border='1' style='margin-bottom:20px;'>";
    echo "<tr><th>Folder</th><th>Content</th><th>File Path</th></tr>";
    foreach ($rows as $row) {
        echo "<tr><td>{$row['folder']}</td><td>{$row['content']}</td><td>$networkPath\\{$row['file_path']}</td></tr>";
    }
    echo "</table>";
    ?>
</div>

<script>
$('#exportExcelBtn').on('click', function() {
    window.location = 'tarik-data-file-fisik-excel.php';
});
</script>

<?php
// Optional: Unmap the drive after done
shell_exec("net use $driveLetter /delete /y");
?>