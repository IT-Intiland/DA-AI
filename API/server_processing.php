<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
// filepath: \\int-apps02.intiland.com\laragon\www\DA_Nabil_2\API\server_processing.php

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
// $kotakab = isset($_POST['kotakab']) ? $_POST['kotakab'] : '';
$namakotakab = isset($_POST['namakotakab']) ? $_POST['namakotakab'] : '';
$loklist = isset($_POST['loklist']) ? $_POST['loklist'] : '';
$orderColumnIdx = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
$orderDir = isset($_POST['order'][0]['dir']) && $_POST['order'][0]['dir'] === 'desc' ? 'DESC' : 'ASC';
$tipedokumenlist = isset($_POST['tipedokumenlist']) ? $_POST['tipedokumenlist'] : '';
$columns = [
    0 => 'a.Land_Folder',
    // 1 => 'a.Land_Field_Map_No',
    1 => 'a.Land_SLI',
    2 => 'a.Land_Level',
    // 3 => 'a.Land_City_Kab',
    3 => 'a.Land_City_Kab_Name',
    4 => 'a.Land_Kec',
    5 => 'b.EC_Name',
    6 => 'c.Profit_Center_Name',
    7 => 'a.Land_Area',
    8 => 'a.Land_Loc_Doc',
    9 => 'a.Land_Cancel_Remarks'
];
if ($orderColumnIdx > count($columns) - 1) {
    $orderColumn = $columns[0];
} else {
    $orderColumn = $columns[$orderColumnIdx];
}


// Base query
// $sql="select a.*,b.EC_Name,c.Profit_Center_Name, d.Level_Code, d.Level_Code from Trx_Land_Header a,MST_Company b, MST_Profit_Center c ";
// 		$sql.="where a.Land_EC_Loc=b.Entity_Code and a.Land_PC_Loc=c.Profit_Center ";
// 		$sql.=" and a.Doc_Type='TNH' and a.Sts_Record='A' ";
//         $sql .= " AND a.Land_CC_Owner='" . $_SESSION['usercc'] . "' ";
// $fromWhere = "FROM Trx_Land_Header a
//     JOIN MST_Company b ON a.Land_EC_Loc = b.Entity_Code
//     JOIN MST_Profit_Center c ON a.Land_PC_Loc = c.Profit_Center
//     JOIN ST_Doc_Level d ON a.Doc_Type = d.Doc_Type AND a.Sts_Record = d.Sts_Record
//     WHERE a.Doc_Type='TNH' AND a.Sts_Record='A'";
$fromWhere = "FROM Trx_Land_Header a
    JOIN MST_Company b ON a.Land_EC_Loc = b.Entity_Code
    JOIN MST_Profit_Center c ON a.Land_PC_Loc = c.Profit_Center
    JOIN ST_Doc_Level d ON a.Doc_Type = d.Doc_Type AND a.Land_Level = D.Level_Code AND a.Sts_Record = d.Sts_Record
    WHERE a.Doc_Type='TNH' AND a.Sts_Record='A'";
    

$totalRecordsQuery = "SELECT COUNT(*) AS total FROM Trx_Land_Header WHERE Doc_Type='TNH' AND Sts_Record='A'";
$totalRecordsResult = sqlsrv_query($conn, $totalRecordsQuery);
$totalRecords = sqlsrv_fetch_array($totalRecordsResult, SQLSRV_FETCH_ASSOC)['total'];
        
$params = [];

if (!empty($_SESSION['usercc'])) {
    $fromWhere .= " AND a.Land_CC_Owner='" . $_SESSION['usercc'] . "'";
}
if (!empty($company)) {
    $fromWhere .= " AND a.Land_EC_Loc = ?";
    $params[] = $company;
}
if (!empty($project)) {
    $fromWhere .= " AND a.Land_PC_Loc = ?";
    $params[] = $project;
}
if (!empty($kecamatan)) {   
    $fromWhere .= " AND a.Land_Kec = ?";
    $params[] = $kecamatan;
}
// if (!empty($kotakab)) {
//     $fromWhere .= " AND a.Land_City_Kab = ?";
//     $params[] = $kotakab;
// }
if (!empty($namakotakab)) {
    $fromWhere .= " AND a.Land_City_Kab_Name = ?";
    $params[] = $namakotakab;
}
if (!empty($loklist)) {
    $fromWhere .= " AND a.Land_Loc_Doc = ?";
    $params[] = $loklist;
}
if (!empty($tipedokumenlist)) {
    $fromWhere .= " AND a.Land_Level = ?";
    $params[] = $tipedokumenlist;
}


$searchSql = '';
$searchParams = [];
if (!empty($searchValue)) {
    $searchSql = " AND (
        a.Land_Folder LIKE ? OR
        --a.Land_Field_Map_No LIKE ? OR
        a.Land_SLI LIKE ? OR
        a.Land_Level LIKE ? OR
        --a.Land_City_Kab LIKE ? OR
        a.Land_City_Kab_Name LIKE ? OR
        a.Land_Kec LIKE ? OR
        b.EC_Name LIKE ? OR
        c.Profit_Center_Name LIKE ? OR
        a.Land_Area LIKE ? OR
        a.Land_Loc_Doc LIKE ? OR
        a.Land_Cancel_Remarks LIKE ?
    )";
    $searchParams = array_fill(0, 12, "%$searchValue%");
}
// Total records (without search)
$totalRecordsQuery = "SELECT COUNT(*) AS total $fromWhere";
$totalRecordsResult = sqlsrv_query($conn, $totalRecordsQuery, $params);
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
$totalRecordsRow = sqlsrv_fetch_array($totalRecordsResult, SQLSRV_FETCH_ASSOC);
$totalRecords = $totalRecordsRow ? $totalRecordsRow['total'] : 0;

$totalFilteredQuery = "SELECT COUNT(*) AS total $fromWhere $searchSql";
$totalFilteredParams = array_merge($params, $searchParams);
$totalFilteredResult = sqlsrv_query($conn, $totalFilteredQuery, $totalFilteredParams);
if ($totalFilteredResult === false) {
    echo json_encode([
        'draw' => $draw,
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => [],
        'error' => sqlsrv_errors()
    ]);
    exit;
}
// $totalFiltered = sqlsrv_fetch_array($totalFilteredResult, SQLSRV_FETCH_ASSOC)['total'];
$totalFilteredRow = sqlsrv_fetch_array($totalFilteredResult, SQLSRV_FETCH_ASSOC);
$totalFiltered = $totalFilteredRow ? $totalFilteredRow['total'] : 0;
// Main data query
$sql = "SELECT 
        a.Land_Folder, a.Land_SLI, a.Land_Level, a.Land_City_Kab, a.Land_City_Kab_Name, a.Land_Kec, b.EC_Name, c.Profit_Center_Name, a.Land_Area, a.Land_Loc_Doc, a.Land_Cancel_Remarks, 
        b.EC_Name, c.Profit_Center_Name, d.Level_Name $fromWhere $searchSql";
$sql .= " ORDER BY $orderColumn $orderDir";
// INI YANG PERLU DITAMBAHKAN KETIKA ALL ENTRIES
if ($length != -1) {
    $sql .= " OFFSET $start ROWS FETCH NEXT $length ROWS ONLY";
}
// INI YANG PERLU DITAMBAHKAN KETIKA ALL ENTRIES
$queryParams = array_merge($params, $searchParams);

$result = sqlsrv_query($conn, $sql, $queryParams);
if ($result === false) {
    echo json_encode([
        'draw' => $draw,
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => [],
        'error' => sqlsrv_errors()
    ]);
    exit;
}
// Prepare data for DataTables
$data = [];
while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
    $Land_Area = $row['Land_Area'] + 0 ;
    // $landFieldMapNo = isset($row['Peta_Bidang']) ? trim((string)$row['Peta_Bidang']) : '';
    // $test = str_replace(chr( 160 ), ' ', $row['Peta_Bidang'] );
    
    // Format Land_Area as Indonesian number, then remove ',00' if present
    $formattedLandArea = number_format((float)$Land_Area, 2, ',', '.');
    if (substr($formattedLandArea, -3) === ',00') {
        $formattedLandArea = substr($formattedLandArea, 0, -3);
    }
    $data[] = [
        'Land_Folder' => isset($row['Land_Folder']) ? $row['Land_Folder'] : '',
        // 'Peta_Bidang' => $test,
        'Land_SLI' => isset($row['Land_SLI']) ? $row['Land_SLI'] : '',
        'Land_Level' => isset($row['Level_Name']) ? $row['Level_Name'] : '',
        // 'Land_City_Kab' => isset($row['Land_City_Kab']) ? $row['Land_City_Kab'] : '',
         'Land_City_Kab_Name' => 
        (isset($row['Land_City_Kab']) ? $row['Land_City_Kab'] : '') . ' ' .
        (isset($row['Land_City_Kab_Name']) ? $row['Land_City_Kab_Name'] : ''),
        'Land_Kec' => isset($row['Land_Kec']) ? $row['Land_Kec'] : '',
        'EC_Name' => isset($row['EC_Name']) ? $row['EC_Name'] : '',
        'Profit_Center_Name' => isset($row['Profit_Center_Name']) ? $row['Profit_Center_Name'] : '',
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
    // 'debug_sql' => $sql,
    // 'debug_params' => $queryParams
    // ENABLE INI JIKA INGIN LIHAT RETURN QUERY DI CONSOLE
];
echo json_encode($response);
exit;
?>