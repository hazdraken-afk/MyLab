<?php
session_start();
require_once 'config/db_connect.php';

// Hanya admin dibenarkan mengakses halaman ini
if (!isset($_SESSION['email']) || $_SESSION['peranan'] !== 'admin') {
    $tajuk_halaman = 'Akses Ditolak';
    require_once 'includes/header.php';
    ?>
    <div class="akses-ditolak">
      <i class="bi bi-shield-lock akses-ditolak-ikon"></i>
      <h2 style="color:var(--biru-utama);font-weight:700;">Akses Ditolak</h2>
      <p class="text-muted">Halaman ini hanya boleh diakses oleh Pentadbir (Admin) sahaja.</p>
      <a href="index.php" class="btn btn-atx-utama mt-2">
        <i class="bi bi-house-door me-1"></i>Kembali ke Laman Utama
      </a>
    </div>
    <?php
    require_once 'includes/footer.php';
    exit;
}

$mesej       = '';
$jenis_mesej = '';

// Mesej daripada operasi lain
if (isset($_GET['status'])) {
  switch ($_GET['status']) {
    case 'tambah':       $mesej = 'Pengguna baru berjaya didaftarkan!';        $jenis_mesej = 'berjaya'; break;
    case 'terkemaskini': $mesej = 'Maklumat pengguna berjaya dikemaskini!';    $jenis_mesej = 'berjaya'; break;
    case 'terpadam':     $mesej = 'Pengguna berjaya dipadam daripada sistem.'; $jenis_mesej = 'berjaya'; break;
  }
}

// --- PROSES TAMBAH (Admin tambah pengguna baru) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
  $nama      = pg_escape_string($sambungan, trim($_POST['nama_pemohon']));
  $email     = pg_escape_string($sambungan, trim($_POST['email']));
  $telefon   = pg_escape_string($sambungan, trim($_POST['no_telefon']));
  $peranan   = pg_escape_string($sambungan, trim($_POST['peranan'] ?? 'pensyarah'));
  $kata_laluan_sementara = 'default123'; // Kata laluan sementara

  if (empty($nama) || empty($email) || empty($telefon)) {
    $mesej = 'Sila lengkapkan semua maklumat yang diperlukan.';
    $jenis_mesej = 'ralat';
  } else {
    $semak = pg_query($sambungan, "SELECT email FROM pengguna WHERE email='$email'");
    if (pg_num_rows($semak) > 0) {
      $mesej = "Emel <strong>$email</strong> sudah berdaftar dalam sistem.";
      $jenis_mesej = 'ralat';
    } else {
      $sql = "INSERT INTO pengguna (nama_pemohon, email, no_telefon, kata_laluan, peranan)
              VALUES ('$nama','$email','$telefon','$kata_laluan_sementara','$peranan')";
      if (pg_query($sambungan, $sql)) {
        header('Location: users.php?status=tambah');
        exit;
      } else {
        $mesej = 'Ralat sistem: ' . htmlspecialchars(pg_last_error($sambungan));
        $jenis_mesej = 'ralat';
      }
    }
  }
}

// Ambil senarai pengguna
$senarai = pg_query($sambungan, "SELECT * FROM pengguna ORDER BY nama_pemohon ASC");

$tajuk_halaman = 'Pengurusan Pengguna';
require_once 'includes/header.php';
?>

<h1 class="tajuk-seksyen"><i class="bi bi-people me-2"></i>Pengurusan Pengguna</h1>

<?php if ($mesej): ?>
<div class="makluman makluman-<?= $jenis_mesej ?>">
  <i class="bi bi-<?= $jenis_mesej==='berjaya' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?>"></i>
  <?= $mesej ?>
</div>
<?php endif; ?>

<!-- Borang Tambah -->
<div class="borang-kad">
  <h5 style="color:var(--biru-utama);font-weight:600;" class="mb-3">
    <i class="bi bi-person-plus me-2"></i>Daftar Pengguna Baru (oleh Admin)
  </h5>
  <form method="POST" action="">
    <div class="row g-3">
      <div class="col-md-3">
        <label class="form-label">Nama Pemohon <span class="text-danger">*</span></label>
        <input type="text" name="nama_pemohon" class="form-control" placeholder="Nama penuh" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Emel <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control" placeholder="emel@kolej.edu.my" required>
      </div>
      <div class="col-md-2">
        <label class="form-label">No. Telefon <span class="text-danger">*</span></label>
        <input type="tel" name="no_telefon" class="form-control" placeholder="0123456789" required>
      </div>
      <div class="col-md-1">
        <label class="form-label">Peranan</label>
        <select name="peranan" class="form-select">
          <option value="pensyarah">Pensyarah</option>
          <option value="admin">Admin</option>
        </select>
      </div>
      <div class="col-md-1 d-flex align-items-end">
        <button type="submit" name="tambah" class="btn btn-atx-utama w-100">
          <i class="bi bi-plus-lg"></i> Daftar
        </button>
      </div>
    </div>
    <div class="mt-2">
      <small class="text-muted">
        <i class="bi bi-info-circle me-1"></i>
        Kata laluan sementara: <code>default123</code> — Pengguna boleh tukar melalui Sign Up semula atau admin.
      </small>
    </div>
  </form>
</div>

<!-- Senarai Pengguna -->
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="tajuk-seksyen mb-0"><i class="bi bi-list-ul me-2"></i>Senarai Pengguna Berdaftar</h2>
  <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">
    <i class="bi bi-printer me-1"></i>Cetak
  </button>
</div>

<div class="jadual-bekas">
  <table class="table table-hover">
    <thead>
      <tr>
        <th>#</th>
        <th>Emel</th>
        <th>Nama Pemohon</th>
        <th>No. Telefon</th>
        <th>Peranan</th>
        <th class="text-center">Tindakan</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $bil = 1;
      if (pg_num_rows($senarai) > 0):
        while ($b = pg_fetch_assoc($senarai)): ?>
      <tr>
        <td><span class="no-baris"><?= $bil++ ?></span></td>
        <td><code><?= htmlspecialchars($b['email']) ?></code></td>
        <td class="fw-500"><?= htmlspecialchars($b['nama_pemohon']) ?></td>
        <td><?= htmlspecialchars($b['no_telefon']) ?></td>
        <td>
          <span class="baj-peranan baj-peranan-<?= $b['peranan'] ?>">
            <?= $b['peranan'] === 'admin' ? 'Pentadbir' : 'Pensyarah' ?>
          </span>
        </td>
        <td class="text-center">
          <a href="user_edit.php?id=<?= urlencode($b['email']) ?>"
             class="btn btn-sm btn-warning me-1">
            <i class="bi bi-pencil-fill"></i> Kemaskini
          </a>
          <button type="button" class="btn btn-sm btn-danger"
                  data-bs-toggle="modal" data-bs-target="#modalPadam"
                  data-id="<?= htmlspecialchars($b['email']) ?>"
                  data-nama="<?= htmlspecialchars($b['nama_pemohon']) ?>">
            <i class="bi bi-trash-fill"></i> Padam
          </button>
        </td>
      </tr>
      <?php endwhile;
      else: ?>
      <tr>
        <td colspan="7" class="text-center py-4 text-muted">
          <i class="bi bi-inbox fs-4 d-block mb-1"></i>Tiada pengguna berdaftar lagi.
        </td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<!-- Modal Pengesahan Padam -->
<div class="modal fade" id="modalPadam" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header" style="background:linear-gradient(135deg,#721c24,#dc3545);color:#fff;border:0;">
        <h5 class="modal-title">
          <i class="bi bi-exclamation-triangle-fill me-2"></i>Pengesahan Padam
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body py-4">
        <p class="mb-1">Adakah anda pasti ingin memadam pengguna:</p>
        <p class="fw-bold fs-6 mb-0" id="namaPadamTeks"></p>
        <p class="text-muted small mt-2">
          <i class="bi bi-info-circle me-1"></i>
          Semua tempahan yang berkaitan juga akan dipadam secara automatik.
        </p>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <form method="POST" action="actions/user_delete.php">
          <input type="hidden" name="email" id="inputNoMatrikPadam">
          <button type="submit" class="btn btn-danger">
            <i class="bi bi-trash-fill me-1"></i>Ya, Padam
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
const modalPadam = document.getElementById('modalPadam');
modalPadam.addEventListener('show.bs.modal', function(e) {
  const btn  = e.relatedTarget;
  document.getElementById('namaPadamTeks').textContent =
    btn.getAttribute('data-nama') + ' (' + btn.getAttribute('data-id') + ')';
  document.getElementById('inputNoMatrikPadam').value = btn.getAttribute('data-id');
});
</script>

<?php require_once 'includes/footer.php'; ?>
