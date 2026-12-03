<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include_once '../conn.php';

if ($conn === false) {
    die(json_encode(['error' => 'Database connection failed.']));
}
$userCC=$_SESSION["usercc"];
// Get parameters from DataTables
$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 0;
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$searchValue = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';
$AT_User = isset($_POST['AT_User']) ? $_POST['AT_User'] : '';
$Doc_Code = isset($_POST['Doc_Code']) ? $_POST['Doc_Code'] : '';
// $AT_Date = isset($_POST['AT_Date']) ? $_POST['AT_Date'] : '';
$datefrom = isset($_POST['datefrom']) ? $_POST['datefrom'] : '';
$dateto = isset($_POST['dateto']) ? $_POST['dateto'] : '';
$orderColumnIdx = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
$orderDir = isset($_POST['order'][0]['dir']) && in_array(strtoupper((string)$_POST['order'][0]['dir']), ['ASC','DESC']) ? $_POST['order'][0]['dir'] : 'ASC';

$columns = [
    0 => 'Doc_Code',
    1 => 'AT_User',
    2 => 'AT_DB_Name',
    3 => 'AT_Table_Name',
    4 => 'AT_Host',
    5 => 'AT_Date',
    6 => 'AT_Action'
];
$orderColumn = $columns[($orderColumnIdx > count($columns) - 1) ? 0 : $orderColumnIdx];

$fromWhere = "FROM Trx_DA_Audit_Trail WHERE CC_Data='$userCC' AND Sts_Record='A'";
$params = [];

if (!empty($AT_User)) {
    $fromWhere .= " AND AT_User = ?";
    $params[] = $AT_User;
}
if (!empty($Doc_Code)) {
    $fromWhere .= " AND Doc_Code = ?";
    $params[] = $Doc_Code;
}
if (!empty($dateto) && strlen($dateto) === 10) { // format: YYYY-MM-DD
    $dateto .= ' 23:59:59';
}
if (!empty($datefrom)) {
    $fromWhere .= " AND AT_Date >= ?";
    $params[] = $datefrom;
}
if (!empty($dateto)) {
    $fromWhere .= " AND AT_Date <= ?";
    $params[] = $dateto;
}

// Search
$searchSql = '';
$searchParams = [];
if (!empty($searchValue)) {
    $searchSql = " AND (
        Doc_Code LIKE ? OR
        AT_User LIKE ? OR
        AT_DB_Name LIKE ? OR
        AT_Table_Name LIKE ? OR
        AT_Host LIKE ? OR
        AT_Date LIKE ? OR
        AT_Action LIKE ?
    )";
    $searchParams = array_fill(0, 7, "%$searchValue%");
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

// Total filtered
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
$totalFilteredRow = sqlsrv_fetch_array($totalFilteredResult, SQLSRV_FETCH_ASSOC);
$totalFiltered = $totalFilteredRow ? $totalFilteredRow['total'] : 0;

// Main data query
$sql = "SELECT Doc_Code, AT_User, AT_DB_Name, AT_Table_Name, AT_Host, AT_Date, AT_Action $fromWhere $searchSql";
$sql .= " ORDER BY $orderColumn $orderDir ";
if ($length != -1) {
    $sql .= " OFFSET $start ROWS FETCH NEXT $length ROWS ONLY";
}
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
        $at_date = '';
    if (isset($row['AT_Date']) && $row['AT_Date'] instanceof DateTime) {
        $at_date = $row['AT_Date']->format('Y-m-d H:i:s');
    } elseif (isset($row['AT_Date'])) {
        $at_date = $row['AT_Date'];
    }
    $data[] = [
        'Doc_Code' => isset($row['Doc_Code']) ? $row['Doc_Code'] : '',
        'AT_User' => isset($row['AT_User']) ? $row['AT_User'] : '',
        'AT_DB_Name' => isset($row['AT_DB_Name']) ? $row['AT_DB_Name'] : '',
        'AT_Table_Name' => isset($row['AT_Table_Name']) ? $row['AT_Table_Name'] : '',
        'AT_Host' => isset($row['AT_Host']) ? $row['AT_Host'] : '',
        'AT_Date' => $at_date,
        'AT_Action' => isset($row['AT_Action']) ? $row['AT_Action'] : '',
    ];
}

// Return JSON response
$response = [
    'draw' => $draw,
    'recordsTotal' => intval($totalRecords),
    'recordsFiltered' => intval($totalFiltered),
    'data' => $data,
    // Uncomment below for debugging
    'debug_sql' => $sql,
    'debug_params' => $queryParams
];
echo json_encode($response);
exit;
?>