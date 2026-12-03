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
    2 => 'Land_Doc_No_DKM',
    3 => 'Owner_Name',
    4 => 'Land_City_Kab_Name',
    5 => 'Land_Kec',
    6 => 'Land_EC_Loc_Name',
    7 => 'Land_PC_Loc_Name',
    8 => 'Land_Area',
    9 => 'Land_Loc_Doc',
    10 => 'Land_Cancel_Remarks'
];

$orderColumn = ($orderColumnIdx > count($columns) - 1) ? $columns[0] : $columns[$orderColumnIdx];

// Prepare stored procedure parameters
$spParams = [
    'EC' => 'ID01', // Entity Code
    'PC' => 'ID01001', // Profit Center
    'CC' => $_SESSION['usercc'] ?? '',
    'Doc_Type' => 'TNH',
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

// Apply search filter to allData
$filteredData = $allData;
if (!empty($searchValue)) {
    $filteredData = array_filter($allData, function($row) use ($searchValue) {
        $searchFields = [
            $row['Land_Folder'] ?? '',
            $row['Land_SLI'] ?? '',
            $row['Land_Doc_No_DKM'] ?? '',
            $row['Owner_Name'] ?? '',
            $row['Land_City_Kab_Name'] ?? '',
            $row['Land_Kec'] ?? '',
            $row['Land_EC_Loc_Name'] ?? '',
            $row['Land_PC_Loc_Name'] ?? '',
            $row['Land_Area'] ?? '',
            $row['Land_Loc_Doc'] ?? '',
            $row['Land_Cancel_Remarks'] ?? ''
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
foreach ($paginatedData as $row) {
    $Land_Area = $row['Land_Area'] + 0;
    
    // Format Land_Area as Indonesian number, then remove ',00' if present
    $formattedLandArea = number_format($Land_Area, 2, ',', '.');
    if (substr($formattedLandArea, -3) === ',00') {
        $formattedLandArea = substr($formattedLandArea, 0, -3);
    }
    
    $data[] = [
        'Land_Folder' => isset($row['Land_Folder']) ? $row['Land_Folder'] : '',
        'Land_SLI' => isset($row['Land_SLI']) ? $row['Land_SLI'] : '',
        'Land_Doc_No_DKM' => isset($row['Land_Doc_No_DKM']) ? $row['Land_Doc_No_DKM'] : '',
        'Owner_Name' => isset($row['Owner_Name']) ? $row['Owner_Name'] : '',
        'Land_City_Kab_Name' => 
            (isset($row['Land_City_Kab']) ? $row['Land_City_Kab'] : '') . ' ' .
            (isset($row['Land_City_Kab_Name']) ? $row['Land_City_Kab_Name'] : ''),
        'Land_Kec' => isset($row['Land_Kec']) ? $row['Land_Kec'] : '',
        'Land_EC_Loc_Name' => isset($row['Land_EC_Loc_Name']) ? $row['Land_EC_Loc_Name'] : '',
        'Land_PC_Loc_Name' => isset($row['Land_PC_Loc_Name']) ? $row['Land_PC_Loc_Name'] : '',
        'Land_Area' => $formattedLandArea,
        'Land_Loc_Doc' => isset($row['Land_Loc_Doc']) ? $row['Land_Loc_Doc'] : '',
        'Land_Cancel_Remarks' => isset($row['Land_Cancel_Remarks']) ? $row['Land_Cancel_Remarks'] : '',
        'actions' => '<button class="btn btn-default edittanah" onclick="window.open(\'?pg=datatanahdetail/edit/' . (isset($row['Land_Folder']) ? $row['Land_Folder'] : '') . '\',\'_blank\')" title="Edit"><i class="fas fa-edit"></i></button>
                      <button class="btn btn-default deltanah" title="Delete"><i class="fas fa-trash-alt"></i></button>'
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