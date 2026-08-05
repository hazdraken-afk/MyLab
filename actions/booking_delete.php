<?php
session_start();
require_once '../config/db_connect.php';

// Mesti log masuk
if (!isset($_SESSION['email'])) {
  header('Location: ../login.php');
  exit;
}

$adalah_admin   = ($_SESSION['peranan'] === 'admin');
$email_saya = $_SESSION['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_tempahan'])) {
  $id = (int) $_POST['id_tempahan'];

  // Semak pemilikan tempahan (pensyarah hanya boleh padam milik sendiri)
  if (!$adalah_admin) {
    $semak = pg_query($sambungan, "SELECT email FROM tempahan WHERE id_tempahan=$id");
    if ($semak && pg_num_rows($semak) > 0) {
      $row = pg_fetch_assoc($semak);
      if ($row['email'] !== $email_saya) {
        header('Location: ../bookings.php');
        exit;
      }
    }
  }

  pg_query($sambungan, "DELETE FROM tempahan WHERE id_tempahan=$id");
  header('Location: ../bookings.php?status=terpadam');
  exit;
}

header('Location: ../bookings.php');
exit;
