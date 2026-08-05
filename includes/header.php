<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$tajuk_halaman   = isset($tajuk_halaman) ? htmlspecialchars($tajuk_halaman) : 'MyLab';
$halaman_semasa  = basename($_SERVER['PHP_SELF']);
$sudah_log_masuk = isset($_SESSION['email']);
$adalah_admin    = ($sudah_log_masuk && isset($_SESSION['peranan']) && $_SESSION['peranan'] === 'admin');
?><!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="MyLab — Tempahan Bilik">
  <title><?= $tajuk_halaman ?> — MyLab</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light"
     style="background:rgba(255,255,255,0.9);">
  <div class="container">

    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
      <i class="bi bi-book-half fs-3"></i>
      <div>
        <div class="fw-bold lh-1" style="font-size:1rem;letter-spacing:.3px;">MyLab</div>
        <div style="font-size:.62rem;opacity:.7;letter-spacing:2.5px;font-weight:400;">KOLEJ VOKASIONAL KANGAR</div>
      </div>
    </a>

    <button class="navbar-toggler border-0" type="button"
            data-bs-toggle="collapse" data-bs-target="#navMenu"
            aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <!-- Menu Kiri -->
      <ul class="navbar-nav me-auto align-items-lg-center gap-1">
        <li class="nav-item">
          <a class="nav-link <?= $halaman_semasa==='index.php' ? 'active':'' ?>" href="index.php">
            <i class="bi bi-house-door me-1"></i>Laman Utama
          </a>
        </li>

        <?php if ($sudah_log_masuk): ?>
        <li class="nav-item">
          <a class="nav-link <?= $halaman_semasa==='bookings.php' ? 'active':'' ?>" href="bookings.php">
            <i class="bi bi-calendar2-check me-1"></i>Tempahan Bilik
          </a>
        </li>

        <?php endif; ?>
        <?php if ($adalah_admin): ?>
        <li class="nav-item">
          <a class="nav-link <?= $halaman_semasa==='users.php' ? 'active':'' ?>" href="users.php">
            <i class="bi bi-people me-1"></i>Pengurusan Pengguna
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $halaman_semasa==='rooms.php' || $halaman_semasa==='room_edit.php' ? 'active':'' ?>" href="rooms.php">
            <i class="bi bi-door-open me-1"></i>Pengurusan Bilik
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $halaman_semasa==='maklum_balas.php' ? 'active':'' ?>" href="maklum_balas.php">
            <i class="bi bi-star-half me-1"></i>Maklum Balas
          </a>
        </li>
        <?php endif; ?>
      </ul>

      <!-- Menu Kanan: Login/SignUp ATAU Profil -->
      <ul class="navbar-nav align-items-lg-center gap-1">
        <?php if ($sudah_log_masuk): ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#"
             role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="nav-avatar">
              <i class="bi bi-person-fill"></i>
            </span>
            <span>
              <span class="d-block lh-1" style="font-size:.85rem;font-weight:600;">
                <?= htmlspecialchars($_SESSION['nama_pemohon']) ?>
              </span>
              <span class="d-block" style="font-size:.68rem;opacity:.7;">
                <?= $_SESSION['peranan'] === 'admin' ? 'Pentadbir' : 'Pensyarah' ?>
              </span>
            </span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow border-0">
            <li>
              <span class="dropdown-item-text small text-muted">
                <i class="bi bi-envelope me-1"></i>
                <?= htmlspecialchars($_SESSION['email']) ?>
              </span>
            </li>
            <li><hr class="dropdown-divider"></li>
            <?php if (!$adalah_admin): ?>
            <li>
              <a class="dropdown-item" href="profile.php">
                <i class="bi bi-person-circle me-2"></i>Profil Saya
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <?php endif; ?>
            <li>
              <a class="dropdown-item text-danger" href="actions/logout.php">
                <i class="bi bi-box-arrow-right me-2"></i>Log Keluar
              </a>
            </li>
          </ul>
        </li>
        <?php else: ?>
        <li class="nav-item">
          <a class="nav-link <?= $halaman_semasa==='login.php' ? 'active':'' ?>" href="login.php">
            <i class="bi bi-box-arrow-in-right me-1"></i>Log Masuk
          </a>
        </li>
        <li class="nav-item ms-lg-1">
          <a class="btn btn-daftar-nav" href="signup.php">
            <i class="bi bi-person-plus me-1"></i>Daftar
          </a>
        </li>
        <?php endif; ?>
      </ul>
    </div>

  </div>
</nav>

<div class="container py-4">
