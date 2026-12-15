<?php
require 'db.php';
$msg = ''; $cols = ['kode','email','kota','umur'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $a = $_POST['aksi'] ?? ''; $t0 = microtime(true); $ada = idx_aktif($pdo); $op = '';
  try {
    if ($a==='off') { foreach (IDX as $n=>$x) if (in_array($n,$ada)) $pdo->exec("DROP INDEX $n ON pelanggan"); $msg='Index dimatikan: mode SEBELUM index.'; $op='DROP INDEX'; }
    if ($a==='on')  { foreach (IDX as $n=>$x) if (!in_array($n,$ada)) $pdo->exec(($x[1]?'CREATE UNIQUE INDEX ':'CREATE INDEX ')."$n ON pelanggan({$x[0]})"); $msg='Index diaktifkan: mode SESUDAH index.'; $op='CREATE INDEX'; }
    if ($op) log_perf($pdo, $op, round((microtime(true)-$t0)*1000,2), '4 index');
  } catch (PDOException $e) { $msg = 'Gagal: '.$e->getMessage().' (jika ada data kembar, hapus dulu sebelum membuat UNIQUE index)'; }
}
$ada = idx_aktif($pdo);
top('Monitor Index');
echo '<h2>Monitor Index</h2>';
if ($msg) echo '<div class="msg">'.h($msg).'</div>';
echo '<p>Mode index: '.badge(mode_index($pdo)).' &middot; Total data: <b>'.number_format($pdo->query('SELECT COUNT(*) FROM pelanggan')->fetchColumn(),0,',','.').'</b></p>';
echo '<form method="post" style="display:inline" onsubmit="return confirm(\'Matikan (DROP) semua index?\')"><button class="red" name="aksi" value="off">Matikan Index (sebelum)</button></form> ';
echo '<form method="post" style="display:inline"><button name="aksi" value="on">Aktifkan Index (sesudah)</button></form>';
echo '<table><tr><th>Index</th><th>Kolom</th><th>Jenis</th><th>Status</th></tr>';
foreach (IDX as $n=>$x) echo '<tr><td>'.$n.'</td><td>'.$x[0].'</td><td>'.($x[1]?'UNIQUE':'NON-UNIQUE').'</td><td>'.(in_array($n,$ada)?'AKTIF':'tidak ada').'</td></tr>';
echo '</table><h3>Uji pencarian (EXPLAIN ANALYZE langsung)</h3><form method="get" class="toolbar"><select name="col">';
foreach ($cols as $c) echo '<option'.(($_GET['col']??'email')===$c?' selected':'').'>'.$c.'</option>';
echo '</select><input name="val" size="30" value="'.h($_GET['val'] ?? 'user75000@mail.com').'"><button>Jalankan</button> <small>contoh: kode 00075000, email user75000@mail.com, kota Medan, umur 30</small></form>';
if (isset($_GET['val'])) {
  $col = in_array($_GET['col'] ?? '', $cols) ? $_GET['col'] : 'email'; $val = $_GET['val'];
  $sql = "SELECT * FROM pelanggan WHERE $col = ?";
  $st = $pdo->prepare("EXPLAIN ANALYZE $sql"); $st->execute([$val]); $txt = (string)array_values($st->fetch())[0];
  preg_match('/actual time=[\d.e-]+\.\.([\d.e-]+)/', $txt, $m); $ma = isset($m[1]) ? round((float)$m[1],4) : 0;
  $t0 = microtime(true); $s2 = $pdo->prepare($sql); $s2->execute([$val]); $n = count($s2->fetchAll()); $mb = round((microtime(true)-$t0)*1000,2);
  log_perf($pdo, 'SELECT', $ma, "$col = $val");
  echo '<p>Query: <code>'.h(str_replace('?', "'".$val."'", $sql)).'</code></p><pre>'.h($txt).'</pre>';
  echo '<table><tr><th>Mode index</th><th>EXPLAIN ANALYZE (ms)</th><th>SELECT biasa (ms)</th><th>Jumlah hasil</th></tr><tr><td>'.mode_index($pdo).'</td><td>'.$ma.'</td><td>'.$mb.'</td><td>'.$n.'</td></tr></table>';
}
bottom();
