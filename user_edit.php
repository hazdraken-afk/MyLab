<?php
session_start();
require_once 'config/db_connect.php';

// Hanya admin boleh kemaskini pengguna
if (!isset($_SESSION['email']) || $_SESSION['peranan'] !== 'admin') {
  header('Location: index.php');
  exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
  header('Location: users.php');
  exit;
}

$email_asal = pg_escape_string($sambungan, trim($_GET['id']));

$hasil = pg_query($sambungan, "SELECT * FROM pengguna WHERE email='$email_asal'");
if (pg_num_rows($hasil) === 0) {
  header('Location: users.php');
  exit;
}
$data = pg_fetch_assoc($hasil);

$mesej = '';
$jenis_mesej = '';

// --- PROSES KEMASKINI ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kemaskini'])) {
  $nama    = pg_escape_string($sambungan, trim($_POST['nama_pemohon']));
  $email   = pg_escape_string($sambungan, trim($_POST['email']));
  $telefon = pg_escape_string($sambungan, trim($_POST['no_telefon']));
  $peranan = pg_escape_string($sambungan, trim($_POST['peranan'] ?? 'pensyarah'));

  if (empty($nama) || empty($email) || empty($telefon)) {
    $mesej = 'Sila lengkapkan semua maklumat yang diperlukan.';
    $jenis_mesej = 'ralat';
  } else {
    $sql = "UPDATE pengguna
            SET nama_pemohon='$nama', email='$email', no_telefon='$telefon', peranan='$peranan'
            WHERE email='$email_asal'";
    if (pg_query($sambungan, $sql)) {
      header('Location: users.php?status=terkemaskini');
      exit;
    } else {
      $mesej = 'Ralat sistem: ' . htmlspecialchars(pg_last_error($sambungan));
      $jenis_mesej = 'ralat';
    }
  }
  $data['nama_pemohon'] = $_POST['nama_pemohon'];
  $data['email']        = $_POST['email'];
  $data['no_telefon']   = $_POST['no_telefon'];
  $data['peranan']      = $_POST['peranan'] ?? $data['peranan'];
}

$tajuk_halaman = 'Kemaskini Pengguna';
require_once 'includes/header.php';
?>

<div class="d-flex align-items-center gap-2 mb-3">
  <a href="users.php" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i>Kembali
  </a>
  <h1 class="tajuk-seksyen mb-0"><i class="bi bi-pencil-square me-2"></i>Kemaskini Pengguna</h1>
</div>

<?php if ($mesej): ?>
<div class="makluman makluman-<?= $jenis_mesej ?>">
  <i class="bi bi-<?= $jenis_mesej==='berjaya' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?>"></i>
  <?= $mesej ?>
</div>
<?php endif; ?>

<div class="borang-kad">
  <div class="mb-3 p-3 rounded" style="background:var(--biru-muda);">
    <small class="text-muted">Emel Semasa (boleh diubah di bawah)</small>
    <div class="fw-bold" style="color:var(--biru-utama);font-size:1.1rem;">
      <?= htmlspecialchars($data['email']) ?>
    </div>
  </div>

  <form method="POST" action="">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nama Pemohon <span class="text-danger">*</span></label>
        <input type="text" name="nama_pemohon" class="form-control"
               value="<?= htmlspecialchars($data['nama_pemohon']) ?>" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Emel <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control"
               value="<?= htmlspecialchars($data['email']) ?>" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">No. Telefon <span class="text-danger">*</span></label>
        <input type="tel" name="no_telefon" class="form-control"
               value="<?= htmlspecialchars($data['no_telefon']) ?>" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Peranan</label>
        <select name="peranan" class="form-select">
          <option value="pensyarah" <?= $data['peranan']==='pensyarah' ? 'selected' : '' ?>>Pensyarah</option>
          <option value="admin" <?= $data['peranan']==='admin' ? 'selected' : '' ?>>Pentadbir (Admin)</option>
        </select>
      </div>
      <div class="col-12 d-flex gap-2 mt-2">
        <button type="submit" name="kemaskini" class="btn btn-atx-utama">
          <i class="bi bi-save me-1"></i>Simpan Perubahan
        </button>
        <a href="users.php" class="btn btn-outline-secondary">
          <i class="bi bi-x-lg me-1"></i>Batal
        </a>
      </div>
    </div>
  </form>
</div>

<?php require_once 'includes/footer.php'; ?>
