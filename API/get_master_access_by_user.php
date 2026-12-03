<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include_once '../conn.php'; // Include your database connection

// Check if $conn is initialized
if ($conn === false) {
    die(json_encode(['error' => 'Database connection failed.']));
}

// Get parameters from DataTables
$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 0;
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$searchValue = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';
$orderColumnIdx = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
$orderDir = isset($_POST['order'][0]['dir']) && $_POST['order'][0]['dir'] === 'desc' ? 'DESC' : 'ASC';
$get_user_access = isset($_POST['user_access']) ? $_POST['user_access'] : '';
$user=$_SESSION['userid'];

$columns = [
    0 => 'no',
    1 => 'Doc_Type',
    2 => 'Land_Folder',
];

$orderColumn = ($orderColumnIdx > count($columns) - 1) ? $columns[0] : $columns[$orderColumnIdx];

// Prepare stored procedure parameters
$spParams = [
];

// Execute stored procedure for total records
$totalRecordsQuery = "SELECT * FROM [dbo].[ST_Access_User_Folder] WHERE App_User_Id='$get_user_access' AND Sts_Record='A'";
$totalRecordsParams = array_values($spParams);
$totalRecordsResult = sqlsrv_query($conn, $totalRecordsQuery, $totalRecordsParams);

if ($totalRecordsResult === false) {
    echo json_encode([
        'draw' => $draw,
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => [],
        'error' => sqlsrv_errors()
    ]);
    exit;
}

// Count total records without search
$totalRecords = 0;
$allData = [];
while ($row = sqlsrv_fetch_array($totalRecordsResult, SQLSRV_FETCH_ASSOC)) {
    $allData[] = $row;
    $totalRecords++;
}

// Apply search filter to allData
$filteredData = $allData;
if (!empty($searchValue)) {
    $filteredData = array_filter($allData, function($row) use ($searchValue) {
        $searchFields = [
            $row['Doc_Type'] ?? '',
            $row['Land_Folder'] ?? '',
        ];
        
        foreach ($searchFields as $field) {
            if (stripos($field, $searchValue) !== false) {
                return true;
            }
        }
        return false;
    });
}

$totalFiltered = count($filteredData);

// Apply sorting
usort($filteredData, function($a, $b) use ($orderColumn, $orderDir) {
    $valueA = $a[$orderColumn] ?? '';
    $valueB = $b[$orderColumn] ?? '';
    
    if ($orderDir === 'DESC') {
        return strcasecmp($valueB, $valueA);
    } else {
        return strcasecmp($valueA, $valueB);
    }
});

// Apply pagination
$paginatedData = array_slice($filteredData, $start, $length === -1 ? null : $length);

// Prepare data for DataTables
$data = [];
$no = $start + 1;
foreach ($paginatedData as $row) {
    $data[] = [
        'no' => $no++,
        'Doc_Type' => isset($row['Doc_Type']) ? $row['Doc_Type'] : '',
        'Land_Folder' => isset($row['Land_Folder']) ? $row['Land_Folder'] : '',
        'actions' => '<button class="btn btn-default del-access" data-folder="'.htmlspecialchars((string)$row['Land_Folder'], ENT_QUOTES, 'UTF-8').'" data-doctype="'.htmlspecialchars((string)$row['Doc_Type'], ENT_QUOTES, 'UTF-8').'" title="Delete"><i class="fas fa-trash-alt"></i></button>'
    ];
}

// Return JSON response
$response = [
    'draw' => $draw,
    'recordsTotal' => intval($totalRecords),
    'recordsFiltered' => intval($totalFiltered),
    'data' => $data,

    // ENABLE INI JIKA INGIN LIHAT RETURN QUERY DI CONSOLE
    'debug_sql' => $totalRecordsQuery,
    'debug_params' => $totalRecordsParams
    // ENABLE INI JIKA INGIN LIHAT RETURN QUERY DI CONSOLE
];
echo json_encode($response);
exit;
?>