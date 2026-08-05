<?php
// ============================================================
//  API Statistik — JSON endpoint untuk grafik dashboard admin
// ============================================================
session_start();
require_once '../config/db_connect.php';

header('Content-Type: application/json; charset=utf-8');

// Mesti admin
if (!isset($_SESSION['email']) || $_SESSION['peranan'] !== 'admin') {
    echo json_encode(['ralat' => 'Akses ditolak']);
    exit;
}

$data = [];

// 1. Tempahan Harian (7 hari terakhir)
$tempahan_harian = [];
for ($i = 6; $i >= 0; $i--) {
    $tarikh = date('Y-m-d', strtotime("-$i days"));
    $label = date('d M', strtotime($tarikh));
    
    $r = pg_query($sambungan, "SELECT COUNT(*) AS jum FROM tempahan WHERE tarikh_tempahan = '$tarikh'");
    $jum = pg_fetch_assoc($r)['jum'];
    
    $tempahan_harian[] = ['label' => $label, 'nilai' => (int)$jum];
}
$data['tempahan_harian'] = $tempahan_harian;

// 2. Tempahan Mingguan (4 minggu terakhir)
$tempahan_mingguan = [];
for ($i = 3; $i >= 0; $i--) {
    $mula  = date('Y-m-d', strtotime("monday -$i weeks"));
    $akhir = date('Y-m-d', strtotime("sunday -$i weeks"));
    $label = date('d M', strtotime($mula)) . ' - ' . date('d M', strtotime($akhir));

    $r = pg_query($sambungan, "SELECT COUNT(*) AS jum FROM tempahan WHERE tarikh_tempahan BETWEEN '$mula' AND '$akhir'");
    $jum = pg_fetch_assoc($r)['jum'];

    $tempahan_mingguan[] = ['label' => $label, 'nilai' => (int)$jum];
}
$data['tempahan_mingguan'] = $tempahan_mingguan;

// 3. Tempahan Bulanan (6 bulan terakhir)
$tempahan_bulanan = [];
for ($i = 5; $i >= 0; $i--) {
    $bulan = date('m', strtotime("-$i months"));
    $tahun = date('Y', strtotime("-$i months"));
    $label = date('M Y', strtotime("-$i months"));
    
    $r = pg_query($sambungan, "SELECT COUNT(*) AS jum FROM tempahan WHERE MONTH(tarikh_tempahan) = '$bulan' AND YEAR(tarikh_tempahan) = '$tahun'");
    $jum = pg_fetch_assoc($r)['jum'];
    
    $tempahan_bulanan[] = ['label' => $label, 'nilai' => (int)$jum];
}
$data['tempahan_bulanan'] = $tempahan_bulanan;

// 4. Tempahan Tahunan (5 tahun terakhir)
$tempahan_tahunan = [];
for ($i = 4; $i >= 0; $i--) {
    $tahun = date('Y', strtotime("-$i years"));
    $label = $tahun;
    
    $r = pg_query($sambungan, "SELECT COUNT(*) AS jum FROM tempahan WHERE YEAR(tarikh_tempahan) = '$tahun'");
    $jum = pg_fetch_assoc($r)['jum'];
    
    $tempahan_tahunan[] = ['label' => $label, 'nilai' => (int)$jum];
}
$data['tempahan_tahunan'] = $tempahan_tahunan;

echo json_encode($data);
