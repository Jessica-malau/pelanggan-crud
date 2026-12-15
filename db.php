<?php
$c = require __DIR__.'/config.php';
try {
  $pdo = new PDO("mysql:host={$c['host']};port={$c['port']};dbname={$c['db']};charset=utf8mb4", $c['user'], $c['pass'],
    [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
} catch (PDOException $e) { http_response_code(500); die('<h3>Koneksi database gagal</h3><p>'.htmlspecialchars($e->getMessage()).'</p>'); }
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function badge($m){ $k = ['ON'=>'on','OFF'=>'off']; return '<span class="badge '.($k[$m] ?? 'mid').'">Index '.h($m).'</span>'; }
function css(){ return <<<'CSS'
:root{--navy:#1f3a5f;--teal:#2a9d8f;--teal2:#238a7e;--red:#e76f51;--bg:#eef2f7;--card:#fff;--line:#e3e9f0;--txt:#1d2733;--mut:#6b7785}
*{box-sizing:border-box}
body{margin:0;font-family:"Segoe UI",system-ui,Arial,sans-serif;background:var(--bg);color:var(--txt);line-height:1.5}
header{background:linear-gradient(90deg,#1f3a5f,#2b5278);box-shadow:0 2px 8px rgba(0,0,0,.15);position:sticky;top:0;z-index:5}
.bar{max-width:1100px;margin:auto;display:flex;align-items:center;gap:24px;padding:12px 20px;flex-wrap:wrap}
.brand{color:#fff;font-size:20px;font-weight:700}.brand b{color:#7fe0d2}
nav{display:flex;gap:6px;flex-wrap:wrap}
nav a{color:#cfe0f1;text-decoration:none;padding:8px 14px;border-radius:999px;font-weight:600;font-size:14px}
nav a:hover{background:rgba(255,255,255,.12);color:#fff}nav a.act{background:#fff;color:var(--navy)}
main{max-width:1100px;margin:24px auto;padding:0 20px}
h2{margin:0 0 14px;font-size:26px;color:var(--navy)}h3{margin:26px 0 8px;color:var(--navy)}
table{border-collapse:separate;border-spacing:0;width:100%;background:var(--card);border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(31,58,95,.08);margin:10px 0}
th{background:var(--navy);color:#fff;text-align:left;font-size:13px;letter-spacing:.3px;text-transform:uppercase}
td,th{padding:11px 14px}td{border-top:1px solid var(--line)}tr:hover td{background:#f6fafd}
input,select{padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;font:inherit;background:#fff}
input:focus,select:focus{outline:2px solid rgba(42,157,143,.35);border-color:var(--teal)}
button,.btn{background:var(--teal);color:#fff;border:0;padding:9px 16px;border-radius:8px;font:inherit;font-weight:600;text-decoration:none;cursor:pointer;display:inline-block;transition:.15s}
button:hover,.btn:hover{background:var(--teal2);transform:translateY(-1px)}
.red{background:var(--red)}.red:hover{background:#d65a3d}
.sm{padding:5px 11px;font-size:13px}.ghost{background:#e8f4f2;color:var(--teal2)}.ghost:hover{background:#d3ece8}
.msg{padding:12px 16px;border-radius:10px;background:#fff4e0;border-left:4px solid #f0a020;margin:12px 0}.ok{background:#e3f6ee;border-color:#2bb673}
.badge{display:inline-block;padding:3px 12px;border-radius:999px;font-size:13px;font-weight:700}
.on{background:#d6f5e6;color:#12794a}.off{background:#fde0da;color:#b23a20}.mid{background:#fff0cc;color:#8a6100}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:14px;margin:14px 0}
.card{background:var(--card);border-radius:12px;padding:18px;box-shadow:0 2px 10px rgba(31,58,95,.08);border-top:4px solid var(--teal)}
.card small{display:block;color:var(--mut);text-transform:uppercase;font-size:12px;font-weight:700}
.card b{font-size:28px;color:var(--navy)}
.toolbar{background:var(--card);padding:14px;border-radius:12px;box-shadow:0 2px 10px rgba(31,58,95,.08);margin:10px 0;display:flex;gap:8px;flex-wrap:wrap;align-items:center}
.panel{background:var(--card);border-radius:12px;padding:22px;box-shadow:0 2px 10px rgba(31,58,95,.08)}
.formgrid{display:grid;grid-template-columns:1fr 1fr;gap:14px 18px;max-width:720px}
.fld{display:flex;flex-direction:column;font-weight:600;font-size:14px;gap:5px}.fld input{font-weight:400}
.actions{grid-column:1/-1;display:flex;gap:8px;margin-top:6px}
pre{background:#14202e;color:#cfe8e4;padding:14px 16px;border-radius:10px;overflow:auto;font-size:13px}
code{background:#e8eef5;padding:2px 6px;border-radius:5px}
small{color:var(--mut)}
@media(max-width:700px){.formgrid{grid-template-columns:1fr}table{display:block;overflow-x:auto}}
CSS;
}
function top($t){
  $cur = basename($_SERVER['SCRIPT_NAME']);
  $nav = ['dashboard.php'=>'Dashboard','index.php'=>'Data','form.php'=>'+ Tambah','monitor.php'=>'Monitor Index','tulis.php'=>'Uji Tulis','log.php'=>'Log'];
  echo '<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($t).' - Pelanggan CRUD</title><style>'.css().'</style><header><div class="bar"><span class="brand">Pelanggan<b>CRUD</b></span><nav>';
  foreach ($nav as $f=>$l) echo '<a href="'.$f.'"'.($f===$cur?' class="act"':'').'>'.$l.'</a>';
  echo '</nav></div></header><main>';
}
function bottom(){ echo '</main></html>'; }
const IDX = ['idx_kode'=>['kode',1],'idx_email'=>['email',1],'idx_kota'=>['kota',0],'idx_umur'=>['umur',0]];
function idx_aktif($pdo){ return array_column($pdo->query('SHOW INDEX FROM pelanggan')->fetchAll(), 'Key_name'); }
function mode_index($pdo){ $n = count(array_intersect(array_keys(IDX), idx_aktif($pdo))); return $n==4 ? 'ON' : ($n==0 ? 'OFF' : 'SEBAGIAN'); }
function log_perf($pdo,$op,$ms,$ket=''){
  $pdo->exec('CREATE TABLE IF NOT EXISTS log_performa (id INT AUTO_INCREMENT PRIMARY KEY, waktu DATETIME DEFAULT CURRENT_TIMESTAMP, operasi VARCHAR(20), mode_index VARCHAR(10), waktu_ms DECIMAL(12,4), keterangan VARCHAR(120))');
  $pdo->prepare('INSERT INTO log_performa (operasi,mode_index,waktu_ms,keterangan) VALUES (?,?,?,?)')->execute([$op,mode_index($pdo),$ms,$ket]);
}
