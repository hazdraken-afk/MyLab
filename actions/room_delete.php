<?php
session_start();
require_once '../config/db_connect.php';

// Hanya admin boleh padam bilik
if (!isset($_SESSION['email']) || $_SESSION['peranan'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_bilik'])) {
    $id = (int)$_POST['id_bilik'];
    
    // Ambil nama gambar sebelum padam rekod
    $query = pg_query($sambungan, "SELECT gambar FROM bilik WHERE id_bilik = $id");
    if ($row = pg_fetch_assoc($query)) {
        $nama_gambar = $row['gambar'];
        
        $sql = "DELETE FROM bilik WHERE id_bilik = $id";
        if (pg_query($sambungan, $sql)) {
            // Padam fail fizikal jika bukan default
            if ($nama_gambar !== 'default_room.png' && file_exists('assets/img/rooms/' . $nama_gambar)) {
                unlink('assets/img/rooms/' . $nama_gambar);
            }
            header('Location: ../rooms.php?status=terpadam');
        } else {
            header('Location: ../rooms.php?status=ralat_padam');
        }
    } else {
        header('Location: ../rooms.php');
    }
} else {
    header('Location: ../rooms.php');
}
exit;
?>
