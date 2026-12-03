<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

include_once '../conn.php';

if ($conn === false) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

/*
Accepted payload formats:
1) JSON body:
{
  "user_access": "USER01",
  "selected_rows": [
    {"folder_key":"FOLDER001","doc_type":"TNH"},
    {"folder_key":"FOLDER002","doc_type":"BPN"}
  ]
}

2) Form POST (traditional:true):
- user_access=USER01
- selected_rows[0][folder_key]=FOLDER001
- selected_rows[0][doc_type]=TNH
...

3) Backward compatibility:
- user_access=USER01
- folder_keys[]=FOLDER001
- folder_doc_types[FOLDER001]=TNH   (optional; fallback to TNH)
*/

// Try JSON first
$rawInput = file_get_contents('php://input');
$jsonInput = json_decode($rawInput, true);
if (!is_array($jsonInput)) {
    $jsonInput = [];
}

function get_input_value($jsonInput, $post, $key, $default = null) {
    if (array_key_exists($key, $jsonInput)) {
        return $jsonInput[$key];
    }
    if (array_key_exists($key, $post)) {
        return $post[$key];
    }
    return $default;
}

$userAccess = trim((string)get_input_value($jsonInput, $_POST, 'user_access', ''));
$selectedRows = get_input_value($jsonInput, $_POST, 'selected_rows', []);
$folderKeys = get_input_value($jsonInput, $_POST, 'folder_keys', []);
$folderDocTypes = get_input_value($jsonInput, $_POST, 'folder_doc_types', []);

// Normalize selected rows
$normalizedRows = [];

// Preferred source: selected_rows
if (is_array($selectedRows) && count($selectedRows) > 0) {
    foreach ($selectedRows as $row) {
        if (!is_array($row)) {
            continue;
        }

        $folder = isset($row['folder_key']) ? trim((string)$row['folder_key']) : '';
        $docType = isset($row['doc_type']) ? trim((string)$row['doc_type']) : '';

        if ($folder === '') {
            continue;
        }

        if ($docType === '') {
            $docType = 'TNH';
        }

        $normalizedRows[] = [
            'folder_key' => $folder,
            'doc_type'   => $docType
        ];
    }
} else {
    // Backward compatibility source: folder_keys + optional folder_doc_types
    if (!is_array($folderKeys)) {
        $folderKeys = [$folderKeys];
    }

    $folderKeys = array_values(array_filter(array_map(function ($v) {
        return trim((string)$v);
    }, $folderKeys)));

    if (!is_array($folderDocTypes)) {
        $folderDocTypes = [];
    }

    foreach ($folderKeys as $folder) {
        $docType = 'TNH';
        if (isset($folderDocTypes[$folder])) {
            $docType = trim((string)$folderDocTypes[$folder]);
            if ($docType === '') {
                $docType = 'TNH';
            }
        }

        $normalizedRows[] = [
            'folder_key' => $folder,
            'doc_type'   => $docType
        ];
    }
}

// Remove duplicates by folder_key (last one wins)
$dedup = [];
foreach ($normalizedRows as $row) {
    $dedup[$row['folder_key']] = $row;
}
$normalizedRows = array_values($dedup);

if ($userAccess === '' || count($normalizedRows) === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid payload']);
    exit;
}

$today = date('Y-m-d H:i:s');
$Sts_Record = 'A';

$sql = "INSERT INTO [dbo].[ST_Access_User_Folder]
        (Doc_Type, EC_Owner, PC_Owner,
         CC_Owner, Class_CC_Owner, App_User_Id,
         Land_Folder, Sts_Record, UE,
         DTE, UU, DTU)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$executed = [];
$failed = [];

// Optional transaction for consistency
sqlsrv_begin_transaction($conn);

foreach ($normalizedRows as $row) {
    $folder = $row['folder_key'];
    $docType = $row['doc_type'];
    $usercc = $_SESSION['usercc'] ?? '';
    $userec = substr(trim((string)$usercc), 0, 4);
    $userpc = substr(trim((string)$usercc), 0, 7);
    $params = [
        $docType, $userec, $userpc,
        $usercc, '1', $userAccess,
        $folder, $Sts_Record, $userAccess,
        $today, $userAccess, $today
    ];

    $debugQuery = "INSERT INTO [dbo].[ST_Access_User_Folder]
                                (Doc_Type, EC_Owner, PC_Owner,
                                 CC_Owner, Class_CC_Owner, App_User_Id,
                                 Land_Folder, Sts_Record, UE,
                                 DTE, UU, DTU)
                    VALUES      ('{$docType}','{$userec}','{$userpc}',
                                '{$usercc}','1','{$userAccess}',
                                '{$folder}','{$Sts_Record}','{$userAccess}',
                                '{$today}','{$userAccess}','{$today}')";

    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        $failed[] = [
            'folder'   => $folder,
            'doc_type' => $docType,
            'query'    => $debugQuery,
            'error'    => sqlsrv_errors()
        ];
    } else {
        $executed[] = [
            'folder'   => $folder,
            'doc_type' => $docType,
            'query'    => $debugQuery
        ];
    }
}

if (count($failed) > 0) {
    sqlsrv_rollback($conn);
} else {
    sqlsrv_commit($conn);
}

echo json_encode([
    'success'  => count($failed) === 0,
    'message'  => count($failed) === 0 ? 'Access granted' : count($failed) . ' insert(s) failed',
    'executed' => $executed,
    'failed'   => $failed
]);
exit;
?>