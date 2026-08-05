<?php
session_start();
require_once 'config/db_connect.php';

// Mesti log masuk
if (!isset($_SESSION['email'])) {
  header('Location: login.php');
  exit;
}

$adalah_admin   = ($_SESSION['peranan'] === 'admin');
$email_saya = $_SESSION['email'];

$SENARAI_BILIK = [
  'Bilik Perbincangan A',
  'Bilik Perbincangan B',
  'Bilik Perbincangan C',
  'Ruang Belajar 1',
  'Ruang Belajar 2',
  'Makmal Komputer',
  'Auditorium Kecil',
];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  header('Location: bookings.php');
  exit;
}

$id = (int) $_GET['id'];
$hasil = pg_query($sambungan, "SELECT * FROM tempahan WHERE id_tempahan=$id");
if (pg_num_rows($hasil) === 0) {
  header('Location: bookings.php');
  exit;
}
$data = pg_fetch_assoc($hasil);

// Pelajar hanya boleh edit tempahan sendiri
if (!$adalah_admin && $data['email'] !== $email_saya) {
  header('Location: bookings.php');
  exit;
}

$mesej       = '';
$jenis_mesej = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kemaskini'])) {
  // Pelajar tak boleh tukar pemohon
  if ($adalah_admin) {
    $email = pg_escape_string($sambungan, trim($_POST['email']));
  } else {
    $email = $email_saya;
  }

  $nama_bilik = pg_escape_string($sambungan, trim($_POST['nama_bilik']));
  $tarikh     = pg_escape_string($sambungan, trim($_POST['tarikh_tempahan']));
  $masa_mula  = pg_escape_string($sambungan, trim($_POST['masa_mula']));
  $masa_tamat = pg_escape_string($sambungan, trim($_POST['masa_tamat']));

  if (empty($email)||empty($nama_bilik)||empty($tarikh)||empty($masa_mula)||empty($masa_tamat)) {
    $mesej = 'Sila lengkapkan semua maklumat yang diperlukan.';
    $jenis_mesej = 'ralat';
  } elseif ($masa_tamat <= $masa_mula) {
    $mesej = 'Masa tamat mesti lebih lewat daripada masa mula.';
    $jenis_mesej = 'ralat';
  } else {
    $semak = pg_query($sambungan,
      "SELECT id_tempahan FROM tempahan
       WHERE nama_bilik='$nama_bilik'
         AND tarikh_tempahan='$tarikh'
         AND masa_mula < '$masa_tamat'
         AND masa_tamat > '$masa_mula'
         AND status IN ('menunggu','diluluskan')
         AND id_tempahan != $id");

    if (pg_num_rows($semak) > 0) {
      $mesej = "⚠ Bilik <strong>$nama_bilik</strong> telah ditempah pada masa tersebut. Sila pilih masa atau bilik yang lain.";
      $jenis_mesej = 'amaran';
    } else {
      $sql = "UPDATE tempahan
              SET email='$email', nama_bilik='$nama_bilik',
                  tarikh_tempahan='$tarikh', masa_mula='$masa_mula', masa_tamat='$masa_tamat'
              WHERE id_tempahan=$id";
      if (pg_query($sambungan, $sql)) {
        header('Location: bookings.php?status=terkemaskini');
        exit;
      } else {
        $mesej = 'Ralat sistem: ' . htmlspecialchars(pg_last_error($sambungan));
        $jenis_mesej = 'ralat';
      }
    }
  }
  $data['email']           = $_POST['email'] ?? $email;
  $data['nama_bilik']      = $_POST['nama_bilik'];
  $data['tarikh_tempahan'] = $_POST['tarikh_tempahan'];
  $data['masa_mula']       = $_POST['masa_mula'];
  $data['masa_tamat']      = $_POST['masa_tamat'];
}

// Admin boleh pilih mana-mana pengguna
if ($adalah_admin) {
  $senarai_pengguna = pg_query($sambungan, "SELECT email, nama_pemohon FROM pengguna ORDER BY nama_pemohon ASC");
}

$tajuk_halaman = 'Kemaskini Tempahan';
require_once 'includes/header.php';
?>

<div class="d-flex align-items-center gap-2 mb-3">
  <a href="bookings.php" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i>Kembali
  </a>
  <h1 class="tajuk-seksyen mb-0"><i class="bi bi-pencil-square me-2"></i>Kemaskini Tempahan</h1>
</div>

<?php if ($mesej): ?>
<div class="makluman makluman-<?= $jenis_mesej ?>">
  <i class="bi bi-<?= $jenis_mesej==='berjaya' ? 'check-circle-fill' : ($jenis_mesej==='amaran' ? 'exclamation-triangle-fill' : 'x-circle-fill') ?>"></i>
  <?= $mesej ?>
</div>
<?php endif; ?>

<div class="borang-kad">
  <div class="mb-3 p-3 rounded d-flex align-items-center justify-content-between" style="background:var(--biru-muda);">
    <div>
      <small class="text-muted">ID Tempahan</small>
      <div class="fw-bold" style="color:var(--biru-utama);">#<?= $id ?></div>
    </div>
    <span class="baj-status baj-status-<?= $data['status'] ?>">
      <?= ucfirst($data['status']) ?>
    </span>
  </div>

  <form method="POST" action="">
    <div class="row g-3">
      <?php if ($adalah_admin): ?>
      <div class="col-md-6">
        <label class="form-label">Nama Pemohon <span class="text-danger">*</span></label>
        <select name="email" class="form-select" required>
          <option value="">— Pilih Pemohon —</option>
          <?php while ($p = pg_fetch_assoc($senarai_pengguna)): ?>
          <option value="<?= htmlspecialchars($p['email']) ?>"
            <?= $p['email']===$data['email'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($p['nama_pemohon']) ?> (<?= htmlspecialchars($p['email']) ?>)
          </option>
          <?php endwhile; ?>
        </select>
      </div>
      <?php else: ?>
      <div class="col-md-6">
        <label class="form-label">Nama Pemohon</label>
        <input type="text" class="form-control" disabled
               value="<?= htmlspecialchars($_SESSION['nama_pemohon']) ?> (<?= htmlspecialchars($email_saya) ?>)">
      </div>
      <?php endif; ?>
      <div class="col-md-6">
        <label class="form-label">Nama Bilik <span class="text-danger">*</span></label>
        <select name="nama_bilik" class="form-select" required>
          <option value="">— Pilih Bilik —</option>
          <?php foreach ($SENARAI_BILIK as $bilik): ?>
          <option value="<?= $bilik ?>" <?= $bilik===$data['nama_bilik'] ? 'selected' : '' ?>>
            <?= $bilik ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Tarikh Tempahan <span class="text-danger">*</span></label>
        <input type="date" name="tarikh_tempahan" class="form-control"
               value="<?= htmlspecialchars($data['tarikh_tempahan']) ?>" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Masa Mula <span class="text-danger">*</span></label>
        <input type="time" name="masa_mula" class="form-control"
               value="<?= htmlspecialchars(substr($data['masa_mula'],0,5)) ?>" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Masa Tamat <span class="text-danger">*</span></label>
        <input type="time" name="masa_tamat" class="form-control"
               value="<?= htmlspecialchars(substr($data['masa_tamat'],0,5)) ?>" required>
      </div>
      <div class="col-12 d-flex gap-2 mt-2">
        <button type="submit" name="kemaskini" class="btn btn-atx-utama">
          <i class="bi bi-save me-1"></i>Simpan Perubahan
        </button>
        <a href="bookings.php" class="btn btn-outline-secondary">
          <i class="bi bi-x-lg me-1"></i>Batal
        </a>
      </div>
    </div>
  </form>
</div>

<?php require_once 'includes/footer.php'; ?>
