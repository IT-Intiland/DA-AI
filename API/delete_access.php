<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

include_once '../conn.php';

if ($conn === false) {
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed'
    ]);
    exit;
}

$userAccess = isset($_POST['user_access']) ? trim((string)$_POST['user_access']) : '';
$folderKey  = isset($_POST['folder_key']) ? trim((string)$_POST['folder_key']) : '';
$docType    = isset($_POST['doc_type']) ? trim((string)$_POST['doc_type']) : '';

if ($userAccess === '' || $folderKey === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid payload'
    ]);
    exit;
}

$sql = "UPDATE [dbo].[ST_Access_User_Folder]
        SET Sts_Record = 'X'
        WHERE App_User_Id = ? AND Land_Folder = ?"
     . ($docType !== '' ? " AND Doc_Type = ?" : "");

$params = [$userAccess, $folderKey];
if ($docType !== '') {
    $params[] = $docType;
}

$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt === false) {
    echo json_encode([
        'success' => false,
        'message' => 'Delete failed',
        'error'   => sqlsrv_errors()
    ]);
    exit;
}

$affected = sqlsrv_rows_affected($stmt);

echo json_encode([
    'success'  => true,
    'message'  => 'Access deleted',
    'affected' => $affected
]);
exit;
?>