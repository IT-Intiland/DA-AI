<?php require_once __DIR__ . '/../env.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Get filter parameters from GET
$company = $_GET['company'] ?? '';
$project = $_GET['project'] ?? '';
$kecamatan = $_GET['kecamatan'] ?? '';
$namakotakab = $_GET['namakotakab'] ?? '';
$loklist = $_GET['loklist'] ?? '';
$tipedokumenlist = $_GET['tipedokumenlist'] ?? '';
$searchValue = $_GET['search']['value'] ?? '';

// Connect to your database
try {
    $conn = new PDO("sqlsrv:Server=" . env('DB_HOST') . ";Database=" . env('DB_NAME'), env('DB_USER'), env('DB_PASS'));
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('DB Connection failed: ' . $e->getMessage());
}

// Build WHERE clause based on filters
$where = "a.Doc_Type='TNH' AND a.Sts_Record='A'";
$params = [];

if ($company !== '') {
    $where .= " AND a.Land_EC_Loc = ?";
    $params[] = $company;
}
if ($project !== '') {
    $where .= " AND a.Land_PC_Loc = ?";
    $params[] = $project;
}
if ($kecamatan !== '') {
    $where .= " AND a.Land_Kec = ?";
    $params[] = $kecamatan;
}
if ($namakotakab !== '') {
    $where .= " AND a.Land_City_Kab_Name = ?";
    $params[] = $namakotakab;
}
if ($loklist !== '') {
    $where .= " AND a.Land_Loc_Doc = ?";
    $params[] = $loklist;
}
if ($tipedokumenlist !== '') {
    $where .= " AND a.Land_Level = ?";
    $params[] = $tipedokumenlist;
}

// Add global search if present
if ($searchValue !== '') {
    $where .= " AND (a.Land_Folder LIKE ? OR a.Land_Field_Map_No LIKE ? OR a.Land_SLI LIKE ? OR a.Land_Level LIKE ? OR a.Land_City_Kab LIKE ? OR a.Land_City_Kab_Name LIKE ? OR a.Land_Kec LIKE ? OR b.EC_Name LIKE ? OR c.Profit_Center_Name LIKE ? OR a.Land_Area LIKE ? OR a.Land_Loc_Doc LIKE ? OR a.Land_Cancel_Remarks LIKE ?)";
    for ($i = 0; $i < 12; $i++) {
        $params[] = '%' . $searchValue . '%';
    }
}

// Query with filters
$sql = "SELECT 
        a.Land_Folder, a.Land_Field_Map_No AS Peta_Bidang, a.Land_SLI, a.Land_Level, a.Land_City_Kab, a.Land_City_Kab_Name, a.Land_kec, b.EC_Name, c.Profit_Center_Name, a.Land_Area, a.Land_Loc_Doc, a.Land_Cancel_Remarks
        FROM Trx_Land_Header a
            JOIN MST_Company b          ON a.Land_EC_Loc = b.Entity_Code
            JOIN MST_Profit_Center c    ON a.Land_PC_Loc = c.Profit_Center
            JOIN ST_Doc_Level d         ON a.Doc_Type = d.Doc_Type AND a.Land_Level = D.Level_Code AND a.Sts_Record = d.Sts_Record
        WHERE $where";

$stmt = $conn->prepare($sql);
$stmt->execute($params);

// Fetch all filtered data
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($data)) {
    die('No data found for export. Check your database or filters.');
}

// Create spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$fieldAliases = [
    'Land_Folder'        => 'ID',
    'Peta_Bidang'        => 'No Peta Bidang',
    'Land_SLI'           => 'SLI',
    'Land_Level'         => 'Tipe Dokumen',
    'Land_City_Kab'      => 'Kota/Kab',
    'Land_City_Kab_Name' => 'Nama Kota/Kab',
    'Land_kec'           => 'Kecamatan',
    'EC_Name'            => 'PT',
    'Profit_Center_Name' => 'Proyek',
    'Land_Area'          => 'Luas',
    'Land_Loc_Doc'       => 'Lokasi',
    'Land_Cancel_Remarks'=> 'Remarks'
];

// Write header with aliases
$headers = array_keys($data[0]);
foreach ($headers as $col => $header) {
    $alias = isset($fieldAliases[$header]) ? $fieldAliases[$header] : $header;
    $sheet->setCellValueByColumnAndRow($col + 1, 1, $alias);
}

// Write data
$rowNum = 2;
foreach ($data as $row) {
    $colNum = 1;
    foreach ($headers as $header) {
        $sheet->setCellValueByColumnAndRow($colNum, $rowNum, $row[$header]);
        $colNum++;
    }
    $rowNum++;
}

// Output Excel file
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="doctanahlist_export.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>