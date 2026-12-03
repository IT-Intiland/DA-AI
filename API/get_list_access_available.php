<?php
// session_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

ini_set('display_errors', 1);
error_reporting(E_ALL);

include_once '../conn.php';

// Check if $conn is initialized
if ($conn === false) {
    die(json_encode(['error' => 'Database connection failed.']));
}

// Get parameters from DataTables
$company = isset($_POST['company']) ? trim((string)$_POST['company']) : '';
$project = isset($_POST['project']) ? trim((string)$_POST['project']) : '';
$kecamatan = isset($_POST['kecamatan']) ? trim((string)$_POST['kecamatan']) : '';
$namakotakab = isset($_POST['namakotakab']) ? trim((string)$_POST['namakotakab']) : '';
$loklist = isset($_POST['loklist']) ? trim((string)$_POST['loklist']) : '';
$tipedokumenlist = isset($_POST['tipedokumenlist']) ? trim((string)$_POST['tipedokumenlist']) : '';
if ($tipedokumenlist === '' && isset($_POST['tipedokumelist'])) {
    $tipedokumenlist = trim((string)$_POST['tipedokumelist']);
}

$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 0;
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$searchValue = isset($_POST['search']['value']) ? trim((string)$_POST['search']['value']) : '';
$orderColumnIdx = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
$orderDir = (isset($_POST['order'][0]['dir']) && strtolower((string)$_POST['order'][0]['dir']) === 'desc') ? 'DESC' : 'ASC';
$get_user_access = isset($_POST['user_access']) ? trim((string)$_POST['user_access']) : '';
$tipedokumenlist = isset($_POST['tipedokumenlist']) ? trim((string)$_POST['tipedokumenlist']) : '';
$user = isset($_SESSION['userid']) ? $_SESSION['userid'] : '';

// DataTables column map (fix duplicate index)
$columns = [
    0 => 'Doc_Type',
    1 => 'Land_Folder',
    2 => 'Land_City_Kab_Name',
    3 => 'Land_Kec',
    4 => 'Land_EC_Loc',
    5 => 'Land_PC_Loc',
];

$orderColumn = isset($columns[$orderColumnIdx]) ? $columns[$orderColumnIdx] : 'Doc_Type';

$CC_Owner = isset($_SESSION['usercc']) ? $_SESSION['usercc'] : '';
$EC_Owner = substr($CC_Owner, 0, 4);
$PC_Owner = substr($CC_Owner, 0, 7);

// Base query + params (parameterized)
$totalRecordsQuery = "SELECT * FROM [dbo].[DA_Fn_List_Folder_User_Access](?, ?, ?, ?)";
$totalRecordsParams = [$EC_Owner, $PC_Owner, $CC_Owner, $get_user_access];

// Dynamic WHERE condition (only when filter has value)
$where = [];

if ($company !== '') {
    $where[] = "Land_EC_Loc = ?";
    $totalRecordsParams[] = $company;
}

if ($project !== '') {
    $where[] = "Land_PC_Loc = ?";
    $totalRecordsParams[] = $project;
}

if ($kecamatan !== '') {
    $where[] = "Land_Kec = ?";
    $totalRecordsParams[] = $kecamatan;
}

if ($namakotakab !== '') {
    $where[] = "Land_City_Kab_Name = ?";
    $totalRecordsParams[] = $namakotakab;
}

if ($loklist !== '') {
    $where[] = "Land_Folder = ?";
    $totalRecordsParams[] = $loklist;
}

if ($tipedokumenlist !== '') {
    $where[] = "Doc_Type = ?";
    $totalRecordsParams[] = $tipedokumenlist;
}

if (!empty($where)) {
    $totalRecordsQuery .= " WHERE " . implode(" AND ", $where);
}

$totalRecordsResult = sqlsrv_query($conn, $totalRecordsQuery, $totalRecordsParams);

if ($totalRecordsResult === false) {
    echo json_encode([
        'draw' => $draw,
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => [],
        'error' => sqlsrv_errors(),
    ]);
    exit;
}

// Count total records (after fixed filters)
$totalRecords = 0;
$allData = [];
while ($row = sqlsrv_fetch_array($totalRecordsResult, SQLSRV_FETCH_ASSOC)) {
    $allData[] = $row;
    $totalRecords++;
}

// Apply DataTables search to allData
$filteredData = $allData;
if ($searchValue !== '') {
    $filteredData = array_filter($allData, function ($row) use ($searchValue) {
        $searchFields = [
            isset($row['Doc_Type']) ? (string)$row['Doc_Type'] : '',
            isset($row['Land_Folder']) ? (string)$row['Land_Folder'] : '',
            isset($row['Land_City_Kab_Name']) ? (string)$row['Land_City_Kab_Name'] : '',
            isset($row['Land_Kec']) ? (string)$row['Land_Kec'] : '',
            isset($row['Land_EC_Loc_Name']) ? (string)$row['Land_EC_Loc_Name'] : '',
            isset($row['Land_PC_Loc_Name']) ? (string)$row['Land_PC_Loc_Name'] : '',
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
usort($filteredData, function ($a, $b) use ($orderColumn, $orderDir) {
    $valueA = isset($a[$orderColumn]) ? (string)$a[$orderColumn] : '';
    $valueB = isset($b[$orderColumn]) ? (string)$b[$orderColumn] : '';

    $cmp = strcasecmp($valueA, $valueB);
    return ($orderDir === 'DESC') ? -$cmp : $cmp;
});

// Apply pagination
$paginatedData = ($length === -1) ? $filteredData : array_slice($filteredData, $start, $length);

// Prepare data for DataTables
$data = [];
$no = $start + 1;

foreach ($paginatedData as $row) {
    $accessKey = isset($row['Land_Folder']) ? (string)$row['Land_Folder'] : '';
    $accessKeyEscaped = htmlspecialchars($accessKey, ENT_QUOTES, 'UTF-8');
    $data[] = [
        'no' => $no++,
        'Doc_Type' => isset($row['Doc_Type']) ? $row['Doc_Type'] : '',
        'Land_Folder' => isset($row['Land_Folder']) ? $row['Land_Folder'] : '',
        'Land_City_Kab_Name' => isset($row['Land_City_Kab_Name']) ? $row['Land_City_Kab_Name'] : '',
        'Land_Kec' => isset($row['Land_Kec']) ? $row['Land_Kec'] : '',
        'Land_EC_Loc_Name' => isset($row['Land_EC_Loc_Name']) ? $row['Land_EC_Loc_Name'] : '',
        'Land_PC_Loc_Name' => isset($row['Land_PC_Loc_Name']) ? $row['Land_PC_Loc_Name'] : '',
        'actions' => '<input type="checkbox" class="row-access-check" data-key="' . $accessKeyEscaped . '" data-doctype="' . htmlspecialchars((string)($row['Doc_Type'] ?? ''), ENT_QUOTES, 'UTF-8') . '">'
    ];
}

// Return JSON response
$response = [
    'draw' => $draw,
    'recordsTotal' => intval($totalRecords),
    'recordsFiltered' => intval($totalFiltered),
    'data' => $data,

    // Enable these for debugging
    'debug_sql' => $totalRecordsQuery,
    'debug_params' => $totalRecordsParams
];

echo json_encode($response);
exit;
?>