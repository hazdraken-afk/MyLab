<?php
// ============================================================
//  API Tempahan — JSON endpoint untuk paparan kalendar
// ============================================================
session_start();
require_once '../config/db_connect.php';

header('Content-Type: application/json; charset=utf-8');

$sudah_log_masuk = isset($_SESSION['email']);
$adalah_admin   = ($sudah_log_masuk && $_SESSION['peranan'] === 'admin');
$email_saya = $sudah_log_masuk ? $_SESSION['email'] : null;

// Ambil bulan & tahun dari parameter (default: bulan semasa)
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : (int)date('n');
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');

// Validate
if ($bulan < 1 || $bulan > 12) $bulan = (int)date('n');
if ($tahun < 2020 || $tahun > 2030) $tahun = (int)date('Y');

$bulan_str = str_pad($bulan, 2, '0', STR_PAD_LEFT);

// Dapatkan tarikh mula dan akhir bulan
$tarikh_mula  = "$tahun-$bulan_str-01";
$tarikh_akhir = date('Y-m-t', strtotime($tarikh_mula));

// Query: Semua tempahan akan ditarik (untuk melihat ketersediaan)
$sql = "SELECT t.id_tempahan, t.email, t.nama_bilik, t.tarikh_tempahan, 
               t.masa_mula, t.masa_tamat, t.status, p.nama_pemohon
        FROM tempahan t
        JOIN pengguna p ON t.email = p.email
        WHERE t.tarikh_tempahan BETWEEN '$tarikh_mula' AND '$tarikh_akhir'
        ORDER BY t.tarikh_tempahan ASC, t.masa_mula ASC";

$result = pg_query($sambungan, $sql);

$tempahan = [];
while ($row = pg_fetch_assoc($result)) {
    // Sembunyikan maklumat sensitif untuk pensyarah/pelawat jika bukan tempahan sendiri
    if ($adalah_admin || $row['email'] === $email_saya) {
        $nama = $row['nama_pemohon'];
        $emel = $row['email'];
    } else {
        $nama = 'Ditempah';
        $emel = '***';
    }

    $tempahan[] = [
        'id'          => (int)$row['id_tempahan'],
        'email'       => $emel,
        'nama'        => $nama,
        'bilik'       => $row['nama_bilik'],
        'tarikh'      => $row['tarikh_tempahan'],
        'masa_mula'   => substr($row['masa_mula'], 0, 5),
        'masa_tamat'  => substr($row['masa_tamat'], 0, 5),
        'status'      => $row['status'],
        'sendiri'     => ($row['email'] === $email_saya)
    ];
}

echo json_encode([
    'bulan'    => $bulan,
    'tahun'    => $tahun,
    'tempahan' => $tempahan,
    'admin'    => $adalah_admin,
    'log_masuk'=> $sudah_log_masuk
]);
