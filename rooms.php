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
    case 'tambah':       $mesej = 'Bilik baru berjaya ditambah!';              $jenis_mesej = 'berjaya'; break;
    case 'terkemaskini': $mesej = 'Maklumat bilik berjaya dikemaskini!';       $jenis_mesej = 'berjaya'; break;
    case 'terpadam':     $mesej = 'Bilik berjaya dipadam daripada sistem.';    $jenis_mesej = 'berjaya'; break;
    case 'ralat_padam':  $mesej = 'Bilik tidak dapat dipadam.';                $jenis_mesej = 'ralat'; break;
  }
}

// --- PROSES TAMBAH (Admin tambah bilik baru) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
  $nama_bilik = pg_escape_string($sambungan, trim($_POST['nama_bilik']));
  $kapasiti   = (int)$_POST['kapasiti'];
  $status     = pg_escape_string($sambungan, $_POST['status']);
  $nama_gambar = 'default_room.png';

  // Proses URL Gambar (Prioriti kepada URL jika diisi)
  if (!empty($_POST['gambar_url'])) {
    $nama_gambar = pg_escape_string($sambungan, trim($_POST['gambar_url']));
  }
  // Proses Muat Naik Gambar
  elseif (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
    $ekstensi_dibenarkan = ['jpg', 'jpeg', 'png', 'webp'];
    $nama_fail = $_FILES['gambar']['name'];
    $tmp_fail  = $_FILES['gambar']['tmp_name'];
    $ext       = strtolower(pathinfo($nama_fail, PATHINFO_EXTENSION));

    if (in_array($ext, $ekstensi_dibenarkan)) {
      $nama_gambar = time() . '_' . uniqid() . '.' . $ext;
      move_uploaded_file($tmp_fail, 'assets/img/rooms/' . $nama_gambar);
    }
  }

  if (empty($nama_bilik) || empty($kapasiti)) {
    $mesej = 'Sila lengkapkan maklumat bilik.';
    $jenis_mesej = 'ralat';
  } else {
    $semak = pg_query($sambungan, "SELECT id_bilik FROM bilik WHERE nama_bilik='$nama_bilik'");
    if (pg_num_rows($semak) > 0) {
      $mesej = "Bilik <strong>$nama_bilik</strong> sudah wujud dalam sistem.";
      $jenis_mesej = 'ralat';
    } else {
      $sql = "INSERT INTO bilik (nama_bilik, kapasiti, gambar, status)
              VALUES ('$nama_bilik', $kapasiti, '$nama_gambar', '$status')";
      if (pg_query($sambungan, $sql)) {
        header('Location: rooms.php?status=tambah');
        exit;
      } else {
        $mesej = 'Ralat sistem: ' . htmlspecialchars(pg_last_error($sambungan));
        $jenis_mesej = 'ralat';
      }
    }
  }
}

// Ambil senarai bilik
$senarai = pg_query($sambungan, "SELECT * FROM bilik ORDER BY nama_bilik ASC");

$tajuk_halaman = 'Pengurusan Bilik';
require_once 'includes/header.php';
?>

<h1 class="tajuk-seksyen"><i class="bi bi-door-open me-2"></i>Pengurusan Bilik</h1>

<?php if ($mesej): ?>
<div class="makluman makluman-<?= $jenis_mesej ?>">
  <i class="bi bi-<?= $jenis_mesej==='berjaya' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?>"></i>
  <?= $mesej ?>
</div>
<?php endif; ?>

<!-- Borang Tambah -->
<div class="borang-kad">
  <h5 style="color:var(--biru-utama);font-weight:600;" class="mb-3">
    <i class="bi bi-plus-circle me-2"></i>Tambah Bilik Baru
  </h5>
  <form method="POST" action="" enctype="multipart/form-data">
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Nama Bilik <span class="text-danger">*</span></label>
        <input type="text" name="nama_bilik" class="form-control" placeholder="Contoh: Bilik Mesyuarat Eksekutif" required>
      </div>
      <div class="col-md-2">
        <label class="form-label">Kapasiti <span class="text-danger">*</span></label>
        <input type="number" name="kapasiti" class="form-control" min="1" value="10" required>
      </div>
      <div class="col-md-2">
        <label class="form-label">Gambar (Upload)</label>
        <input type="file" name="gambar" class="form-control form-control-sm" accept="image/*">
      </div>
      <div class="col-md-2">
        <label class="form-label">Gambar (URL)</label>
        <input type="url" name="gambar_url" class="form-control form-control-sm" placeholder="https://...">
      </div>
      <div class="col-md-2">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
          <option value="aktif">Aktif</option>
          <option value="tidak aktif">Tidak Aktif</option>
        </select>
      </div>
      <div class="col-md-1 d-flex align-items-end">
        <button type="submit" name="tambah" class="btn btn-atx-utama w-100">
          <i class="bi bi-plus-lg"></i>
        </button>
      </div>
    </div>
  </form>
</div>

<!-- Senarai Bilik -->
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="tajuk-seksyen mb-0"><i class="bi bi-list-ul me-2"></i>Senarai Bilik</h2>
</div>

<div class="jadual-bekas">
  <table class="table table-hover align-middle">
    <thead>
      <tr>
        <th>#</th>
        <th>Gambar</th>
        <th>Nama Bilik</th>
        <th class="text-center">Kapasiti</th>
        <th class="text-center">Status</th>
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
        <td>
            <?php 
              $img_src = $b['gambar'];
              if (!filter_var($img_src, FILTER_VALIDATE_URL)) {
                  $img_src = "assets/img/rooms/" . htmlspecialchars($img_src);
              } else {
                  $img_src = htmlspecialchars($img_src);
              }
            ?>
            <img src="<?= $img_src ?>" 
                 alt="Room" class="rounded shadow-sm" 
                 style="width: 60px; height: 40px; object-fit: cover; background: #eee;">
        </td>
        <td class="fw-bold"><?= htmlspecialchars($b['nama_bilik']) ?></td>
        <td class="text-center"><?= (int)$b['kapasiti'] ?> Orang</td>
        <td class="text-center">
          <?php if($b['status'] === 'aktif'): ?>
            <span class="badge bg-success">Aktif</span>
          <?php else: ?>
            <span class="badge bg-secondary">Tidak Aktif</span>
          <?php endif; ?>
        </td>
        <td class="text-center">
          <a href="room_edit.php?id=<?= $b['id_bilik'] ?>" class="btn btn-sm btn-warning me-1">
            <i class="bi bi-pencil-fill"></i> Edit
          </a>
          <button type="button" class="btn btn-sm btn-danger"
                  data-bs-toggle="modal" data-bs-target="#modalPadam"
                  data-id="<?= $b['id_bilik'] ?>"
                  data-nama="<?= htmlspecialchars($b['nama_bilik']) ?>">
            <i class="bi bi-trash-fill"></i> Padam
          </button>
        </td>
      </tr>
      <?php endwhile;
      else: ?>
      <tr>
        <td colspan="5" class="text-center py-4 text-muted">
          <i class="bi bi-inbox fs-4 d-block mb-1"></i>Tiada bilik berdaftar lagi.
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
        <p class="mb-1">Adakah anda pasti ingin memadam bilik:</p>
        <p class="fw-bold fs-6 mb-0" id="namaPadamTeks"></p>
        <p class="text-muted small mt-2">
          <i class="bi bi-info-circle me-1"></i>
          Ini mungkin mempengaruhi rekod tempahan yang menggunakan bilik ini (bergantung pada struktur DB).
        </p>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <form method="POST" action="actions/room_delete.php">
          <input type="hidden" name="id_bilik" id="inputIdPadam">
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
  document.getElementById('namaPadamTeks').textContent = btn.getAttribute('data-nama');
  document.getElementById('inputIdPadam').value = btn.getAttribute('data-id');
});
</script>

<?php require_once 'includes/footer.php'; ?>
