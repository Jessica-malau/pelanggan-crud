<?php
require 'db.php'; top('Dashboard');
$t = $pdo->query('SELECT COUNT(*) n, ROUND(AVG(umur),1) a, MIN(umur) mn, MAX(umur) mx FROM pelanggan')->fetch();
echo '<h2>Dashboard Statistik</h2><p>'.badge(mode_index($pdo)).'</p><div class="cards">';
foreach ([['Total data',number_format($t['n'],0,',','.')],['Rata-rata umur',$t['a']],['Umur terendah',$t['mn']],['Umur tertinggi',$t['mx']]] as $c) echo '<div class="card"><small>'.$c[0].'</small><b>'.$c[1].'</b></div>';
echo '</div><h3>Jumlah pelanggan per kota</h3><table><tr><th>Kota</th><th>Jumlah</th></tr>';
foreach ($pdo->query('SELECT kota, COUNT(*) n FROM pelanggan GROUP BY kota ORDER BY n DESC')->fetchAll() as $r) echo '<tr><td>'.h($r['kota']).'</td><td>'.number_format($r['n'],0,',','.').'</td></tr>';
echo '</table>'; bottom();
