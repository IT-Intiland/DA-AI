<?php
// Combined SLI CRUD. One SLI = Floor(2) + Cabinet(3) + Drawer(1) + Folder(3), e.g. 02A01BB00.
// Saving an SLI makes sure its Floor / Cabinet / Drawer rows exist (ST_Floor, ST_Cabinet, ST_Drawer)
// and writes the ST_Folder row, all in one transaction. Columns / keys are read from the DB catalog.
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

include_once '../conn.php'; // starts session, opens $conn (INT_AMECS)

if (empty($_SESSION['userid'])) {
	http_response_code(401);
	echo json_encode(['error' => 'Session expired. Please log in again.']);
	exit;
}
$user = $_SESSION['userid'];
// SLI data is strictly per cost center: no cost center in the session, no data
if (trim((string)($_SESSION['usercc'] ?? '')) === '') {
	http_response_code(403);
	echo json_encode(['error' => 'No cost center in your login. Log in with a cost center to use SLI.']);
	exit;
}

$TABLES = [
	'location' => ['ST_Location', 'Location'],
	'floor'    => ['ST_Floor',    'Floor'],
	'cabinet'  => ['ST_Cabinet',  'Cabinet'],
	'drawer'   => ['ST_Drawer',   'Drawer'],
	'folder'   => ['ST_Folder',   'Folder'],
];
// SLI part => [code column, offset, length]
$PARTS = [
	'floor'   => ['Floor_Code',   0, 2],
	'cabinet' => ['Cabinet_Code', 2, 3],
	'drawer'  => ['Drawer_Code',  5, 1],
	'folder'  => ['Folder_Code',  6, 3],
];
$DATE_TYPES = ['date', 'datetime', 'datetime2', 'smalldatetime', 'datetimeoffset'];
$SKIP_TYPES = ['timestamp', 'varbinary', 'binary', 'image', 'geography', 'geometry', 'hierarchyid', 'sql_variant', 'xml'];
$inTx = false;
$DEFAULT_LOC = 'JKT01';
$FOLDER_NAME_PREFIX = 'Folder Number '; // Folder_Name default = prefix + folder code (last 3 chars of the SLI)

$softFail = false; // import: errors throw so one bad row does not stop the whole file

function fail($msg, $code = 400) {
	global $conn, $inTx, $softFail;
	if ($softFail) throw new RuntimeException($msg);
	if ($inTx) { sqlsrv_rollback($conn); $inTx = false; }
	http_response_code($code);
	echo json_encode(['error' => $msg]);
	exit;
}

function qi($name) { // quote identifier
	return '[' . str_replace(']', ']]', $name) . ']';
}

function q($sql, $params = []) {
	global $conn;
	$st = sqlsrv_query($conn, $sql, $params);
	if ($st === false) {
		$e = sqlsrv_errors();
		$msg = $e ? preg_replace('/^(\[[^\]]*\])+/', '', $e[0]['message']) : 'Database error';
		fail(trim($msg), 500);
	}
	return $st;
}

function auditKind($n) {
	if (strcasecmp($n, 'Sts_Record') === 0) return 'sts';
	if (preg_match('/^(UE|DTE)$/i', $n)) return 'create'; // user / date of entry
	if (preg_match('/^(UU|DTU)$/i', $n)) return 'update'; // user / date of last update
	if (preg_match('/^(create|insert)[a-z]*_?(by|user|usr|date|time|dt|on)/i', $n)) return 'create';
	if (preg_match('/^(update|modif|last_?(upd|mod))[a-z]*_?(by|user|usr|date|time|dt|on)/i', $n)) return 'update';
	return '';
}

function getMeta($key) {
	global $TABLES, $SKIP_TYPES;
	static $cache = []; // catalog lookups are reused (the import calls this per row)
	if (isset($cache[$key])) return $cache[$key];
	if (!isset($TABLES[$key])) fail('Unknown table.');
	$tbl = $TABLES[$key][0];
	$st = q("SELECT c.name, t.name AS type, c.max_length, c.is_nullable, c.is_identity, c.is_computed,
				CASE WHEN c.default_object_id <> 0 THEN 1 ELSE 0 END AS has_def,
				CASE WHEN EXISTS (SELECT 1 FROM sys.index_columns ic
					JOIN sys.indexes i ON i.object_id = ic.object_id AND i.index_id = ic.index_id
					WHERE i.is_primary_key = 1 AND ic.object_id = c.object_id AND ic.column_id = c.column_id) THEN 1 ELSE 0 END AS is_pk
			FROM sys.columns c JOIN sys.types t ON t.user_type_id = c.user_type_id
			WHERE c.object_id = OBJECT_ID(?) ORDER BY c.column_id", ['dbo.' . $tbl]);
	$cols = [];
	while ($r = sqlsrv_fetch_array($st, SQLSRV_FETCH_ASSOC)) {
		$len = (int)$r['max_length'];
		if (in_array($r['type'], ['nchar', 'nvarchar']) && $len > 0) $len = intdiv($len, 2);
		$cols[] = [
			'name' => $r['name'], 'type' => $r['type'], 'len' => $len,
			'nullable' => (bool)$r['is_nullable'], 'identity' => (bool)$r['is_identity'],
			'computed' => (bool)$r['is_computed'], 'hasdef' => (bool)$r['has_def'],
			'pk' => (bool)$r['is_pk'], 'skip' => in_array($r['type'], $SKIP_TYPES),
			'audit' => auditKind($r['name']),
		];
	}
	if (!$cols) fail("Table $tbl not found in database.", 404);

	$list = $form = $keycols = [];
	$haspk = false;
	foreach ($cols as $c) {
		if ($c['pk']) $haspk = true;
		if ($c['skip']) continue;
		if ($c['audit'] !== 'create' && $c['audit'] !== 'update') $list[] = $c;
		if (!$c['identity'] && !$c['computed'] && !$c['audit']) $form[] = $c;
		if ($c['pk']) $keycols[] = $c['name'];
	}
	if (!$keycols) foreach ($list as $c) $keycols[] = $c['name']; // no PK: match on the whole row
	return $cache[$key] = ['table' => $tbl, 'label' => $TABLES[$key][1], 'cols' => $cols, 'list' => $list,
			'form' => $form, 'keycols' => $keycols, 'haspk' => $haspk];
}

// actual column name in $m for $name (case-insensitive), or null
function colName($m, $name) {
	foreach ($m['cols'] as $c) if (strcasecmp($c['name'], $name) === 0) return $c['name'];
	return null;
}

// part => actual code column name, for the code columns this table really has
function codeCols($m) {
	global $PARTS;
	$o = [];
	foreach ($PARTS as $p => $d) { $n = colName($m, $d[0]); if ($n !== null) $o[$p] = $n; }
	return $o;
}

// ST_Location's own code column (its single PK column, e.g. Loc_Code); the level tables call it Location_Code
function locationPk() {
	$pk = array_values(array_filter(getMeta('location')['cols'], function ($c) { return $c['pk']; }));
	return count($pk) === 1 ? $pk[0]['name'] : null;
}

// EC / PC of a cost center, from ST_DA_CC_Owner
function ownerChain($cc) {
	static $cache = [];
	if (isset($cache[$cc])) return $cache[$cc];
	$r = sqlsrv_fetch_array(q('SELECT TOP 1 RTRIM(Loc_EC_Owner) AS ec, RTRIM(Loc_PC_Owner) AS pc FROM dbo.ST_DA_CC_Owner WHERE RTRIM(Loc_CC_Owner) = ?', [$cc]), SQLSRV_FETCH_ASSOC);
	if (!$r) fail("Cost center $cc is not set up in ST_DA_CC_Owner.");
	return $cache[$cc] = $r;
}

function checkLoc($loc) {
	static $ok = [];
	if (isset($ok[$loc])) return;
	$pk = locationPk();
	if ($pk === null || !sqlsrv_fetch_array(q('SELECT 1 FROM dbo.ST_Location WHERE ' . qi($pk) . ' = ?', [$loc]))) fail("Location $loc does not exist in ST_Location.");
	$ok[$loc] = true;
}

// Owner + location columns that, with the four SLI codes, make up the PK of every level table: column => value
function makeScope($cc, $loc) {
	global $fm, $L;
	$o = ownerChain($cc);
	$s = [];
	foreach (['EC_Owner' => $o['ec'], 'PC_Owner' => $o['pc'], 'CC_Owner' => $cc] as $n => $v) {
		if (($a = colName($fm, $n)) !== null) $s[$a] = $v;
	}
	if ($L !== null) { checkLoc($loc); $s[$L] = $loc; }
	return $s;
}

// Owner cost center of a write = the session's. A different one than the session's is refused.
function effectiveCc($asked) {
	$sess = trim((string)$_SESSION['usercc']);
	$asked = trim((string)$asked);
	if ($asked !== '' && strcasecmp($asked, $sess) !== 0) fail("Your cost center ($sess) cannot access SLI of $asked.", 403);
	return $sess;
}

function norm($v, $type) {
	if ($v instanceof DateTime) return $v->format($type === 'date' ? 'Y-m-d' : 'Y-m-d H:i:s');
	if (is_bool($v)) return $v ? 1 : 0;
	return $v;
}

// audit column -> [sql expression, param, bind?]
function auditValue($c) {
	global $user, $DATE_TYPES;
	if (in_array($c['type'], $DATE_TYPES)) return ['GETDATE()', null, false];
	$v = $c['len'] > 0 ? substr($user, 0, $c['len']) : $user;
	return ['?', $v, true];
}

// value for a NOT NULL column we have no input for (parent rows created on the fly)
function filler($c, $own) {
	global $DATE_TYPES;
	if (in_array($c['type'], $DATE_TYPES)) return ['GETDATE()', null, false];
	if (strpos($c['type'], 'char') !== false || $c['type'] === 'text' || $c['type'] === 'ntext') {
		$v = preg_match('/name|desc|remark|label|title/i', $c['name']) ? $own : '-';
		if ($c['len'] > 0) $v = substr($v, 0, $c['len']);
		return ['?', $v, true];
	}
	return ['?', 0, true];
}

function writeValue($c, $v) {
	if (is_string($v)) $v = trim($v);
	if ($v === '' && $c['nullable']) return null;
	if (is_string($v) && in_array($c['type'], ['datetime', 'smalldatetime']) && preg_match('/^\d{4}-\d\d-\d\d \d/', $v)) {
		$v = preg_replace('/ /', 'T', $v, 1); // ISO form is language independent
	}
	return $v;
}

function keyWhere($m, $key) {
	if (!is_array($key)) fail('Missing record key.');
	$parts = $params = [];
	foreach ($m['keycols'] as $k) {
		if (!array_key_exists($k, $key)) fail('Missing record key.');
		if ($key[$k] === null) { $parts[] = qi($k) . ' IS NULL'; }
		else { $parts[] = qi($k) . ' = ?'; $params[] = $key[$k]; }
	}
	return [' WHERE ' . implode(' AND ', $parts), $params];
}

function parseSli($s) {
	$s = strtoupper(trim((string)$s));
	if (!preg_match('/^[A-Z0-9]{9}$/', $s)) fail('SLI must be 9 characters (letters / digits): Floor 2 + Cabinet 3 + Drawer 1 + Folder 3, e.g. 02A01BB00.');
	global $PARTS;
	$codes = [];
	foreach ($PARTS as $p => $d) $codes[$p] = substr($s, $d[1], $d[2]);
	return $codes;
}

// WHERE on the code columns + owner/location columns ($scope) this table has -> [sql, params]
function codeWhere($cc, $codes, $m, $scope) {
	$w = $p = [];
	foreach ($cc as $part => $actual) { $w[] = qi($actual) . ' = ?'; $p[] = $codes[$part]; }
	foreach ($scope as $n => $v) {
		if (($a = colName($m, $n)) === null) continue;
		$w[] = qi($a) . ' = ?'; $p[] = $v;
	}
	return [' WHERE ' . implode(' AND ', $w), $p];
}

// Insert the row for this level if it is missing. $scope = owner/location values (see makeScope),
// $data = extra values keyed by column name. Returns true when a row was created.
function ensureRow($lvl, $codes, $scope, $data = []) {
	$m = getMeta($lvl);
	$cc = codeCols($m);
	if (!isset($cc[$lvl])) fail($m['table'] . ' has no ' . $GLOBALS['PARTS'][$lvl][0] . ' column.');
	list($w, $wp) = codeWhere($cc, $codes, $m, $scope);
	if (sqlsrv_fetch_array(q('SELECT 1 FROM dbo.' . qi($m['table']) . $w, $wp))) return false;

	$cols = $ph = $params = $used = [];
	$add = function ($name, $expr, $param, $bind) use (&$cols, &$ph, &$params, &$used) {
		$cols[] = qi($name); $ph[] = $expr; $used[strtolower($name)] = true;
		if ($bind) $params[] = $param;
	};
	foreach ($cc as $part => $actual) $add($actual, '?', $codes[$part], true);
	foreach ($scope as $n => $v) { if (($a = colName($m, $n)) !== null) $add($a, '?', $v, true); }
	foreach ($m['form'] as $c) {
		if (isset($used[strtolower($c['name'])]) || !array_key_exists($c['name'], $data)) continue;
		$add($c['name'], '?', writeValue($c, $data[$c['name']]), true);
	}
	foreach ($m['cols'] as $c) {
		if ($c['skip'] || $c['identity'] || $c['computed'] || isset($used[strtolower($c['name'])])) continue;
		if ($c['audit'] === 'sts') { $add($c['name'], '?', 'A', true); continue; }
		if ($c['audit']) { list($e, $v, $b) = auditValue($c); $add($c['name'], $e, $v, $b); continue; }
		if (!$c['nullable'] && !$c['hasdef']) { list($e, $v, $b) = filler($c, $codes[$lvl]); $add($c['name'], $e, $v, $b); }
	}
	q('INSERT INTO dbo.' . qi($m['table']) . ' (' . implode(',', $cols) . ') VALUES (' . implode(',', $ph) . ')', $params);
	return true;
}

$action = $_POST['action'] ?? '';
$fm = getMeta('folder');
$fcc = codeCols($fm);
if (count($fcc) !== 4) fail('ST_Folder must have Floor_Code, Cabinet_Code, Drawer_Code and Folder_Code columns.', 500);
$L = null; // location code column on ST_Folder (Location_Code)
foreach ($fm['cols'] as $c) if (preg_match('/^(DA_)?Loc(ation)?_?Code$/i', $c['name'])) { $L = $c['name']; break; }
$locFolder = $L;
$ownCC = colName($fm, 'CC_Owner');
if ($ownCC === null) fail('ST_Folder has no CC_Owner column.', 500);
// owner + location columns: part of the PK, set by the server, never form fields
$scopeNames = array_map('strtolower', array_filter([colName($fm, 'EC_Owner'), colName($fm, 'PC_Owner'), $ownCC, $locFolder]));
$ftbl = 'dbo.' . qi($fm['table']);
$stsCol = colName($fm, 'Sts_Record');
if ($stsCol === null) fail('ST_Folder has no Sts_Record column, so records cannot be flagged as deleted.', 500);


// SET list for the ST_Folder row: SLI parts, location, form fields, update-audit columns
function folderSets($codes, $loc, $data) {
	global $fm, $fcc, $locFolder;
	$sets = $params = [];
	foreach ($fcc as $part => $actual) { $sets[] = qi($actual) . ' = ?'; $params[] = $codes[$part]; }
	if ($locFolder !== null && $loc !== '') { $sets[] = qi($locFolder) . ' = ?'; $params[] = $loc; }
	$codeNames = array_map('strtolower', array_values($fcc));
	foreach ($fm['form'] as $c) {
		if (!array_key_exists($c['name'], $data) || ($c['pk'] && $fm['haspk'])) continue;
		if (in_array(strtolower($c['name']), $codeNames)) continue;
		if ($locFolder !== null && strcasecmp($c['name'], $locFolder) === 0) continue;
		$sets[] = qi($c['name']) . ' = ?';
		$params[] = writeValue($c, $data[$c['name']]);
	}
	foreach ($fm['cols'] as $c) {
		if ($c['skip'] || $c['identity'] || $c['computed'] || $c['audit'] !== 'update') continue;
		list($e, $v, $b) = auditValue($c);
		$sets[] = qi($c['name']) . ' = ' . $e;
		if ($b) $params[] = $v;
	}
	return [$sets, $params];
}
// filter key => [label, ST_Folder column]
function filterCols() {
	global $fcc, $locFolder, $ownCC;
	$o = [];
	if ($locFolder !== null) $o['loc'] = ['Location Code', $locFolder];
	$o['floor'] = ['Floor Code', $fcc['floor']];
	$o['cabinet'] = ['Cabinet Code', $fcc['cabinet']];
	return $o;
}
$sliExpr = 'CONCAT(' . implode(',', array_map(function ($n) { return 'RTRIM(' . qi($n) . ')'; }, array_values($fcc))) . ')';

// Excel import sources: key => [sheet name, cost center it belongs to]. A user with a cost center in the session
// may only import the source of that cost center; without one, every source is allowed.
$IMPORT_SOURCES = ['550' => ['ST_SLI_Source_550', 'ID01001550'], '710' => ['ST_SLI_Source_710', 'ID01001710']];
function allowedImports() {
	global $IMPORT_SOURCES;
	$cc = trim((string)($_SESSION['usercc'] ?? ''));
	return array_keys(array_filter($IMPORT_SOURCES, function ($s) use ($cc) { return $cc === '' || $s[1] === $cc; }));
}

// Logged-in cost center ($_SESSION['usercc'], chosen at login) -> [sql condition, param], or null when the session has none.
// Only the ST_Folder rows owned by that cost center are visible.
function ccCond() {
	global $ownCC;
	$cc = trim((string)($_SESSION['usercc'] ?? ''));
	if ($cc === '') return null;
	return ['RTRIM(' . qi($ownCC) . ') = ?', $cc];
}

switch ($action) {
	case 'meta':
		// extra fields = ST_Folder editable columns except the code, owner and location columns
		$skipNames = array_merge($scopeNames, array_map('strtolower', array_values($fcc)));
		$extra = array_values(array_filter($fm['form'], function ($c) use ($skipNames) { return !in_array(strtolower($c['name']), $skipNames); }));

		$loc = null;
		if ($L !== null) {
			$lm = getMeta('location');
			$opts = [];
			if (($lcol = locationPk()) !== null) { // dropdown from ST_Location, else free text
				$label = null;
				foreach ($lm['list'] as $c) if (strcasecmp($c['name'], $lcol) !== 0 && strpos($c['type'], 'char') !== false && $c['audit'] === '') { $label = $c['name']; break; }
				$stsL = colName($lm, 'Sts_Record');
				$st = q('SELECT ' . qi($lcol) . ' AS v' . ($label ? ', ' . qi($label) . ' AS t' : '') . ' FROM dbo.' . qi($lm['table']) . ($stsL ? ' WHERE ' . qi($stsL) . " = 'A'" : '') . ' ORDER BY ' . qi($lcol));
				while ($r = sqlsrv_fetch_array($st, SQLSRV_FETCH_ASSOC)) {
					$v = trim((string)$r['v']);
					$opts[] = ['value' => $v, 'text' => $label && trim((string)$r['t']) !== '' ? $v . ' - ' . trim((string)$r['t']) : $v];
				}
			}
			$loc = ['name' => $L, 'options' => $opts];
		}
		// grid filters: Location / Floor / Cabinet code, options = values present in ST_Folder
		$locText = [];
		if ($loc) foreach ($loc['options'] as $o) $locText[$o['value']] = $o['text'];
		$filters = [];
		$ccf = ccCond(); // options follow the logged-in cost center
		foreach (filterCols() as $k => $f) {
			$opts = [];
			$st = q('SELECT DISTINCT RTRIM(' . qi($f[1]) . ') AS v FROM ' . $ftbl . ' WHERE ' . qi($f[1]) . ' IS NOT NULL' . ($ccf ? ' AND ' . $ccf[0] : '') . ' ORDER BY v', $ccf ? [$ccf[1]] : []);
			while ($r = sqlsrv_fetch_array($st, SQLSRV_FETCH_ASSOC)) {
				$v = (string)$r['v'];
				if ($v !== '') $opts[] = ['value' => $v, 'text' => $locText[$v] ?? $v];
			}
			$filters[] = ['key' => $k, 'label' => $f[0], 'options' => $opts];
		}
		echo json_encode(['imports' => allowedImports(), 'filters' => $filters, 'list' => $fm['list'], 'form' => $extra, 'keycols' => $fm['keycols'], 'haspk' => $fm['haspk'],
			'loc' => $loc, 'locInFolder' => $locFolder, 'defaultLoc' => $DEFAULT_LOC,
			'nameCol' => colName($fm, 'Folder_Name'), 'namePrefix' => $FOLDER_NAME_PREFIX, 'stsCol' => $stsCol], JSON_INVALID_UTF8_SUBSTITUTE);
		break;

	case 'list':
		$list = $fm['list'];
		$draw = (int)($_POST['draw'] ?? 0);
		$start = max(0, (int)($_POST['start'] ?? 0));
		$len = (int)($_POST['length'] ?? 10);
		// every row is listed, including soft-deleted ones (Sts_Record = 'X')
		$cc0 = ccCond(); // the logged-in cost center limits what exists as far as this user is concerned
		$total = (int)sqlsrv_fetch_array(q("SELECT COUNT(*) FROM $ftbl" . ($cc0 ? ' WHERE ' . $cc0[0] : ''), $cc0 ? [$cc0[1]] : []), SQLSRV_FETCH_NUMERIC)[0];

		$conds = [];
		$params = [];
		// dropdown filters {key: value}; keys map to fixed ST_Folder columns
		$flt = json_decode($_POST['filters'] ?? '{}', true);
		if (is_array($flt)) foreach (filterCols() as $k => $f) {
			if (!isset($flt[$k]) || !is_string($flt[$k]) || $flt[$k] === '') continue;
			$conds[] = 'RTRIM(' . qi($f[1]) . ') = ?';
			$params[] = $flt[$k];
		}
		if ($cc = ccCond()) { $conds[] = $cc[0]; $params[] = $cc[1]; }
		$search = trim($_POST['search']['value'] ?? '');
		if ($search !== '') {
			$parts = ["$sliExpr LIKE ?"];
			$params[] = '%' . $search . '%';
			foreach ($list as $c) { $parts[] = 'CAST(' . qi($c['name']) . ' AS NVARCHAR(4000)) LIKE ?'; $params[] = '%' . $search . '%'; }
			$conds[] = '(' . implode(' OR ', $parts) . ')';
		}
		$where = $conds ? ' WHERE ' . implode(' AND ', $conds) : '';
		$filtered = $where === '' ? $total
			: (int)sqlsrv_fetch_array(q("SELECT COUNT(*) FROM $ftbl$where", $params), SQLSRV_FETCH_NUMERIC)[0];

		// column 0 of the grid is the combined SLI, the rest are ST_Folder's own columns
		$oi = (int)($_POST['order'][0]['column'] ?? 0);
		$dir = (($_POST['order'][0]['dir'] ?? 'asc') === 'desc') ? 'DESC' : 'ASC';
		$orderCol = ($oi >= 1 && isset($list[$oi - 1])) ? qi($list[$oi - 1]['name']) : $sliExpr;
		$order = ["$orderCol $dir"];
		foreach ($fm['keycols'] as $k) if (qi($k) !== $orderCol) $order[] = qi($k); // stable paging

		$names = array_map(function ($c) { return qi($c['name']); }, $list);
		$sql = "SELECT $sliExpr AS [SLI_Combined]," . implode(',', $names) . " FROM $ftbl$where ORDER BY " . implode(',', $order);
		if ($len > 0) $sql .= " OFFSET $start ROWS FETCH NEXT $len ROWS ONLY";

		$types = [];
		foreach ($list as $c) $types[$c['name']] = $c['type'];
		$st = q($sql, $params);
		$rows = [];
		while ($r = sqlsrv_fetch_array($st, SQLSRV_FETCH_ASSOC)) {
			foreach ($r as $k => $v) $r[$k] = norm($v, $types[$k] ?? '');
			$rows[] = $r;
		}
		echo json_encode(['draw' => $draw, 'recordsTotal' => $total, 'recordsFiltered' => $filtered, 'data' => $rows],
			JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
		break;

	case 'check': // does this SLI already exist in ST_Folder (active or deleted)?
		$codes = parseSli($_POST['sli'] ?? '');
		$loc = trim($_POST['loc'] ?? '');
		if ($loc === '') $loc = $DEFAULT_LOC;
		$scope = makeScope(effectiveCc($_POST['cc'] ?? ''), $loc);
		list($cw, $cp) = codeWhere($fcc, $codes, $fm, $scope);
		$row = sqlsrv_fetch_array(q('SELECT TOP 1 ' . qi($stsCol) . " AS sts FROM $ftbl$cw", $cp), SQLSRV_FETCH_ASSOC);
		echo json_encode(['exists' => (bool)$row, 'deleted' => $row ? trim((string)$row['sts']) === 'X' : false, 'sli' => implode('', $codes)]);
		break;

	case 'insert':
	case 'update':
		$isUpdate = $action === 'update';
		$codes = parseSli($_POST['sli'] ?? '');
		$loc = trim($_POST['loc'] ?? '');
		if ($loc === '') $loc = $DEFAULT_LOC;
		$data = json_decode($_POST['data'] ?? '{}', true);
		if (!is_array($data)) fail('Invalid data.');
		$nameCol = colName($fm, 'Folder_Name');
		if ($nameCol !== null && trim((string)($data[$nameCol] ?? '')) === '') $data[$nameCol] = $FOLDER_NAME_PREFIX . $codes['folder'];

		// owner: the row's own on update (part of the key, never changes), the session's / chosen one on insert
		$key = $isUpdate ? json_decode($_POST['key'] ?? '', true) : null;
		if ($isUpdate && !is_array($key)) fail('Missing record key.');
		$scope = makeScope(effectiveCc($isUpdate ? trim((string)($key[$ownCC] ?? '')) : ($_POST['cc'] ?? '')), $loc);

		sqlsrv_begin_transaction($conn);
		$inTx = true;

		// 1) Floor / Cabinet / Drawer rows (created when missing)
		$created = [];
		foreach (['floor', 'cabinet', 'drawer'] as $lvl) {
			if (ensureRow($lvl, $codes, $scope)) $created[] = getMeta($lvl)['label'] . ' ' . $codes[$lvl];
		}

		// 2) Folder row
		if (!$isUpdate) {
			list($cw, $cp) = codeWhere($fcc, $codes, $fm, $scope);
			if (sqlsrv_fetch_array(q("SELECT 1 FROM $ftbl$cw AND " . qi($stsCol) . " = 'X'", $cp))) {
				fail('SLI ' . implode('', $codes) . ' already exists but is deleted. Restore it from the list instead.', 409);
			}
			if (!ensureRow('folder', $codes, $scope, $data)) {
				fail('SLI ' . implode('', $codes) . ' already exists.', 409);
			}
			$created[] = 'Folder ' . $codes['folder'];
		} else {
			list($w, $wp) = keyWhere($fm, $key);
			// moving to a different SLI or location must not collide with an existing folder
			$changed = false;
			foreach ($fcc as $part => $actual) if (strcasecmp(trim((string)($key[$actual] ?? '')), $codes[$part]) !== 0) $changed = true;
			if ($locFolder !== null && strcasecmp(trim((string)($key[$locFolder] ?? '')), $loc) !== 0) $changed = true;
			if ($changed) {
				list($cw, $cp) = codeWhere($fcc, $codes, $fm, $scope);
				if (sqlsrv_fetch_array(q("SELECT 1 FROM $ftbl$cw", $cp))) fail('SLI ' . implode('', $codes) . ' already exists.');
			}
			list($sets, $params) = folderSets($codes, $loc, $data);
			$st = q("UPDATE TOP (1) $ftbl SET " . implode(', ', $sets) . $w, array_merge($params, $wp));
			if (sqlsrv_rows_affected($st) === 0) fail('Record not found. It may have been changed or deleted by someone else.', 404);
		}
		sqlsrv_commit($conn);
		$inTx = false;
		echo json_encode(['ok' => true, 'created' => $created]);
		break;

	case 'delete':
	case 'restore':
		// soft delete / restore: Sts_Record = 'X' / 'A' on the folder row (floor / cabinet / drawer rows are shared, untouched)
		$key = json_decode($_POST['key'] ?? '', true);
		effectiveCc(is_array($key) ? ($key[$ownCC] ?? '') : ''); // a session cost center only touches its own rows
		list($w, $wp) = keyWhere($fm, $key);
		$sets = [qi($stsCol) . ($action === 'restore' ? " = 'A'" : " = 'X'")];
		$params = [];
		foreach ($fm['cols'] as $c) {
			if ($c['skip'] || $c['identity'] || $c['computed'] || $c['audit'] !== 'update') continue;
			list($e, $v, $b) = auditValue($c);
			$sets[] = qi($c['name']) . ' = ' . $e;
			if ($b) $params[] = $v;
		}
		$st = q("UPDATE TOP (1) $ftbl SET " . implode(', ', $sets) . $w, array_merge($params, $wp));
		if (sqlsrv_rows_affected($st) === 0) fail('Record not found. It may have been changed by someone else.', 404);
		echo json_encode(['ok' => true]);
		break;

	case 'delete_many':
		// bulk soft delete: same as 'delete' for every key, all-or-nothing in one transaction
		$keys = json_decode($_POST['keys'] ?? '', true);
		if (!is_array($keys) || !$keys) fail('Select at least one SLI.');
		if (count($keys) > 500) fail('Select at most 500 SLI at a time.');
		$sets = [qi($stsCol) . " = 'X'"];
		$params = [];
		foreach ($fm['cols'] as $c) {
			if ($c['skip'] || $c['identity'] || $c['computed'] || $c['audit'] !== 'update') continue;
			list($e, $v, $b) = auditValue($c);
			$sets[] = qi($c['name']) . ' = ' . $e;
			if ($b) $params[] = $v;
		}
		sqlsrv_begin_transaction($conn);
		$inTx = true;
		foreach ($keys as $key) {
			effectiveCc(is_array($key) ? ($key[$ownCC] ?? '') : '');
			list($w, $wp) = keyWhere($fm, $key);
			$st = q("UPDATE TOP (1) $ftbl SET " . implode(', ', $sets) . $w, array_merge($params, $wp));
			if (sqlsrv_rows_affected($st) === 0) fail('A selected record was not found. It may have been changed by someone else. Nothing was deleted.', 404);
		}
		sqlsrv_commit($conn);
		$inTx = false;
		echo json_encode(['ok' => true, 'count' => count($keys)]);
		break;

	case 'import':
		// Excel import: only the chosen sheet (ST_SLI_Source_550 or _710), only rows with Sts_Record = 'N'. dry=1 only reports what would happen.
		ini_set('memory_limit', '512M');
		set_time_limit(600);
		$src = (string)($_POST['source'] ?? '');
		if (!isset($IMPORT_SOURCES[$src])) fail('Unknown import source.');
		if (!in_array($src, allowedImports(), true)) fail('Your cost center (' . trim((string)$_SESSION['usercc']) . ') cannot import this source.', 403);
		list($IMPORT_SHEET, $IMPORT_CC) = $IMPORT_SOURCES[$src];
		$sessCc = trim((string)($_SESSION['usercc'] ?? ''));
		$dry = ($_POST['dry'] ?? '1') !== '0';
		if (empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($_FILES['file']['tmp_name'])) fail('Choose an Excel file (.xlsx) to import.');
		if (!preg_match('/\.xlsx?$/i', $_FILES['file']['name'])) fail('Only Excel files (.xlsx / .xls) are accepted.');
		require_once '../vendor/autoload.php';
		try {
			$tmp = $_FILES['file']['tmp_name'];
			$reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($tmp);
			if (!in_array($IMPORT_SHEET, $reader->listWorksheetNames($tmp), true)) fail("Sheet $IMPORT_SHEET was not found in this file.");
			$reader->setReadDataOnly(true);
			$reader->setLoadSheetsOnly($IMPORT_SHEET);
			$sheet = $reader->load($tmp)->getActiveSheet();
			$grid = $sheet->toArray(null, true, false, false);
		} catch (Exception $e) { fail('The file could not be read: ' . $e->getMessage()); }
		if (count($grid) < 2) fail("Sheet $IMPORT_SHEET has no data rows.");

		$hdr = [];
		foreach ($grid[0] as $i => $h) { $h = strtolower(str_replace(' ', '_', trim((string)$h))); if ($h !== '' && !isset($hdr[$h])) $hdr[$h] = $i; }
		foreach (['sli_code', 'sts_record'] as $need) if (!isset($hdr[$need])) fail('Column ' . ($need === 'sli_code' ? 'SLI_Code' : 'Sts_Record') . ' was not found in row 1.');
		$cell = function ($row, $name) use ($hdr) { return isset($hdr[$name]) && isset($row[$hdr[$name]]) ? trim((string)$row[$hdr[$name]]) : ''; };
		$norm0 = function ($s) { return ltrim(strtoupper(trim($s)), '0'); }; // 02 / 2, 012 / 12 compare equal

		// ST_Folder columns that can be filled from a same-named Excel column
		$skipNames = array_merge($scopeNames, array_map('strtolower', array_values($fcc)));
		$mapCols = [];
		foreach ($fm['form'] as $c) {
			if (in_array(strtolower($c['name']), $skipNames) || !isset($hdr[strtolower($c['name'])])) continue;
			$mapCols[] = $c['name'];
		}

		$res = ['dry' => $dry, 'rows' => 0, 'ignored' => 0, 'created' => 0, 'exists' => [], 'errors' => [], 'mapped' => $mapCols, 'levels' => []];
		$seen = [];
		$softFail = true;
		for ($r = 1; $r < count($grid); $r++) {
			$row = $grid[$r];
			$code = strtoupper(preg_replace('/\s+/', '', (string)($row[$hdr['sli_code']] ?? '')));
			if ($code === '' && $cell($row, 'sts_record') === '') continue; // blank line
			if (strtoupper($cell($row, 'sts_record')) !== 'N') { $res['ignored']++; continue; }
			// a logged-in cost center only takes its own rows (SLI_CC column of the sheet, when present)
			$rowCc = strtoupper($cell($row, 'sli_cc'));
			if ($sessCc !== '' && $rowCc !== '' && $rowCc !== strtoupper($sessCc)) { $res['ignored']++; continue; }
			$res['rows']++;
			$xl = $r + 1; // Excel row number
			try {
				$codes = parseSli($code);
				foreach (['floor1' => 'floor', 'cabinet' => 'cabinet', 'drawer' => 'drawer', 'folder_no' => 'folder'] as $h => $p) {
					$v = $cell($row, $h);
					if ($v !== '' && $norm0($v) !== $norm0($codes[$p])) throw new RuntimeException("SLI_Code $code does not match " . $h . " ($v).");
				}
				$loc = $cell($row, 'sli_location');
				if ($loc === '') $loc = $DEFAULT_LOC;
				if (isset($seen[$code . '|' . $loc])) throw new RuntimeException('Duplicate of an earlier row in this file.');
				$seen[$code . '|' . $loc] = true;
				$scope = makeScope($IMPORT_CC, $loc); // owner = the cost center this source belongs to
				list($cw, $cp) = codeWhere($fcc, $codes, $fm, $scope);
				if (sqlsrv_fetch_array(q("SELECT 1 FROM $ftbl$cw", $cp))) { $res['exists'][] = ['row' => $xl, 'sli' => $code]; continue; }
				if ($dry) { $res['created']++; continue; }

				$data = [];
				foreach ($mapCols as $n) { $v = $cell($row, strtolower($n)); if ($v !== '') $data[$n] = $v; }
				$nameCol = colName($fm, 'Folder_Name');
				if ($nameCol !== null && trim((string)($data[$nameCol] ?? '')) === '') $data[$nameCol] = $FOLDER_NAME_PREFIX . $codes['folder'];

				sqlsrv_begin_transaction($conn);
				$inTx = true;
				try {
					foreach (['floor', 'cabinet', 'drawer'] as $lvl) {
						if (ensureRow($lvl, $codes, $scope)) $res['levels'][] = getMeta($lvl)['label'] . ' ' . $codes[$lvl];
					}
					ensureRow('folder', $codes, $scope, $data);
					sqlsrv_commit($conn);
					$inTx = false;
					$res['created']++;
				} catch (Throwable $e) {
					sqlsrv_rollback($conn);
					$inTx = false;
					throw $e;
				}
			} catch (Throwable $e) {
				$res['errors'][] = ['row' => $xl, 'sli' => $code, 'msg' => $e->getMessage()];
			}
		}
		$softFail = false;
		$res['levels'] = array_values(array_unique($res['levels']));
		$res['existsCount'] = count($res['exists']);
		$res['errorCount'] = count($res['errors']);
		$res['exists'] = array_slice($res['exists'], 0, 200);
		$res['errors'] = array_slice($res['errors'], 0, 200);
		echo json_encode($res, JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR);
		break;

	default:
		fail('Unknown action.');
}
