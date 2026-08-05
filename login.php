<?php
session_start();
require_once 'config/db_connect.php';

// Jika sudah log masuk, redirect ke halaman utama
if (isset($_SESSION['email'])) {
    header('Location: index.php');
    exit;
}

$mesej       = '';
$jenis_mesej = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email  = pg_escape_string($sambungan, trim($_POST['email']));
    $kata_laluan = trim($_POST['kata_laluan']);

    if (empty($email) || empty($kata_laluan)) {
        $mesej = 'Sila masukkan Emel dan Kata Laluan.';
        $jenis_mesej = 'ralat';
    } else {
        $sql = "SELECT * FROM pengguna WHERE email='$email'";
        $hasil = pg_query($sambungan, $sql);

        if ($hasil && pg_num_rows($hasil) === 1) {
            $pengguna = pg_fetch_assoc($hasil);

            if ($kata_laluan === $pengguna['kata_laluan']) {
                // Berjaya log masuk — set session
                $_SESSION['email']        = $pengguna['email'];
                $_SESSION['nama_pemohon'] = $pengguna['nama_pemohon'];
                $_SESSION['peranan']      = $pengguna['peranan'];

                header('Location: index.php');
                exit;
            } else {
                $mesej = 'Kata laluan tidak sah. Sila cuba lagi.';
                $jenis_mesej = 'ralat';
            }
        } else {
            $mesej = 'Emel tidak dijumpai. Sila daftar akaun terlebih dahulu.';
            $jenis_mesej = 'ralat';
        }
    }
}

if (isset($_GET['status'])) {
    if ($_GET['status'] === 'daftar') {
        $mesej = 'Akaun berjaya didaftarkan! Sila log masuk.';
        $jenis_mesej = 'berjaya';
    } elseif ($_GET['status'] === 'logout') {
        $mesej = 'Anda telah berjaya log keluar.';
        $jenis_mesej = 'berjaya';
    }
}

$tajuk_halaman = 'Log Masuk';
?><!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Log Masuk ke MyLab">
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
        <i class="bi bi-shield-lock me-2"></i>
        Portal Pendaftaran Pengguna & Tempahan Bilik Perpustakaan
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
        <i class="bi bi-box-arrow-in-right me-2"></i>Log Masuk
      </h2>
      <p class="auth-form-subtitle">Masukkan butiran anda untuk mengakses sistem</p>

      <?php if ($mesej): ?>
      <div class="makluman makluman-<?= $jenis_mesej ?>">
        <i class="bi bi-<?= $jenis_mesej==='berjaya' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?>"></i>
        <?= $mesej ?>
      </div>
      <?php endif; ?>

      <form method="POST" action="" class="auth-form">
        <div class="mb-3">
          <label class="form-label">
            <i class="bi bi-envelope me-1"></i>Emel
          </label>
          <input type="email" name="email" class="form-control form-control-lg"
                 placeholder="cth: emel@kvkangar.edu.my" required autofocus
                 value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
        </div>

        <div class="mb-4">
          <label class="form-label">
            <i class="bi bi-lock me-1"></i>Kata Laluan
          </label>
          <div class="input-group">
            <input type="password" name="kata_laluan" id="inputKataLaluan"
                   class="form-control form-control-lg"
                   placeholder="Masukkan kata laluan" required>
            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
              <i class="bi bi-eye" id="iconMata"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn-atx-utama btn-lg w-100 mb-3">
          <i class="bi bi-box-arrow-in-right me-2"></i>Log Masuk
        </button>
      </form>

      <div class="auth-footer">
        <p class="mb-0">Belum mempunyai akaun?
          <a href="signup.php" class="auth-link">
            <i class="bi bi-person-plus me-1"></i>Daftar Sekarang
          </a>
        </p>
        <p class="mb-0 mt-3 pt-3 border-top" style="border-color: rgba(0,0,0,0.05) !important;">
          Pentadbir Sistem?
          <a href="admin_login.php" class="auth-link" style="color: var(--atx-aksen);">
            <i class="bi bi-shield-lock me-1"></i>Log Masuk Pentadbir
          </a>
        </p>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Toggle password visibility
document.getElementById('togglePassword').addEventListener('click', function() {
  const input = document.getElementById('inputKataLaluan');
  const icon  = document.getElementById('iconMata');
  if (input.type === 'password') {
    input.type = 'text';
    icon.className = 'bi bi-eye-slash';
  } else {
    input.type = 'password';
    icon.className = 'bi bi-eye';
  }
});
</script>
</body>
</html>
