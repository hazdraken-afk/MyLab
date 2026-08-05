<?php
session_start();
require_once 'config/db_connect.php';

// Hanya admin boleh akses
if (!isset($_SESSION['email']) || $_SESSION['peranan'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$mesej       = '';
$jenis_mesej = '';

if (!isset($_GET['id'])) {
    header('Location: rooms.php');
    exit;
}

$id = (int)$_GET['id'];

// --- PROSES KEMASKINI ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kemaskini'])) {
  $nama_bilik = pg_escape_string($sambungan, trim($_POST['nama_bilik']));
  $kapasiti   = (int)$_POST['kapasiti'];
  $status     = pg_escape_string($sambungan, $_POST['status']);
  $nama_gambar = $_POST['gambar_lama'];

  // Proses URL Gambar Baharu (Prioriti kepada URL)
  if (!empty($_POST['gambar_url'])) {
    $nama_gambar_baru = pg_escape_string($sambungan, trim($_POST['gambar_url']));
    // Padam gambar lama jika bukan default dan bukan URL
    if ($nama_gambar !== 'default_room.png' && !filter_var($nama_gambar, FILTER_VALIDATE_URL) && file_exists('assets/img/rooms/' . $nama_gambar)) {
      unlink('assets/img/rooms/' . $nama_gambar);
    }
    $nama_gambar = $nama_gambar_baru;
  }
  // Proses Muat Naik Gambar Baharu
  elseif (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
    $ekstensi_dibenarkan = ['jpg', 'jpeg', 'png', 'webp'];
    $nama_fail = $_FILES['gambar']['name'];
    $tmp_fail  = $_FILES['gambar']['tmp_name'];
    $ext       = strtolower(pathinfo($nama_fail, PATHINFO_EXTENSION));

    if (in_array($ext, $ekstensi_dibenarkan)) {
      $nama_gambar_baru = time() . '_' . uniqid() . '.' . $ext;
      if (move_uploaded_file($tmp_fail, 'assets/img/rooms/' . $nama_gambar_baru)) {
        // Padam gambar lama jika bukan default dan bukan URL
        if ($nama_gambar !== 'default_room.png' && !filter_var($nama_gambar, FILTER_VALIDATE_URL) && file_exists('assets/img/rooms/' . $nama_gambar)) {
          unlink('assets/img/rooms/' . $nama_gambar);
        }
        $nama_gambar = $nama_gambar_baru;
      }
    }
  }

  if (empty($nama_bilik) || empty($kapasiti)) {
    $mesej = 'Sila lengkapkan maklumat bilik.';
    $jenis_mesej = 'ralat';
  } else {
    // Check if name exists but belongs to another id
    $semak = pg_query($sambungan, "SELECT id_bilik FROM bilik WHERE nama_bilik='$nama_bilik' AND id_bilik != $id");
    if (pg_num_rows($semak) > 0) {
      $mesej = "Bilik <strong>$nama_bilik</strong> sudah wujud dalam sistem.";
      $jenis_mesej = 'ralat';
    } else {
      $sql = "UPDATE bilik SET nama_bilik='$nama_bilik', kapasiti=$kapasiti, gambar='$nama_gambar', status='$status' WHERE id_bilik=$id";
      if (pg_query($sambungan, $sql)) {
        header('Location: rooms.php?status=terkemaskini');
        exit;
      } else {
        $mesej = 'Ralat sistem: ' . htmlspecialchars(pg_last_error($sambungan));
        $jenis_mesej = 'ralat';
      }
    }
  }
}

// Ambil data bilik semasa
$query = pg_query($sambungan, "SELECT * FROM bilik WHERE id_bilik=$id");
if (pg_num_rows($query) === 0) {
    header('Location: rooms.php');
    exit;
}
$bilik = pg_fetch_assoc($query);

$tajuk_halaman = 'Kemaskini Bilik';
require_once 'includes/header.php';
?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="borang-kad mt-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 style="color:var(--biru-utama);font-weight:600;" class="mb-0">
          <i class="bi bi-pencil-square me-2"></i>Kemaskini Maklumat Bilik
        </h5>
        <a href="rooms.php" class="btn btn-outline-secondary btn-sm">
          <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
      </div>

      <?php if ($mesej): ?>
      <div class="makluman makluman-<?= $jenis_mesej ?>">
        <i class="bi bi-<?= $jenis_mesej==='berjaya' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?>"></i>
        <?= $mesej ?>
      </div>
      <?php endif; ?>

      <form method="POST" action="" enctype="multipart/form-data">
        <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($bilik['gambar']) ?>">
        
        <div class="mb-3">
          <label class="form-label">Nama Bilik <span class="text-danger">*</span></label>
          <input type="text" name="nama_bilik" class="form-control"
                 value="<?= htmlspecialchars($bilik['nama_bilik']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Kapasiti <span class="text-danger">*</span></label>
          <input type="number" name="kapasiti" class="form-control"
                 value="<?= (int)$bilik['kapasiti'] ?>" min="1" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Gambar Bilik (Upload / URL)</label>
          <div class="d-flex align-items-start gap-3 mb-2">
            <?php 
              $img_src = $bilik['gambar'];
              if (!filter_var($img_src, FILTER_VALIDATE_URL)) {
                  $img_src = "assets/img/rooms/" . htmlspecialchars($img_src);
              } else {
                  $img_src = htmlspecialchars($img_src);
              }
            ?>
            <img src="<?= $img_src ?>" 
                 alt="Current Room" class="rounded border" 
                 style="width: 120px; height: 80px; object-fit: cover; background: #eee;">
            <div class="flex-grow-1">
              <input type="file" name="gambar" class="form-control mb-2" accept="image/*">
              <input type="url" name="gambar_url" class="form-control" placeholder="Atau masukkan URL gambar (https://...)">
              <small class="text-muted d-block mt-1">Biarkan kosong jika tidak mahu menukar gambar.</small>
            </div>
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <option value="aktif" <?= $bilik['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
            <option value="tidak aktif" <?= $bilik['status'] === 'tidak aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
          </select>
        </div>
        
        <button type="submit" name="kemaskini" class="btn btn-atx-utama w-100 py-2">
          <i class="bi bi-save me-1"></i> Simpan Perubahan
        </button>
      </form>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
