<?php
require 'db.php';
// Kode otomatis: lanjutan kode terbesar (kode uji 8xxxxxxx/9xxxxxxx tidak ikut dihitung).
function next_kode($pdo){ $m = $pdo->query("SELECT MAX(kode) FROM pelanggan WHERE kode < '80000000'")->fetchColumn(); return str_pad((string)((int)$m + 1), 8, '0', STR_PAD_LEFT); }
$id = (int)($_GET['id'] ?? 0); $f = ['kode','nama','email','kota','umur'];
$d = array_fill_keys($f, ''); $err = ''; if (!$id) $d['kode'] = next_kode($pdo);
if ($id) { $st = $pdo->prepare('SELECT * FROM pelanggan WHERE id=?'); $st->execute([$id]); $d = $st->fetch() ?: exit('Data tidak ditemukan'); $kodeAsli = $d['kode']; }
if ($_SERVER['REQUEST_METHOD']==='POST') {
  foreach ($f as $k) $d[$k] = trim($_POST[$k] ?? '');
  $d['kode'] = $id ? $kodeAsli : next_kode($pdo);
  if (strlen($d['kode'])!==8 || !ctype_digit($d['umur']) || in_array('', [$d['nama'],$d['email'],$d['kota']], true)) $err = 'Kode harus 8 karakter, umur angka, semua kolom wajib diisi.';
  else try {
    $v = [$d['kode'],$d['nama'],$d['email'],$d['kota'],(int)$d['umur']];
    $t0 = microtime(true);
    if ($id) $pdo->prepare('UPDATE pelanggan SET kode=?,nama=?,email=?,kota=?,umur=? WHERE id=?')->execute(array_merge($v,[$id]));
    else $pdo->prepare('INSERT INTO pelanggan (kode,nama,email,kota,umur) VALUES (?,?,?,?,?)')->execute($v);
    log_perf($pdo, $id?'UPDATE':'INSERT', round((microtime(true)-$t0)*1000,2), 'dari form');
    header('Location: index.php?msg=disimpan'); exit;
  } catch (PDOException $e) { $err = $e->getCode()==='23000' ? 'Ditolak UNIQUE index: kode atau email sudah dipakai. ('.$e->getMessage().')' : $e->getMessage(); }
}
top($id ? 'Edit Pelanggan' : 'Tambah Pelanggan');
echo '<h2>'.($id?'Edit':'Tambah').' Pelanggan</h2>';
if ($err) echo '<div class="msg">'.h($err).'</div>';
echo '<form method="post" class="panel formgrid">';
foreach ($f as $k) echo '<label class="fld">'.($k==='kode'?'Kode (otomatis)':ucfirst($k)).'<input name="'.$k.'" value="'.h($d[$k]).'"'.($k==='kode'?' readonly style="background:#eef2f7"':'').'></label>';
echo '<div class="actions"><button>Simpan</button> <a class="btn red" href="index.php">Batal</a></div></form>'; bottom();