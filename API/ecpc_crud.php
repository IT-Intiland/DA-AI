<?php
// ECPC CRUD on dbo.MST_Company (entity=ec) and dbo.MST_Profit_Center (entity=pc). Columns / keys are read from the DB catalog (same approach as sli_crud.php).
// Delete is a soft delete (Sts_Record = 'X') when the table has Sts_Record, restore sets it back to 'A'.
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

include_once '../conn.php'; // starts session, opens $conn (INT_AMECS)

if (empty($_SESSION['userid'])) {
	http_response_code(401);
	echo json_encode(['error' => 'Session expired. Please log in again.']);
	exit;
}
$user = $_SESSION['userid'];

$ENTITY = ($_POST['entity'] ?? 'pc') === 'ec' ? 'ec' : 'pc';
$TABLE = $ENTITY === 'ec' ? 'MST_Company' : 'MST_Profit_Center';
$LABEL = $ENTITY === 'ec' ? 'Company' : 'Profit Center';
$DATE_TYPES = ['date', 'datetime', 'datetime2', 'smalldatetime', 'datetimeoffset'];
$SKIP_TYPES = ['timestamp', 'varbinary', 'binary', 'image', 'geography', 'geometry', 'hierarchyid', 'sql_variant', 'xml'];
$inTx = false;
$PC_MAX = 4; // EC / PC code length limit

function fail($msg, $code = 400) {
	global $conn, $inTx;
	if ($inTx) { sqlsrv_rollback($conn); $inTx = false; }
	http_response_code($code);
	echo json_encode(['error' => $msg]);
	exit;
}

function qi($name) { return '[' . str_replace(']', ']]', $name) . ']'; }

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
	if (preg_match('/^(UE|DTE)$/i', $n)) return 'create';
	if (preg_match('/^(UU|DTU)$/i', $n)) return 'update';
	if (preg_match('/^(create|insert)[a-z]*_?(by|user|usr|date|time|dt|on)/i', $n)) return 'create';
	if (preg_match('/^(update|modif|last_?(upd|mod))[a-z]*_?(by|user|usr|date|time|dt|on)/i', $n)) return 'update';
	return '';
}

function getMeta() {
	global $TABLE, $SKIP_TYPES;
	$st = q("SELECT c.name, t.name AS type, c.max_length, c.is_nullable, c.is_identity, c.is_computed,
				CASE WHEN c.default_object_id <> 0 THEN 1 ELSE 0 END AS has_def,
				CASE WHEN EXISTS (SELECT 1 FROM sys.index_columns ic
					JOIN sys.indexes i ON i.object_id = ic.object_id AND i.index_id = ic.index_id
					WHERE i.is_primary_key = 1 AND ic.object_id = c.object_id AND ic.column_id = c.column_id) THEN 1 ELSE 0 END AS is_pk
			FROM sys.columns c JOIN sys.types t ON t.user_type_id = c.user_type_id
			WHERE c.object_id = OBJECT_ID(?) ORDER BY c.column_id", ['dbo.' . $TABLE]);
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
	if (!$cols) fail("Table $TABLE not found in database.", 404);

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
	return ['cols' => $cols, 'list' => $list, 'form' => $form, 'keycols' => $keycols, 'haspk' => $haspk];
}

function norm($v, $type) {
	if ($v instanceof DateTime) return $v->format($type === 'date' ? 'Y-m-d' : 'Y-m-d H:i:s');
	if (is_bool($v)) return $v ? 1 : 0;
	return $v;
}

function auditValue($c) {
	global $user, $DATE_TYPES;
	if (in_array($c['type'], $DATE_TYPES)) return ['GETDATE()', null, false];
	$v = $c['len'] > 0 ? substr($user, 0, $c['len']) : $user;
	return ['?', $v, true];
}

function writeValue($c, $v) {
	if (is_string($v)) $v = trim($v);
	if ($v === '' && $c['nullable']) return null;
	if (is_string($v) && in_array($c['type'], ['datetime', 'smalldatetime']) && preg_match('/^\d{4}-\d\d-\d\d \d/', $v)) {
		if ($c['type'] === 'smalldatetime') $v = substr($v, 0, 16); // smalldatetime has no seconds / ms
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

function colName($m, $name) {
	foreach ($m['cols'] as $c) if (strcasecmp($c['name'], $name) === 0) return $c['name'];
	return null;
}

$m = getMeta();
$tbl = 'dbo.' . qi($TABLE);

// Special columns, matched by name: [regex => [kind, value]]
//  copy:<col> = hidden, always filled from another column; default = hidden, filled on insert only; select = dropdown
$RULES = $ENTITY === 'ec' ? [
	'/^ec_?equiv/i' => ['copy', 'Entity_Code'],
	'/^ec_?source$/i'     => ['select', ['EXT', 'SAP'], 'EXT'],
] : [
	'/^x_?company_?code$/i' => ['copy', 'Profit_Center'],
	'/^long_?text$/i'       => ['copy', 'Profit_Center_Name'],
	'/^co_?area$/i'         => ['default', 'DILD'],
	'/^valid_?to$/i'        => ['default', '9999-12-31 00:00:00.000'],
	'/^(pc_?loc(ation)?|profit_?center_?loc(ation)?)$/i' => ['select', ['JKT', 'SBY'], 'JKT'],
	'/^pc_?source$/i'       => ['select', ['EXT', 'SAP']],
];
function ruleFor($name) {
	global $RULES;
	foreach ($RULES as $re => $r) if (preg_match($re, $name)) return $r;
	return null;
}
// fill the hidden columns into $data; $isInsert enables the insert-only defaults
function applyAuto(&$data, $isInsert) {
	global $m;
	foreach ($m['form'] as $c) {
		$r = ruleFor($c['name']);
		if (!$r) continue;
		if ($r[0] === 'copy') {
			$src = colName($m, $r[1]);
			$data[$c['name']] = $src !== null ? trim((string)($data[$src] ?? '')) : '';
		} elseif ($r[0] === 'default' && $isInsert) {
			$data[$c['name']] = $r[1];
		} elseif ($r[0] === 'select' && array_key_exists($c['name'], $data) && !in_array($data[$c['name']], $r[1], true)) {
			fail($c['name'] . ' must be one of: ' . implode(', ', $r[1]) . '.');
		}
	}
}
// grid columns: the hidden (copy / default) columns are not listed
$grid = array_values(array_filter($m['list'], function ($c) { $r = ruleFor($c['name']); return !($r && ($r[0] === 'copy' || $r[0] === 'default')); }));
// form fields shown to the user, with dropdown options attached
$shown = [];
foreach ($m['form'] as $c) {
	$r = ruleFor($c['name']);
	if ($r && ($r[0] === 'copy' || $r[0] === 'default')) continue;
	if ($r && $r[0] === 'select') { $c['options'] = $r[1]; if (isset($r[2])) $c['default'] = $r[2]; }
	$shown[] = $c;
}
$stsCol = colName($m, 'Sts_Record');
$action = $_POST['action'] ?? '';

switch ($action) {
	case 'meta':
		echo json_encode(['list' => $grid, 'form' => $shown, 'keycols' => $m['keycols'],
			'haspk' => $m['haspk'], 'stsCol' => $stsCol, 'keymax' => $PC_MAX], JSON_INVALID_UTF8_SUBSTITUTE);
		break;

	case 'list':
		$list = $grid;
		$draw = (int)($_POST['draw'] ?? 0);
		$start = max(0, (int)($_POST['start'] ?? 0));
		$len = (int)($_POST['length'] ?? 10);
		$total = (int)sqlsrv_fetch_array(q("SELECT COUNT(*) FROM $tbl"), SQLSRV_FETCH_NUMERIC)[0];

		$conds = [];
		$params = [];
		// dropdown filters: {column: value}, only for the dropdown columns and their allowed values
		$flt = json_decode($_POST['filters'] ?? '{}', true);
		if (is_array($flt)) foreach ($shown as $c) {
			if (empty($c['options']) || !isset($flt[$c['name']]) || $flt[$c['name']] === '') continue;
			if (!in_array($flt[$c['name']], $c['options'], true)) continue;
			$conds[] = 'RTRIM(' . qi($c['name']) . ') = ?';
			$params[] = $flt[$c['name']];
		}
		$search = trim($_POST['search']['value'] ?? '');
		if ($search !== '') {
			$parts = [];
			foreach ($list as $c) { $parts[] = 'CAST(' . qi($c['name']) . ' AS NVARCHAR(4000)) LIKE ?'; $params[] = '%' . $search . '%'; }
			$conds[] = '(' . implode(' OR ', $parts) . ')';
		}
		$where = $conds ? ' WHERE ' . implode(' AND ', $conds) : '';
		$filtered = $where === '' ? $total
			: (int)sqlsrv_fetch_array(q("SELECT COUNT(*) FROM $tbl$where", $params), SQLSRV_FETCH_NUMERIC)[0];

		$oi = (int)($_POST['order'][0]['column'] ?? 0);
		$dir = (($_POST['order'][0]['dir'] ?? 'asc') === 'desc') ? 'DESC' : 'ASC';
		$orderCol = isset($list[$oi]) ? qi($list[$oi]['name']) : qi($m['keycols'][0]);
		$order = ["$orderCol $dir"];
		foreach ($m['keycols'] as $k) if (qi($k) !== $orderCol) $order[] = qi($k); // stable paging

		$names = array_map(function ($c) { return qi($c['name']); }, $list);
		foreach ($m['keycols'] as $k) if (!in_array(qi($k), $names)) $names[] = qi($k); // row key must travel with the row
		$sql = 'SELECT ' . implode(',', $names) . " FROM $tbl$where ORDER BY " . implode(',', $order);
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

	case 'check': // does this Profit Center code already exist (active or deleted)?
		if (count($m['keycols']) !== 1) fail('Check needs a single-column key.', 500);
		$kc = $m['keycols'][0];
		$val = trim((string)($_POST['value'] ?? ''));
		if ($val === '') fail('Enter the code first.');
		if ($PC_MAX > 0 && mb_strlen($val) > $PC_MAX) fail("$LABEL is max $PC_MAX characters.");
		$nameCol = colName($m, 'Profit_Center_Name');
			if ($nameCol === null) foreach ($m['form'] as $c) if (!$c['pk'] && preg_match('/name/i', $c['name'])) { $nameCol = $c['name']; break; }
		$sel = ($stsCol !== null ? ', ' . qi($stsCol) . ' AS sts' : '') . ($nameCol !== null ? ', ' . qi($nameCol) . ' AS nm' : '');
		$row = sqlsrv_fetch_array(q('SELECT TOP 1 1 AS x' . $sel . " FROM $tbl WHERE RTRIM(" . qi($kc) . ') = ?', [$val]), SQLSRV_FETCH_ASSOC);
		echo json_encode(['exists' => (bool)$row, 'deleted' => $row && isset($row['sts']) ? trim((string)$row['sts']) === 'X' : false,
			'name' => $row && isset($row['nm']) ? trim((string)$row['nm']) : '', 'value' => $val], JSON_INVALID_UTF8_SUBSTITUTE);
		break;

	case 'insert':
		$data = json_decode($_POST['data'] ?? '{}', true);
		if (!is_array($data)) fail('Invalid data.');
		if ($PC_MAX > 0 && count($m['keycols']) === 1 && mb_strlen(trim((string)($data[$m['keycols'][0]] ?? ''))) > $PC_MAX) fail("$LABEL is max $PC_MAX characters.");
		applyAuto($data, true);
		$cols = $ph = $params = [];
		foreach ($m['form'] as $c) {
			if (!array_key_exists($c['name'], $data)) continue;
			$cols[] = qi($c['name']); $ph[] = '?'; $params[] = writeValue($c, $data[$c['name']]);
		}
		foreach ($m['cols'] as $c) {
			if ($c['skip'] || $c['identity'] || $c['computed'] || !$c['audit']) continue;
			if ($c['audit'] === 'update') continue;
			$cols[] = qi($c['name']);
			if ($c['audit'] === 'sts') { $ph[] = '?'; $params[] = 'A'; continue; }
			list($e, $v, $b) = auditValue($c);
			$ph[] = $e;
			if ($b) $params[] = $v;
		}
		if ($m['haspk']) { // duplicate check on the primary key
			$key = [];
			foreach ($m['keycols'] as $k) $key[$k] = $data[$k] ?? null;
			list($w, $wp) = keyWhere($m, $key);
			$sel = $stsCol !== null ? 'SELECT ' . qi($stsCol) . " AS sts FROM $tbl$w" : "SELECT '' AS sts FROM $tbl$w";
			if ($dup = sqlsrv_fetch_array(q($sel, $wp), SQLSRV_FETCH_ASSOC)) {
				fail(implode(' / ', array_map('trim', $key)) . ' already exists' . (trim((string)$dup['sts']) === 'X' ? ' but is deleted. Restore it from the list instead.' : '.'), 409);
			}
		}
		q("INSERT INTO $tbl (" . implode(',', $cols) . ') VALUES (' . implode(',', $ph) . ')', $params);
		echo json_encode(['ok' => true]);
		break;

	case 'update':
		$data = json_decode($_POST['data'] ?? '{}', true);
		if (!is_array($data)) fail('Invalid data.');
		applyAuto($data, false);
		list($w, $wp) = keyWhere($m, json_decode($_POST['key'] ?? '', true));
		$sets = $params = [];
		foreach ($m['form'] as $c) {
			if (!array_key_exists($c['name'], $data) || ($c['pk'] && $m['haspk'])) continue;
			$sets[] = qi($c['name']) . ' = ?'; $params[] = writeValue($c, $data[$c['name']]);
		}
		foreach ($m['cols'] as $c) {
			if ($c['skip'] || $c['identity'] || $c['computed'] || $c['audit'] !== 'update') continue;
			list($e, $v, $b) = auditValue($c);
			$sets[] = qi($c['name']) . ' = ' . $e;
			if ($b) $params[] = $v;
		}
		if (!$sets) fail('Nothing to update.');
		$st = q("UPDATE TOP (1) $tbl SET " . implode(', ', $sets) . $w, array_merge($params, $wp));
		if (sqlsrv_rows_affected($st) === 0) fail('Record not found. It may have been changed or deleted by someone else.', 404);
		echo json_encode(['ok' => true]);
		break;

	case 'delete':
	case 'restore':
		if ($stsCol === null) fail("$TABLE has no Sts_Record column, so records cannot be flagged as deleted.", 500);
		list($w, $wp) = keyWhere($m, json_decode($_POST['key'] ?? '', true));
		$sets = [qi($stsCol) . ($action === 'restore' ? " = 'A'" : " = 'X'")];
		// only Sts_Record changes: no other column (audit columns included) is touched
		$st = q("UPDATE TOP (1) $tbl SET " . implode(', ', $sets) . $w, $wp);
		if (sqlsrv_rows_affected($st) === 0) fail('Record not found. It may have been changed by someone else.', 404);
		echo json_encode(['ok' => true]);
		break;

	default:
		fail('Unknown action.');
}
