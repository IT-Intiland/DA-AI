<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include_once '../conn.php';

$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 0;
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$searchValue = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';
$landCode = isset($_POST['Land_Code']) ? $_POST['Land_Code'] : '';

$allData = [];

$sql = "SELECT B.DP_Name, A.* FROM Trx_LD_Detail AS A
	    INNER JOIN ST_Group_DP_Detail AS B
			ON B.DP_Group_Code = A.DP_Group_Code AND
			   B.DP_Detail_Code = A.DP_Detail_Code
WHERE A.LD_Code=?";
$params = [$landCode];
$result = sqlsrv_query($conn, $sql, $params);

if ($result === false) {
    echo json_encode([
        'draw' => $draw,
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => []
    ]);
    exit;
}

while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
    $allData[] = [
        'Land_Folder' => $row['Land_Folder'] ?? '',
        'DP_Name' => $row['DP_Name'] ?? '',
        'Detail' => $row['Detail'] ?? '',
        'Document_Number' => $row['Document_Number'] ?? '',
        'Keterangan' => $row['Keterangan'] ?? '',
        'Tanggal_Terbit' => !empty($row['Tanggal_Terbit']) ? $row['Tanggal_Terbit']->format('d/m/Y') : '',
        'Tanggal_Expired' => !empty($row['Tanggal_Expired']) ? $row['Tanggal_Expired']->format('d/m/Y') : '',
        'Luasan' => $row['Luasan'] ?? '',
        'Attachment' => $row['Attachment'] ?? '',
        'Action' => '<button type="button" class="btn btn-sm btn-primary">View</button>'
    ];
}

$filteredData = $allData;
if ($searchValue !== '') {
    $filteredData = array_values(array_filter($allData, function ($row) use ($searchValue) {
        foreach ($row as $value) {
            if (stripos((string) $value, $searchValue) !== false) {
                return true;
            }
        }
        return false;
    }));
}

$recordsTotal = count($allData);
$recordsFiltered = count($filteredData);
$data = array_slice($filteredData, $start, $length);

echo json_encode([
    'draw' => $draw,
    'recordsTotal' => $recordsTotal,
    'recordsFiltered' => $recordsFiltered,
    'data' => $data
]);
exit;