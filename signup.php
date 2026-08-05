<?php
session_start();
require_once 'config/db_connect.php';

// Jika sudah log masuk, redirect
if (isset($_SESSION['email'])) {
    header('Location: index.php');
    exit;
}

$mesej       = '';
$jenis_mesej = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama        = pg_escape_string($sambungan, trim($_POST['nama_pemohon']));
    $email       = pg_escape_string($sambungan, trim($_POST['email']));
    $telefon     = pg_escape_string($sambungan, trim($_POST['no_telefon']));
    $kata_laluan = trim($_POST['kata_laluan']);
    $sahkan_kl   = trim($_POST['sahkan_kata_laluan']);

    if (empty($nama) || empty($email) || empty($telefon) || empty($kata_laluan)) {
        $mesej = 'Sila lengkapkan semua maklumat yang diperlukan.';
        $jenis_mesej = 'ralat';
    } elseif (strlen($kata_laluan) < 6) {
        $mesej = 'Kata laluan mestilah sekurang-kurangnya 6 aksara.';
        $jenis_mesej = 'ralat';
    } elseif ($kata_laluan !== $sahkan_kl) {
        $mesej = 'Pengesahan kata laluan tidak sepadan. Sila cuba lagi.';
        $jenis_mesej = 'ralat';
    } else {
        // Semak jika emel sudah wujud
        $semak = pg_query($sambungan, "SELECT email FROM pengguna WHERE email='$email'");
        if (pg_num_rows($semak) > 0) {
            $mesej = "Emel <strong>$email</strong> sudah berdaftar. Sila <a href='login.php'>log masuk</a>.";
            $jenis_mesej = 'ralat';
        } else {
            $sql = "INSERT INTO pengguna (nama_pemohon, email, no_telefon, kata_laluan, peranan)
                    VALUES ('$nama','$email','$telefon','$kata_laluan','pensyarah')";

            if (pg_query($sambungan, $sql)) {
                header('Location: login.php?status=daftar');
                exit;
            } else {
                $mesej = 'Ralat sistem: ' . htmlspecialchars(pg_last_error($sambungan));
                $jenis_mesej = 'ralat';
            }
        }
    }
}

$tajuk_halaman = 'Daftar Akaun';
?><!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Daftar Akaun Baru — MyLab">
  <title><?= $tajuk_halaman ?> — MyLab</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body class="auth-body">

<div class="auth-container">
  <!-- Panel Kiri: Visual -->
  <div class="auth-visual">
    <div class="auth-visual-content">
      <i class="bi bi-book-half auth-visual-icon"></i>
      <h1 class="auth-visual-title">MyLab</h1>
      <p class="auth-visual-sub" style="letter-spacing:3px;">SISTEM TEMPAHAN BILIK</p>
      <div class="auth-visual-desc">
        <i class="bi bi-person-check me-2"></i>
        Daftar akaun anda untuk mula menempah bilik perpustakaan
      </div>
    </div>
    <div class="auth-visual-circle auth-visual-circle-1"></div>
    <div class="auth-visual-circle auth-visual-circle-2"></div>
    <div class="auth-visual-circle auth-visual-circle-3"></div>
  </div>

  <!-- Panel Kanan: Borang -->
  <div class="auth-form-panel">
    <div class="auth-form-wrap">
      <h2 class="auth-form-title">
        <i class="bi bi-person-plus me-2"></i>Daftar Akaun Baru
      </h2>
      <p class="auth-form-subtitle">Lengkapkan maklumat anda untuk mendaftar</p>

      <?php if ($mesej): ?>
      <div class="makluman makluman-<?= $jenis_mesej ?>">
        <i class="bi bi-<?= $jenis_mesej==='berjaya' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?>"></i>
        <?= $mesej ?>
      </div>
      <?php endif; ?>

      <form method="POST" action="" class="auth-form">
        <div class="row g-3">

          <div class="col-md-6">
            <label class="form-label">
              <i class="bi bi-person me-1"></i>Nama Penuh <span class="text-danger">*</span>
            </label>
            <input type="text" name="nama_pemohon" class="form-control"
                   placeholder="Nama penuh anda" required
                   value="<?= isset($_POST['nama_pemohon']) ? htmlspecialchars($_POST['nama_pemohon']) : '' ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">
              <i class="bi bi-envelope me-1"></i>Emel <span class="text-danger">*</span>
            </label>
            <input type="email" name="email" class="form-control"
                   placeholder="emel@kvkangar.edu.my" required
                   value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">
              <i class="bi bi-telephone me-1"></i>No. Telefon <span class="text-danger">*</span>
            </label>
            <input type="tel" name="no_telefon" class="form-control"
                   placeholder="0123456789" required
                   value="<?= isset($_POST['no_telefon']) ? htmlspecialchars($_POST['no_telefon']) : '' ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">
              <i class="bi bi-lock me-1"></i>Kata Laluan <span class="text-danger">*</span>
            </label>
            <input type="password" name="kata_laluan" class="form-control"
                   placeholder="Min. 6 aksara" required minlength="6">
          </div>
          <div class="col-md-6">
            <label class="form-label">
              <i class="bi bi-lock-fill me-1"></i>Sahkan Kata Laluan <span class="text-danger">*</span>
            </label>
            <input type="password" name="sahkan_kata_laluan" class="form-control"
                   placeholder="Ulang kata laluan" required minlength="6">
          </div>
        </div>

        <button type="submit" class="btn btn-atx-utama btn-lg w-100 mt-4 mb-3">
          <i class="bi bi-person-check me-2"></i>Daftar Akaun
        </button>
      </form>

      <div class="auth-footer">
        <p class="mb-0">Sudah mempunyai akaun?
          <a href="login.php" class="auth-link">
            <i class="bi bi-box-arrow-in-right me-1"></i>Log Masuk
          </a>
        </p>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
