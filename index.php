<?php
require 'db.php';
$cols = ['kode','email','nama','kota','umur'];
$by = in_array($_GET['by'] ?? '', $cols) ? $_GET['by'] : 'kode';
$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1)); $per = 20; $off = ($page-1)*$per;
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['hapus'])) {
  $t0 = microtime(true); $pdo->prepare('DELETE FROM pelanggan WHERE id=?')->execute([(int)$_POST['hapus']]);
  log_perf($pdo,'DELETE',round((microtime(true)-$t0)*1000,2),'hapus id');
  header('Location: index.php?msg=dihapus'); exit;
}
$w = $q !== '' ? " WHERE $by = :q" : '';
$t0 = microtime(true);
$st = $pdo->prepare("SELECT COUNT(*) FROM pelanggan$w"); if ($q!=='') $st->bindValue(':q',$q); $st->execute(); $total = (int)$st->fetchColumn();
$st = $pdo->prepare("SELECT * FROM pelanggan$w ORDER BY id LIMIT :l OFFSET :o");
if ($q!=='') $st->bindValue(':q',$q);
$st->bindValue(':l',$per,PDO::PARAM_INT); $st->bindValue(':o',$off,PDO::PARAM_INT); $st->execute(); $rows = $st->fetchAll();
$ms = round((microtime(true)-$t0)*1000, 1);
if ($q!=='') log_perf($pdo,'SELECT',$ms,"cari $by");
top('Data Pelanggan');
$msgs = ['dihapus'=>'Data berhasil dihapus.','disimpan'=>'Data berhasil disimpan.'];
if (isset($msgs[$_GET['msg'] ?? ''])) echo '<div class="msg ok">'.$msgs[$_GET['msg']].'</div>';
echo '<form method="get" class="toolbar"><select name="by">';
foreach ($cols as $c) echo '<option'.($c===$by?' selected':'').'>'.$c.'</option>';
echo '</select><input name="q" value="'.h($q).'" placeholder="cari (sama persis)"><button>Cari</button> <a class="btn red" href="index.php">Reset</a></form>';
$pages = max(1, (int)ceil($total/$per));
echo '<p><b>'.number_format($total,0,',','.').'</b> data &middot; waktu query <b>'.$ms.' ms</b> <small>(bandingkan dengan/tanpa index di menu Monitor Index)</small></p>';
echo '<table><tr><th>ID</th><th>Kode</th><th>Nama</th><th>Email</th><th>Kota</th><th>Umur</th><th>Aksi</th></tr>';
foreach ($rows as $r) {
  echo '<tr><td>'.$r['id'].'</td><td>'.h($r['kode']).'</td><td>'.h($r['nama']).'</td><td>'.h($r['email']).'</td><td>'.h($r['kota']).'</td><td>'.$r['umur'].'</td><td><a class="btn sm ghost" href="form.php?id='.$r['id'].'">Edit</a> <form method="post" style="display:inline" onsubmit="return confirm(\'Hapus data ini?\')"><button class="red sm" name="hapus" value="'.$r['id'].'">Hapus</button></form></td></tr>';
}
echo '</table><p>';
$qs = fn($p) => '?'.http_build_query(['by'=>$by,'q'=>$q,'page'=>$p]);
if ($page>1) echo '<a class="btn" href="'.$qs($page-1).'">&laquo; Sebelumnya</a> ';
echo "Halaman $page dari $pages ";
if ($page<$pages) echo '<a class="btn" href="'.$qs($page+1).'">Berikutnya &raquo;</a>';
echo '</p>'; bottom();
