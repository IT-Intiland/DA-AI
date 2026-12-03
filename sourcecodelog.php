<?php
/**
 * Source Code Change Log  (open via index.php?pg=sourcecodelog)
 * Keeps a snapshot of the source files in data/snapshot. On every visit the current files are
 * compared with the snapshot; each added / modified / deleted file is saved to
 * data/sourcecodelog.json with the lines that were added or removed, the file owner, and the
 * IP + computer name of the visitor who triggered the detection.
 * The first visit only creates the baseline snapshot.
 * Note: Windows keeps no "last modified by" per file, so the file OWNER is used.
 */
$baseDir = __DIR__;
$dataDir = $baseDir . '/data';
$snapDir = $dataDir . '/snapshot';
$jsonFile = $dataDir . '/sourcecodelog.json';
// folders (relative to the app root) that are not tracked: libraries, user uploads, this log's own data
$skipDirs = array('vendor', 'uploads', 'data', 'assets/plugins', 'assets/dist', 'assets/img', '.git', '.claude', '.vscode');
$maxFileSize = 5 * 1024 * 1024;
$maxShown = 40; // max added/removed lines stored per files

if (!is_dir($snapDir)) {
	mkdir($snapDir, 0775, true);
	file_put_contents($dataDir . '/.htaccess', "Require all denied\n");
}

// ---- helpers ----
function scl_diff($old, $new) {
	$a = preg_split('/\r\n|\n|\r/', $old);
	$b = preg_split('/\r\n|\n|\r/', $new);
	$na = count($a); $nb = count($b);
	$p = 0;
	while ($p < $na && $p < $nb && $a[$p] === $b[$p]) $p++;
	$s = 0;
	while ($s < $na - $p && $s < $nb - $p && $a[$na - 1 - $s] === $b[$nb - 1 - $s]) $s++;
	$ma = array_slice($a, $p, $na - $p - $s);
	$mb = array_slice($b, $p, $nb - $p - $s);
	$rem = array(); $add = array();
	$la = count($ma); $lb = count($mb);
	if ($la * $lb <= 1000000) {
		$t = array_fill(0, $la + 1, array_fill(0, $lb + 1, 0));
		for ($i = $la - 1; $i >= 0; $i--)
			for ($j = $lb - 1; $j >= 0; $j--)
				$t[$i][$j] = $ma[$i] === $mb[$j] ? $t[$i + 1][$j + 1] + 1 : max($t[$i + 1][$j], $t[$i][$j + 1]);
		$i = 0; $j = 0;
		while ($i < $la || $j < $lb) {
			if ($i < $la && $j < $lb && $ma[$i] === $mb[$j]) { $i++; $j++; }
			elseif ($j < $lb && ($i >= $la || $t[$i][$j + 1] >= $t[$i + 1][$j])) { $add[] = array('line' => $p + $j + 1, 'text' => $mb[$j]); $j++; }
			else { $rem[] = array('line' => $p + $i + 1, 'text' => $ma[$i]); $i++; }
		}
	} else { // too big for exact diff: compare as sets of lines
		foreach (array_diff($ma, $mb) as $k => $v) $rem[] = array('line' => $p + $k + 1, 'text' => $v);
		foreach (array_diff($mb, $ma) as $k => $v) $add[] = array('line' => $p + $k + 1, 'text' => $v);
	}
	return array($add, $rem);
}
function scl_owner($path) {
	$p = str_replace("'", "''", $path);
	$o = trim((string)shell_exec('powershell -NoProfile -Command "(Get-Acl -LiteralPath \'' . $p . '\').Owner"'));
	return $o !== '' ? $o : 'unknown';
}
// owners of many files with a single PowerShell call: abs path => owner
function scl_owners($paths) {
	$res = array();
	if (!$paths) return $res;
	$tmp = tempnam(sys_get_temp_dir(), 'scl');
	file_put_contents($tmp, implode("\r\n", $paths));
	$out = (string)shell_exec('powershell -NoProfile -Command "Get-Content -LiteralPath \'' . str_replace("'", "''", $tmp) . '\' | ForEach-Object { $_ + \'|\' + (Get-Acl -LiteralPath $_).Owner }"');
	unlink($tmp);
	foreach (preg_split('/\r\n|\n/', $out) as $line) {
		$pos = strrpos($line, '|');
		if ($pos !== false) $res[substr($line, 0, $pos)] = substr($line, $pos + 1);
	}
	return $res;
}
// who wrote / deleted files, read from the Windows Security log (event 4663, needs file auditing on).
// returns lower-case abs path => array('write' => 'DOMAIN\user', 'delete' => 'DOMAIN\user') (newest event)
function scl_modifiers($root, $since) {
	$res = array();
	$ps = sys_get_temp_dir() . '/scl_' . uniqid() . '.ps1';
	file_put_contents($ps, 'param($start, $root)
Get-WinEvent -FilterHashtable @{LogName=\'Security\'; Id=4663; StartTime=[datetime]$start} -MaxEvents 50000 -ErrorAction SilentlyContinue | ForEach-Object {
	$p = $_.Properties
	$o = [string]$p[6].Value
	if ($o.StartsWith($root, [StringComparison]::OrdinalIgnoreCase)) { \'{0}\{1}|{2}|{3}\' -f $p[2].Value, $p[1].Value, $p[9].Value, $o }
}');
	$out = (string)shell_exec('powershell -NoProfile -ExecutionPolicy Bypass -File ' . escapeshellarg($ps) . ' ' . escapeshellarg(date('Y-m-d\TH:i:s', $since)) . ' ' . escapeshellarg(str_replace('/', '\\', $root)));
	unlink($ps);
	foreach (preg_split('/\r\n|\n/', $out) as $line) { // events come newest first
		$f = explode('|', $line, 3);
		if (count($f) < 3) continue;
		$mask = stripos($f[1], '0x') === 0 ? hexdec(substr($f[1], 2)) : (int)$f[1];
		$key = strtolower($f[2]);
		if (($mask & 0x6) && !isset($res[$key]['write'])) $res[$key]['write'] = $f[0];     // WriteData / AppendData
		if (($mask & 0x10000) && !isset($res[$key]['delete'])) $res[$key]['delete'] = $f[0]; // DELETE
	}
	return $res;
}
function scl_key($abs) { return strtolower(str_replace('/', '\\', $abs)); }
// file content for diffing; binary files (NUL bytes) are treated as empty
function scl_text($p) {
	$t = file_get_contents($p);
	return strpos($t, "\0") === false ? $t : '';
}
function scl_meta($abs, $owner) {
	return array('mtime' => filemtime($abs), 'size' => filesize($abs), 'lines' => count(preg_split('/\r\n|\n|\r/', scl_text($abs))), 'owner' => $owner);
}
function scl_computer($ip) {
	if ($ip === '') return '';
	// Windows "Computer Name" style: short host name, upper case (e.g. INT-HJ-BDV-NB01)
	$fmt = function ($n) { return strtoupper(explode('.', $n)[0]); };
	if ($ip === '::1' || $ip === '127.0.0.1') return $fmt(gethostname());
	$n = gethostbyaddr($ip);
	if ($n && $n !== $ip) return $fmt($n);
	// fallback: NetBIOS name lookup by IP
	$out = (string)shell_exec('nbtstat -A ' . escapeshellarg($ip));
	if (preg_match('/^\s*(\S+)\s+<00>\s+UNIQUE/m', $out, $m)) return $fmt($m[1]);
	// fallback: ping -a resolves the name through Windows
	$out = (string)shell_exec('ping -a -n 1 -w 1000 ' . escapeshellarg($ip));
	if (preg_match('/^Pinging\s+(\S+)\s+\[/mi', $out, $m)) return $fmt($m[1]);
	return $ip . ' (name not resolved)';
}

// ---- 1. scan current source files ----
$current = array(); // relpath => abs path
$it = new RecursiveIteratorIterator(new RecursiveCallbackFilterIterator(
	new RecursiveDirectoryIterator($baseDir, FilesystemIterator::SKIP_DOTS),
	function ($f) use ($skipDirs, $baseDir) {
		$rel = str_replace('\\', '/', substr($f->getPathname(), strlen($baseDir) + 1));
		return !($f->isDir() && in_array($rel, $skipDirs, true));
	}
));
foreach ($it as $f) {
	// every file type is tracked (a new .txt/.bak/.xlsx counts too); huge files are ignored
	if ($f->isFile() && $f->getSize() <= $maxFileSize)
		$current[str_replace('\\', '/', substr($f->getPathname(), strlen($baseDir) + 1))] = $f->getPathname();
}
$snapped = array();
$sit = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($snapDir, FilesystemIterator::SKIP_DOTS));
foreach ($sit as $f) $snapped[str_replace('\\', '/', substr($f->getPathname(), strlen($snapDir) + 1))] = $f->getPathname();
$baseline = count($snapped) === 0;

// ---- 2. compare with snapshot ----
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$computer = scl_computer($ip);
$now = date('Y-m-d H:i:s');
$new = array();
$manifestFile = $dataDir . '/manifest.json';
$manifest = is_file($manifestFile) ? json_decode(file_get_contents($manifestFile), true) : array();
if (!is_array($manifest)) $manifest = array();
$user = $_SESSION['userid'] ?? '';
$changed = array(); // rel => 'added' | 'modified'
if (!$baseline) {
	foreach ($current as $rel => $abs) {
		if (!isset($snapped[$rel])) $changed[$rel] = 'added';
		elseif (filesize($abs) !== filesize($snapped[$rel]) || md5_file($abs) !== md5_file($snapped[$rel])) $changed[$rel] = 'modified';
	}
}
// owners: everything on baseline, otherwise only added/modified files
$ownerOf = scl_owners($baseline ? array_values($current) : array_intersect_key($current, $changed));
$deletedDir = $dataDir . '/deleted';
// audit events since the last snapshot refresh (manifest is rewritten on every refresh)
$modOf = array();
if (!$baseline && ($changed || array_diff_key($snapped, $current)))
	$modOf = scl_modifiers($baseDir, (is_file($manifestFile) ? filemtime($manifestFile) : time() - 86400) - 60);
if (!$baseline) {
	foreach ($changed as $rel => $type) {
		$abs = $current[$rel];
		list($add, $rem) = scl_diff($type === 'added' ? '' : scl_text($snapped[$rel]), scl_text($abs));
		$meta = scl_meta($abs, $ownerOf[$abs] ?? 'unknown');
		$manifest[$rel] = $meta;
		$row = array(
			'detected_at' => $now, 'file' => $rel, 'change' => $type,
			'file_modified_at' => date('Y-m-d H:i:s', $meta['mtime']), 'modified_by' => $meta['owner'],
			'last_modified_by' => $modOf[scl_key($abs)]['write'] ?? '',
			'size_bytes' => $meta['size'], 'total_lines' => $meta['lines'],
			'lines_added' => count($add), 'lines_removed' => count($rem),
			'added' => array_slice($add, 0, $maxShown), 'removed' => array_slice($rem, 0, $maxShown),
			'detected_by_ip' => $ip, 'detected_by_computer' => $computer, 'detected_by_user' => $user,
		);
		if ($type === 'added') $row['created_at'] = date('Y-m-d H:i:s', filectime($abs));
		$new[] = $row;
	}
	foreach ($snapped as $rel => $abs) {
		if (isset($current[$rel])) continue;
		list($add, $rem) = scl_diff(scl_text($abs), '');
		$m = $manifest[$rel] ?? array();
		// keep a recoverable copy of the deleted file
		if (!is_dir($deletedDir)) mkdir($deletedDir, 0775, true);
		$archive = 'deleted/' . date('Ymd_His') . '_' . str_replace('/', '__', $rel);
		copy($abs, $dataDir . '/' . $archive);
		unset($manifest[$rel]);
		$new[] = array(
			'detected_at' => $now, 'file' => $rel, 'change' => 'deleted',
			'file_modified_at' => isset($m['mtime']) ? date('Y-m-d H:i:s', $m['mtime']) : '', 'modified_by' => $m['owner'] ?? '',
				'last_modified_by' => $modOf[scl_key($baseDir . '/' . $rel)]['delete'] ?? '',
			'size_bytes' => filesize($abs), 'total_lines' => count($rem),
			'lines_added' => 0, 'lines_removed' => count($rem),
			'added' => array(), 'removed' => array_slice($rem, 0, $maxShown),
			'deleted_copy' => 'data/' . $archive,
			'detected_by_ip' => $ip, 'detected_by_computer' => $computer, 'detected_by_user' => $user,
		);
	}
} else {
	foreach ($current as $rel => $abs) $manifest[$rel] = scl_meta($abs, $ownerOf[$abs] ?? '');
}

// ---- 3. save json + refresh snapshot ----
$fp = fopen($jsonFile, 'c+');
flock($fp, LOCK_EX);
$rows = json_decode(stream_get_contents($fp), true);
if (!is_array($rows)) $rows = array();
if ($new) {
	$rows = array_merge($rows, $new);
	ftruncate($fp, 0); rewind($fp);
	fwrite($fp, json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE));
	fflush($fp);
}
if ($baseline || $new) {
	foreach ($current as $rel => $abs) {
		$dst = $snapDir . '/' . $rel;
		if (!is_dir(dirname($dst))) mkdir(dirname($dst), 0775, true);
		copy($abs, $dst);
	}
	foreach ($snapped as $rel => $abs) if (!isset($current[$rel])) unlink($abs);
	file_put_contents($manifestFile, json_encode($manifest));
}
flock($fp, LOCK_UN);
fclose($fp);

$h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
$badge = array('added' => 'success', 'modified' => 'warning', 'deleted' => 'danger');
?>
<div class="content-header">
  <div class="container-fluid">
    <h1 class="m-0">Source Code Change Log</h1>
  </div>
</div>
<section class="content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <?php if ($baseline) { ?>
          <div class="alert alert-info mb-0">Baseline snapshot created (<?php echo count($current); ?> files). Changes made from now on will be recorded on the next visit.</div>
        <?php } elseif ($new) { ?>
          <div class="alert alert-warning mb-0"><?php echo count($new); ?> file change(s) detected and saved.</div>
        <?php } else { ?>
          <div class="alert alert-success mb-0">No changes since the last check.</div>
        <?php } ?>
        <p class="mt-2 mb-0">Your IP: <b><?php echo $h($ip); ?></b> &nbsp; Computer name: <b><?php echo $h($computer); ?></b></p>
      </div>
    </div>
    <div class="card">
      <div class="card-header"><h3 class="card-title">Change history (<?php echo count($rows); ?> file changes) &mdash; data/sourcecodelog.json</h3>
        <select class="form-control form-control-sm float-right" style="width:140px" onchange="var v=this.value;document.querySelectorAll('#sclbody tr[data-c]').forEach(function(t){var s=v===''||t.dataset.c===v;t.style.display=s?'':'none';if(t.nextElementSibling&&t.nextElementSibling.dataset.d)t.nextElementSibling.style.display=s?'':'none';});">
          <option value="">All changes</option><option value="added">New files</option><option value="deleted">Deleted files</option><option value="modified">Modified files</option>
        </select></div>
      <div class="card-body table-responsive p-0">
        <table class="table table-sm mb-0">
          <thead><tr><th>Detected</th><th>File</th><th>Change</th><th>+/- lines</th><th>File modified</th><th>Modified by</th><th>Owner</th><th>Detected by (IP / computer)</th></tr></thead>
          <tbody id="sclbody">
          <?php foreach (array_reverse(array_slice($rows, -100)) as $r) { ?>
            <tr data-c="<?php echo $h($r['change']); ?>">
              <td><?php echo $h($r['detected_at']); ?></td>
              <td><?php echo $h($r['file']); ?>
                <div class="small text-muted"><?php echo number_format((int)($r['size_bytes'] ?? 0)); ?> bytes, <?php echo (int)($r['total_lines'] ?? 0); ?> lines<?php
                  if (!empty($r['created_at'])) echo ', created ' . $h($r['created_at']);
                  if (!empty($r['deleted_copy'])) echo ', backup: ' . $h($r['deleted_copy']); ?></div></td>
              <td><span class="badge badge-<?php echo $badge[$r['change']] ?? 'secondary'; ?>"><?php echo $h($r['change']); ?></span></td>
              <td><span class="text-success">+<?php echo (int)$r['lines_added']; ?></span> / <span class="text-danger">-<?php echo (int)$r['lines_removed']; ?></span></td>
              <td><?php echo $h($r['file_modified_at']); ?></td>
              <td><?php echo !empty($r['last_modified_by']) ? '<b>' . $h($r['last_modified_by']) . '</b>' : '<span class="text-muted small">not audited</span>'; ?></td>
              <td><?php echo $h($r['modified_by']); ?></td>
              <td><?php echo $h($r['detected_by_ip']); ?> / <?php echo $h($r['detected_by_computer']); ?></td>
            </tr>
            <?php if ($r['added'] || $r['removed']) { ?>
            <tr data-d="1"><td colspan="8" class="p-0">
              <details class="px-3 py-1"><summary class="small text-muted"><?php echo $r['change'] === 'added' ? 'show file content (first lines)' : ($r['change'] === 'deleted' ? 'show deleted content (first lines)' : 'show changed lines'); ?></summary>
              <pre class="small mb-1" style="white-space:pre-wrap"><?php
                foreach ($r['removed'] as $l) echo '<span class="text-danger">- ' . (int)$l['line'] . ': ' . $h($l['text']) . "</span>\n";
                foreach ($r['added'] as $l) echo '<span class="text-success">+ ' . (int)$l['line'] . ': ' . $h($l['text']) . "</span>\n";
                if ($r['lines_added'] > count($r['added']) || $r['lines_removed'] > count($r['removed'])) echo '... (truncated)';
              ?></pre></details>
            </td></tr>
            <?php } ?>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
