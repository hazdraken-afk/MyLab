<?php
// ============================================================
//  API Kelulusan — JSON endpoint untuk AJAX lulus/tolak/pulang
// ============================================================
session_start();
require_once '../config/db_connect.php';

header('Content-Type: application/json; charset=utf-8');

// Mesti admin
if (!isset($_SESSION['email']) || $_SESSION['peranan'] !== 'admin') {
    echo json_encode(['berjaya' => false, 'mesej' => 'Akses ditolak']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ralat' => 'Kaedah tidak dibenarkan']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$jenis     = isset($input['jenis']) ? $input['jenis'] : '';
$id        = isset($input['id']) ? (int)$input['id'] : 0;
$keputusan = isset($input['keputusan']) ? $input['keputusan'] : '';

if ($id < 1) {
    echo json_encode(['ralat' => 'ID tidak sah']);
    exit;
}

// ── TEMPAHAN ──
if ($jenis === 'tempahan') {
    if (!in_array($keputusan, ['diluluskan', 'ditolak'])) {
        echo json_encode(['ralat' => 'Keputusan tidak sah']);
        exit;
    }

    $r = pg_query($sambungan, "SELECT status FROM tempahan WHERE id_tempahan=$id");
    if (!$r || pg_num_rows($r) === 0) {
        echo json_encode(['ralat' => 'Tempahan tidak dijumpai']);
        exit;
    }
    $row = pg_fetch_assoc($r);
    if ($row['status'] !== 'menunggu') {
        echo json_encode(['ralat' => 'Tempahan ini sudah diproses']);
        exit;
    }

    pg_query($sambungan, "UPDATE tempahan SET status='$keputusan' WHERE id_tempahan=$id");

    $label = $keputusan === 'diluluskan' ? 'Diluluskan' : 'Ditolak';
    echo json_encode([
        'berjaya'   => true,
        'status'    => $keputusan,
        'label'     => $label,
        'mesej'     => "Tempahan telah $label!",
    ]);
    exit;
}

echo json_encode(['ralat' => 'Jenis tidak sah. Gunakan: tempahan']);
