<?php
session_start();
require_once 'config/db_connect.php';

// Mesti log masuk
if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit;
}

$email = $_SESSION['email'];
$mesej       = '';
$jenis_mesej = '';

// Ambil data pengguna
$hasil = pg_query($sambungan, "SELECT * FROM pengguna WHERE email='$email'");
$pengguna = pg_fetch_assoc($hasil);

// --- PROSES TUKAR KATA LALUAN ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tukar_kata_laluan'])) {
    $kl_lama   = trim($_POST['kata_laluan_lama']);
    $kl_baru   = trim($_POST['kata_laluan_baru']);
    $kl_sahkan = trim($_POST['sahkan_kata_laluan']);

    if (empty($kl_lama) || empty($kl_baru) || empty($kl_sahkan)) {
        $mesej = 'Sila lengkapkan semua ruangan kata laluan.';
        $jenis_mesej = 'ralat';
    } elseif ($kl_lama !== $pengguna['kata_laluan']) {
        $mesej = 'Kata laluan semasa tidak betul. Sila cuba lagi.';
        $jenis_mesej = 'ralat';
    } elseif (strlen($kl_baru) < 6) {
        $mesej = 'Kata laluan baru mestilah sekurang-kurangnya 6 aksara.';
        $jenis_mesej = 'ralat';
    } elseif ($kl_baru !== $kl_sahkan) {
        $mesej = 'Pengesahan kata laluan baru tidak sepadan.';
        $jenis_mesej = 'ralat';
    } else {
        $sql = "UPDATE pengguna SET kata_laluan='$kl_baru' WHERE email='$email'";
        if (pg_query($sambungan, $sql)) {
            $mesej = 'Kata laluan berjaya dikemaskini!';
            $jenis_mesej = 'berjaya';
        } else {
            $mesej = 'Ralat sistem: ' . htmlspecialchars(pg_last_error($sambungan));
            $jenis_mesej = 'ralat';
        }
    }
}

// Statistik pengguna
$r_tempahan = pg_query($sambungan, "SELECT COUNT(*) AS jum FROM tempahan WHERE email='$email'");
$jum_tempahan = pg_fetch_assoc($r_tempahan)['jum'];



// Aktiviti terkini — timeline penuh (20 rekod)
$r_aktiviti = pg_query($sambungan,
  "SELECT 'tempahan' AS jenis, t.tarikh_tempahan AS tarikh, t.nama_bilik AS butiran,
          t.status AS status_item, CONCAT(t.masa_mula, ' - ', t.masa_tamat) AS maklumat_tambahan
   FROM tempahan t WHERE t.email='$email'
   ORDER BY tarikh DESC LIMIT 20");

// Inisial untuk avatar
$inisial = '';
$parts = explode(' ', $pengguna['nama_pemohon']);
if (count($parts) >= 2) {
    $inisial = mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[count($parts)-1], 0, 1));
} else {
    $inisial = mb_strtoupper(mb_substr($pengguna['nama_pemohon'], 0, 2));
}

// Fungsi tarikh relatif
function tarikhRelatif($tarikh) {
    $now = new DateTime();
    $then = new DateTime($tarikh);
    $diff = $now->diff($then);
    if ($diff->days === 0) return 'Hari ini';
    if ($diff->days === 1) return 'Semalam';
    if ($diff->days < 7) return $diff->days . ' hari lepas';
    if ($diff->days < 30) return floor($diff->days / 7) . ' minggu lepas';
    if ($diff->days < 365) return floor($diff->days / 30) . ' bulan lepas';
    return floor($diff->days / 365) . ' tahun lepas';
}

$tajuk_halaman = 'Profil Saya';
require_once 'includes/header.php';
?>

<!-- Banner Profil -->
<div class="profil-banner">
  <div class="d-flex align-items-center gap-4 flex-wrap">
    <div class="profil-avatar"><?= $inisial ?></div>
    <div>
      <div class="profil-nama"><?= htmlspecialchars($pengguna['nama_pemohon']) ?></div>
      <div class="mt-1">
        <span class="profil-peranan">
          <i class="bi bi-<?= $pengguna['peranan'] === 'admin' ? 'shield-check' : 'mortarboard' ?> me-1"></i>
          <?= $pengguna['peranan'] === 'admin' ? 'Pentadbir Sistem' : 'Pelajar' ?>
        </span>
      </div>
    </div>
  </div>
</div>

<?php if ($mesej): ?>
<div class="makluman makluman-<?= $jenis_mesej ?>">
  <i class="bi bi-<?= $jenis_mesej==='berjaya' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?>"></i>
  <?= $mesej ?>
</div>
<?php endif; ?>

<div class="row g-4">
  <!-- Kolum Kiri: Maklumat & Statistik -->
  <div class="col-lg-5">
    <!-- Maklumat Peribadi -->
    <div class="profil-info-kad">
      <h5 style="color:var(--biru-utama);font-weight:600;" class="mb-3">
        <i class="bi bi-person-lines-fill me-2"></i>Maklumat Peribadi
      </h5>



      <div class="profil-info-item">
        <div class="profil-info-ikon"><i class="bi bi-envelope"></i></div>
        <div>
          <div class="profil-info-label">Emel</div>
          <div class="profil-info-nilai"><?= htmlspecialchars($pengguna['email']) ?></div>
        </div>
      </div>

      <div class="profil-info-item">
        <div class="profil-info-ikon"><i class="bi bi-telephone"></i></div>
        <div>
          <div class="profil-info-label">No. Telefon</div>
          <div class="profil-info-nilai"><?= htmlspecialchars($pengguna['no_telefon']) ?></div>
        </div>
      </div>

      <div class="profil-info-item">
        <div class="profil-info-ikon" style="background:linear-gradient(135deg,rgba(245,166,35,.15),rgba(247,201,72,.1));">
          <i class="bi bi-shield-check" style="color:var(--emas);"></i>
        </div>
        <div>
          <div class="profil-info-label">Peranan</div>
          <div class="profil-info-nilai">
            <span class="baj-peranan baj-peranan-<?= $pengguna['peranan'] ?>">
              <?= $pengguna['peranan'] === 'admin' ? 'Pentadbir' : 'Pelajar' ?>
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Statistik -->
    <div class="row g-3">
      <div class="col-4">
        <div class="profil-stat-kad">
          <div class="profil-stat-angka"><?= $jum_tempahan ?></div>
          <div class="profil-stat-label">Tempahan</div>
        </div>
      </div>

    </div>
  </div>

  <!-- Kolum Kanan: Tukar Kata Laluan & Aktiviti -->
  <div class="col-lg-7">
    <!-- Tukar Kata Laluan -->
    <div class="borang-kad">
      <h5 style="color:var(--biru-utama);font-weight:600;" class="mb-3">
        <i class="bi bi-key me-2"></i>Tukar Kata Laluan
      </h5>
      <form method="POST" action="">
        <div class="mb-3">
          <label class="form-label">
            <i class="bi bi-lock me-1"></i>Kata Laluan Semasa <span class="text-danger">*</span>
          </label>
          <input type="password" name="kata_laluan_lama" class="form-control" placeholder="Masukkan kata laluan semasa" required>
        </div>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">
              <i class="bi bi-lock-fill me-1"></i>Kata Laluan Baru <span class="text-danger">*</span>
            </label>
            <input type="password" name="kata_laluan_baru" class="form-control" placeholder="Min. 6 aksara" required minlength="6">
          </div>
          <div class="col-md-6">
            <label class="form-label">
              <i class="bi bi-check-circle me-1"></i>Sahkan Kata Laluan <span class="text-danger">*</span>
            </label>
            <input type="password" name="sahkan_kata_laluan" class="form-control" placeholder="Ulang kata laluan baru" required minlength="6">
          </div>
        </div>
        <button type="submit" name="tukar_kata_laluan" class="btn btn-atx-utama mt-3">
          <i class="bi bi-check-lg me-1"></i>Kemaskini Kata Laluan
        </button>
      </form>
    </div>

    <!-- Timeline Aktiviti -->
    <div class="profil-info-kad">
      <h5 style="color:var(--biru-utama);font-weight:600;" class="mb-3">
        <i class="bi bi-clock-history me-2"></i>Sejarah Aktiviti
      </h5>
      <?php if (pg_num_rows($r_aktiviti) > 0): ?>
      <div class="timeline-aktiviti">
        <?php $idx = 0; while ($a = pg_fetch_assoc($r_aktiviti)): ?>
        <div class="timeline-item" style="animation-delay: <?= $idx * 0.08 ?>s;">
          <div class="timeline-ikon timeline-ikon-tempahan">
            <i class="bi bi-calendar2-check"></i>
          </div>
          <div class="timeline-content">
            <div class="timeline-header">
              <span class="timeline-jenis">
                Tempahan Bilik
              </span>
              <span class="baj-status baj-status-<?= $a['status_item'] ?>" style="font-size:.65rem;padding:.15rem .5rem;">
                <?= ucfirst($a['status_item']) ?>
              </span>
            </div>
            <div class="timeline-butiran"><?= htmlspecialchars($a['butiran']) ?></div>
            <?php if (!empty($a['maklumat_tambahan'])): ?>
            <div class="timeline-tambahan">
              <i class="bi bi-clock me-1"></i>
              <?= htmlspecialchars($a['maklumat_tambahan']) ?>
            </div>
            <?php endif; ?>
            <div class="timeline-tarikh">
              <span class="timeline-relatif"><?= tarikhRelatif($a['tarikh']) ?></span>
              <span class="timeline-penuh"><?= date('d M Y', strtotime($a['tarikh'])) ?></span>
            </div>
          </div>
        </div>
        <?php $idx++; endwhile; ?>
      </div>
      <?php else: ?>
        <div class="text-center py-3 text-muted">
          <i class="bi bi-inbox fs-4 d-block mb-1"></i>
          Tiada aktiviti lagi.
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
