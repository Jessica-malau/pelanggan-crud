<?php
require 'db.php'; top('Log Performa'); echo '<h2>Monitor Log Performa</h2>';
try {
  echo '<h3>Rekap rata-rata (ms)</h3><table><tr><th>Operasi</th><th>Mode index</th><th>Jumlah catatan</th><th>Rata-rata (ms)</th></tr>';
  foreach ($pdo->query('SELECT operasi, mode_index, COUNT(*) kali, ROUND(AVG(waktu_ms),3) rata FROM log_performa GROUP BY operasi, mode_index ORDER BY operasi, mode_index')->fetchAll() as $r)
    echo '<tr><td>'.h($r['operasi']).'</td><td>'.h($r['mode_index']).'</td><td>'.$r['kali'].'</td><td>'.$r['rata'].'</td></tr>';
  echo '</table><h3>30 catatan terakhir</h3><table><tr><th>Waktu</th><th>Operasi</th><th>Index</th><th>ms</th><th>Keterangan</th></tr>';
  foreach ($pdo->query('SELECT * FROM log_performa ORDER BY id DESC LIMIT 30')->fetchAll() as $r)
    echo '<tr><td>'.h($r['waktu']).'</td><td>'.h($r['operasi']).'</td><td>'.h($r['mode_index']).'</td><td>'.h($r['waktu_ms']).'</td><td>'.h($r['keterangan']).'</td></tr>';
  echo '</table>';
} catch (PDOException $e) { echo '<p>Belum ada log. Jalankan uji pencarian atau uji tulis dulu.</p>'; }
bottom();
