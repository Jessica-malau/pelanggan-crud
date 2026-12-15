<?php
require 'db.php'; top('Uji Tulis');
echo '<h2>Uji Operasi Tulis (INSERT, UPDATE, DELETE)</h2><p>Mode index: '.badge(mode_index($pdo)).'</p>';
echo '<form method="post" class="toolbar">Jumlah operasi: <input type="number" name="n" min="10" max="1000" value="'.(int)($_POST['n'] ?? 300).'"> <button>Jalankan uji</button></form>';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  set_time_limit(300); $n = min(1000, max(10, (int)$_POST['n']));
  $pdo->exec("DELETE FROM pelanggan WHERE nama LIKE 'Uji %'");
  $ins = $pdo->prepare('INSERT INTO pelanggan (kode,nama,email,kota,umur) VALUES (?,?,?,?,?)'); $ids = [];
  $t = microtime(true); for ($i=0;$i<$n;$i++) { $ins->execute([sprintf('8%07d',$i),"Uji $i","uji$i@uji.test",'Medan',30]); $ids[] = $pdo->lastInsertId(); } $a = (microtime(true)-$t)*1000;
  $up = $pdo->prepare("UPDATE pelanggan SET kota='Jakarta', umur=31 WHERE id=?");
  $t = microtime(true); foreach ($ids as $id) $up->execute([$id]); $b = (microtime(true)-$t)*1000;
  $de = $pdo->prepare('DELETE FROM pelanggan WHERE id=?');
  $t = microtime(true); foreach ($ids as $id) $de->execute([$id]); $c = (microtime(true)-$t)*1000;
  echo '<table><tr><th>Operasi</th><th>Jumlah</th><th>Total (ms)</th><th>Rata-rata per operasi (ms)</th><th>Mode index</th></tr>';
  foreach (['INSERT'=>$a,'UPDATE'=>$b,'DELETE'=>$c] as $op=>$ms) {
    log_perf($pdo, $op, round($ms/$n,4), "rata-rata $n operasi");
    echo '<tr><td>'.$op.'</td><td>'.$n.'</td><td>'.round($ms,1).'</td><td>'.round($ms/$n,3).'</td><td>'.mode_index($pdo).'</td></tr>';
  }
  echo '</table><small>Data uji otomatis dihapus kembali. Update dan delete memakai primary key (id), jadi selisih waktu berasal dari pemeliharaan index.</small>';
}
bottom();
