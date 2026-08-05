<?php
session_start();
require_once '../config/db_connect.php';

// Hanya admin boleh padam pengguna
if (!isset($_SESSION['email']) || $_SESSION['peranan'] !== 'admin') {
  header('Location: ../index.php');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
  $email = pg_escape_string($sambungan, trim($_POST['email']));
  pg_query($sambungan, "DELETE FROM pengguna WHERE email='$email'");
  header('Location: ../users.php?status=terpadam');
  exit;
}

header('Location: ../users.php');
exit;
