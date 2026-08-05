<?php
session_start();
require_once 'config/db_connect.php';

// Jika sudah log masuk sebagai admin, redirect
if (isset($_SESSION['email']) && $_SESSION['peranan'] === 'admin') {
    header('Location: index.php');
    exit;
}

$mesej       = '';
$jenis_mesej = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kata_laluan = trim($_POST['kata_laluan']);

    if (empty($kata_laluan)) {
        $mesej = 'Sila masukkan kata laluan pentadbir.';
        $jenis_mesej = 'ralat';
    } else {
        // Cari akaun admin
        $sql = "SELECT * FROM pengguna WHERE peranan='admin' LIMIT 1";
        $hasil = pg_query($sambungan, $sql);

        if ($hasil && pg_num_rows($hasil) === 1) {
            $admin = pg_fetch_assoc($hasil);

            if ($kata_laluan === $admin['kata_laluan']) {
                $_SESSION['email']        = $admin['email'];
                $_SESSION['nama_pemohon'] = $admin['nama_pemohon'];
                $_SESSION['peranan']      = 'admin';

                header('Location: index.php');
                exit;
            } else {
                $mesej = 'Kata laluan tidak sah. Akses ditolak.';
                $jenis_mesej = 'ralat';
            }
        } else {
            $mesej = 'Tiada akaun pentadbir dalam sistem.';
            $jenis_mesej = 'ralat';
        }
    }
}

$tajuk_halaman = 'Log Masuk Pentadbir';
?><!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Log Masuk Pentadbir — MyLab">
  <title><?= $tajuk_halaman ?> — MyLab</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body class="auth-body">

<div class="auth-container" style="max-width:780px;min-height:480px;">
  <!-- Panel Kiri: Visual Admin -->
  <div class="auth-visual" style="background:linear-gradient(160deg,#0a0f1a 0%,#1a1a2e 40%,#16213e 100%);">
    <div class="auth-visual-content">
      <div class="admin-shield-icon">
        <i class="bi bi-shield-lock-fill"></i>
      </div>
      <h1 class="auth-visual-title" style="font-size:1.5rem;">Panel Pentadbir</h1>
      <p class="auth-visual-sub" style="letter-spacing:3px;">MYLAB ADMIN</p>
      <div class="auth-visual-desc">
        <i class="bi bi-key me-2"></i>
        Akses terhad kepada pentadbir sahaja
      </div>
    </div>
    <div class="auth-visual-circle auth-visual-circle-1" style="background:rgba(245,166,35,.08);"></div>
    <div class="auth-visual-circle auth-visual-circle-2" style="background:rgba(245,166,35,.05);"></div>
    <div class="auth-visual-circle auth-visual-circle-3" style="background:rgba(255,255,255,.04);"></div>
  </div>

  <!-- Panel Kanan: Borang -->
  <div class="auth-form-panel">
    <div class="auth-form-wrap" style="max-width:360px;">
      <h2 class="auth-form-title" style="font-size:1.3rem;">
        <i class="bi bi-shield-check me-2"></i>Log Masuk Pentadbir
      </h2>
      <p class="auth-form-subtitle">Masukkan kata laluan pentadbir untuk mengakses panel pengurusan</p>

      <?php if ($mesej): ?>
      <div class="makluman makluman-<?= $jenis_mesej ?>">
        <i class="bi bi-<?= $jenis_mesej==='berjaya' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?>"></i>
        <?= $mesej ?>
      </div>
      <?php endif; ?>

      <form method="POST" action="" class="auth-form">
        <div class="mb-4">
          <label class="form-label">
            <i class="bi bi-key me-1"></i>Kata Laluan Pentadbir
          </label>
          <div class="input-group">
            <span class="input-group-text" style="background:var(--biru-muda);border-color:#d1d9e0;">
              <i class="bi bi-lock-fill" style="color:var(--biru-utama);"></i>
            </span>
            <input type="password" name="kata_laluan" id="inputKataLaluanAdmin"
                   class="form-control form-control-lg"
                   placeholder="Masukkan kata laluan" required autofocus>
            <button class="btn btn-outline-secondary" type="button" id="togglePasswordAdmin">
              <i class="bi bi-eye" id="iconMataAdmin"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn-admin-login btn-lg w-100 mb-3">
          <i class="bi bi-shield-lock me-2"></i>Masuk sebagai Pentadbir
        </button>
      </form>

      <div class="auth-footer">
        <p class="mb-1">
          <a href="index.php" class="auth-link">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Laman Utama
          </a>
        </p>
        <p class="mb-0 small text-muted">
          Pelajar? <a href="login.php" class="auth-link">Log masuk di sini</a>
        </p>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('togglePasswordAdmin').addEventListener('click', function() {
  const input = document.getElementById('inputKataLaluanAdmin');
  const icon  = document.getElementById('iconMataAdmin');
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
