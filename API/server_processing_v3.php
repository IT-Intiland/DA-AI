<?php
// This endpoint returns JSON to DataTables - any PHP notice/warning echoed into the
// output (display_errors=1 does this app-wide) corrupts the response and DataTables
// reports "Invalid JSON response". Keep errors logged, but never printed here.
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// If a fatal error happens anywhere below, PHP would otherwise send a blank/HTML
// 500 response and DataTables reports a bare "Ajax error" with no detail. Catch it
// here and emit a real JSON body instead, with the actual error message, so the
// table can still render an error state and we can see what broke.
register_shutdown_function(function () {
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR], true)) {
        if (!headers_sent()) {
            http_response_code(200);
            header('Content-Type: application/json');
        }
        echo json_encode([
            'draw' => 0,
            'recordsTotal' => 0,
            'recordsFiltered' => 0,
            'data' => [],
            'error' => 'Fatal error: ' . $error['message'] . ' in ' . $error['file'] . ' on line ' . $error['line']
        ]);
    }
});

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
$company = isset($_POST['company']) ? $_POST['company'] : '';
$project = isset($_POST['project']) ? $_POST['project'] : '';
$kecamatan = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : '';
$namakotakab = isset($_POST['namakotakab']) ? $_POST['namakotakab'] : '';
$loklist = isset($_POST['loklist']) ? $_POST['loklist'] : '';
$tipedokumenlist = isset($_POST['tipedokumenlist']) ? $_POST['tipedokumenlist'] : '';
$orderColumnIdx = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
$orderDir = isset($_POST['order'][0]['dir']) && $_POST['order'][0]['dir'] === 'desc' ? 'DESC' : 'ASC';
$user=$_SESSION['userid'];

$columns = [
    0 => 'Land_Folder',
    1 => 'Land_SLI',
    2 => 'Land_EC_Loc_Name',
    3 => 'Land_PC_Loc_Name',
    4 => 'Land_Doc_Group_Name',
    5 => 'Doc_Name',
    6 => 'Doc_No',
    7 => 'Land_Loc_Doc',
    8 => 'Land_Doc_Auth'
];

$orderColumn = ($orderColumnIdx > count($columns) - 1) ? $columns[0] : $columns[$orderColumnIdx];

// Prepare stored procedure parameters
$spParams = [
    'EC' => 'ID01', // Entity Code
    'PC' => 'ID01001', // Profit Center
    'CC' => $_SESSION['usercc'] ?? '',
    'Doc_Type' => 'PRB',
    'EC_Loc' => $company,
    'PC_Loc' => $project,
    'Kec' => $kecamatan,
    'City_Kab_Name' => $namakotakab,
    'Level_Doc' => $tipedokumenlist,
    'Loc_Doc' => $loklist,
    'User' => $user
];

// Execute stored procedure for total records
$totalRecordsQuery = "EXEC [dbo].[DA_SP_List_Land_Header] ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?";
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

// Per-column search (used by the Company/Project/ID select2 filters via columns(x).search(value).draw())
$columnSearch = [];
if (isset($_POST['columns']) && is_array($_POST['columns'])) {
    foreach ($_POST['columns'] as $idx => $col) {
        $val = isset($col['search']['value']) ? trim($col['search']['value']) : '';
        if ($val !== '' && isset($columns[$idx])) {
            $columnSearch[$columns[$idx]] = $val;
        }
    }
}

// Apply per-column search filter to allData
$filteredData = $allData;
if (!empty($columnSearch)) {
    $filteredData = array_filter($filteredData, function($row) use ($columnSearch) {
        foreach ($columnSearch as $field => $val) {
            if (stripos($row[$field] ?? '', $val) === false) {
                return false;
            }
        }
        return true;
    });
}

// Apply global search filter to the already column-filtered data
if (!empty($searchValue)) {
    $filteredData = array_filter($filteredData, function($row) use ($searchValue) {
        $searchFields = [
            $row['Land_Folder'] ?? '',
            $row['Land_SLI'] ?? '',
            $row['Land_EC_Loc_Name'] ?? '',
            $row['Land_PC_Loc_Name'] ?? '',
            $row['Land_Doc_Group_Name'] ?? '',
            $row['Doc_Name'] ?? '',
            $row['Doc_No'] ?? '',
            $row['Land_Loc_Doc'] ?? '',
            $row['Land_Doc_Auth'] ?? ''
        ];
        
        foreach ($searchFields as $field) {
            if (stripos((string)$field, $searchValue) !== false) {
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
foreach ($paginatedData as $row) {
    $data[] = [
        'Land_Folder' => isset($row['Land_Folder']) ? $row['Land_Folder'] : '',
        'Land_SLI' => isset($row['Land_SLI']) ? $row['Land_SLI'] : '',
        'Land_EC_Loc_Name' => isset($row['Land_EC_Loc_Name']) ? $row['Land_EC_Loc_Name'] : '-',
        'Land_PC_Loc_Name' => isset($row['Land_PC_Loc_Name']) ? $row['Land_PC_Loc_Name'] : '-',
        'Land_Doc_Group_Name' => isset($row['Land_Doc_Group_Name']) ? $row['Land_Doc_Group_Name'] : '-',
        'DocName' => isset($row['Doc_Name']) ? $row['Doc_Name'] : '-',
        'DocNo' => isset($row['Doc_No']) ? $row['Doc_No'] : '-',
        'Land_Loc_Doc' => isset($row['Land_Loc_Doc']) ? $row['Land_Loc_Doc'] : '',
        'Land_Doc_Auth' => isset($row['Land_Doc_Auth']) ? $row['Land_Doc_Auth'] : '-',
        'actions' => '<button class="btn btn-default editpermitbp" onclick="window.open(\'?pg=datapermitbpdetail/edit/' . (isset($row['Land_Folder']) ? $row['Land_Folder'] : '') . '\',\'_blank\')" title="Edit"><i class="fas fa-edit"></i></button>
                      <button class="btn btn-default delpermitbp" title="Delete"><i class="fas fa-trash-alt"></i></button>'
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
    'debug_params' => $totalRecordsParams,
    'debug_first_row' => isset($allData[0]) ? array_map(function($v){
        if ($v instanceof DateTime) {
            $v = $v->format('Y-m-d H:i:s');
        } elseif (is_object($v)) {
            $v = method_exists($v, '__toString') ? (string)$v : '[object]';
        }
        if (is_string($v) && function_exists('mb_check_encoding') && !mb_check_encoding($v, 'UTF-8')) {
            $v = function_exists('mb_convert_encoding') ? mb_convert_encoding($v, 'UTF-8', 'Windows-1252') : preg_replace('/[\x80-\xFF]/', '?', $v);
        }
        return $v;
    }, $allData[0]) : null,
    'debug_columnSearch' => $columnSearch
    // ENABLE INI JIKA INGIN LIHAT RETURN QUERY DI CONSOLE
];
echo json_encode($response, defined('JSON_INVALID_UTF8_SUBSTITUTE') ? JSON_INVALID_UTF8_SUBSTITUTE : 0);
exit;
?>