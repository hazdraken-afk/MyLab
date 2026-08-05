<?php
session_start();
require_once 'config/db_connect.php';
require_once 'telegram.php';

if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit;
}

$sudah_log_masuk = true;
$adalah_admin    = ($_SESSION['peranan'] === 'admin');
$email_saya  = $_SESSION['email'];

$senarai_bilik_query = pg_query($sambungan, "SELECT nama_bilik FROM bilik WHERE status='aktif' ORDER BY nama_bilik ASC");
$SENARAI_BILIK = [];
if ($senarai_bilik_query) {
    while ($row = pg_fetch_assoc($senarai_bilik_query)) {
        $SENARAI_BILIK[] = $row['nama_bilik'];
    }
}

$mesej       = '';
$jenis_mesej = '';

if (isset($_GET['status'])) {
  switch ($_GET['status']) {
    case 'tambah':       $mesej = 'Permohonan tempahan berjaya dihantar! Menunggu kelulusan admin.'; $jenis_mesej = 'berjaya'; break;
    case 'terkemaskini': $mesej = 'Maklumat tempahan berjaya dikemaskini!';    $jenis_mesej = 'berjaya'; break;
    case 'terpadam':     $mesej = 'Tempahan berjaya dipadam daripada sistem.'; $jenis_mesej = 'berjaya'; break;
    case 'diluluskan':   $mesej = 'Tempahan telah diluluskan!';                $jenis_mesej = 'berjaya'; break;
    case 'ditolak':      $mesej = 'Tempahan telah ditolak.';                   $jenis_mesej = 'berjaya'; break;
  }
}

// --- PROSES TAMBAH ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
  if ($adalah_admin) {
    $email = pg_escape_string($sambungan, trim($_POST['email']));
  } else {
    $email = $email_saya;
  }

  $nama_bilik = pg_escape_string($sambungan, trim($_POST['nama_bilik']));
  $tarikh     = pg_escape_string($sambungan, trim($_POST['tarikh_tempahan']));
  $masa_mula  = pg_escape_string($sambungan, trim($_POST['masa_mula']));
  $masa_tamat = pg_escape_string($sambungan, trim($_POST['masa_tamat']));

  // Admin auto-approve, pensyarah menunggu
  $status_baru = $adalah_admin ? 'diluluskan' : 'menunggu';

  if (empty($email)||empty($nama_bilik)||empty($tarikh)||empty($masa_mula)||empty($masa_tamat)) {
    $mesej = 'Sila lengkapkan semua maklumat yang diperlukan.';
    $jenis_mesej = 'ralat';
  } elseif ($masa_tamat <= $masa_mula) {
    $mesej = 'Masa tamat mesti lebih lewat daripada masa mula.';
    $jenis_mesej = 'ralat';
  } else {
    // Semak konflik hanya dengan tempahan yang diluluskan/menunggu
    $semak_konflik = pg_query($sambungan,
      "SELECT id_tempahan FROM tempahan
       WHERE nama_bilik='$nama_bilik'
         AND tarikh_tempahan='$tarikh'
         AND masa_mula < '$masa_tamat'
         AND masa_tamat > '$masa_mula'
         AND status IN ('menunggu','diluluskan')");

    if (pg_num_rows($semak_konflik) > 0) {
      $mesej = "⚠ Bilik <strong>$nama_bilik</strong> telah ditempah pada masa tersebut. Sila pilih masa atau bilik yang lain.";
      $jenis_mesej = 'amaran';
    } else {
      $sql = "INSERT INTO tempahan (email, nama_bilik, tarikh_tempahan, masa_mula, masa_tamat, status)
              VALUES ('$email','$nama_bilik','$tarikh','$masa_mula','$masa_tamat','$status_baru')";
      if (pg_query($sambungan, $sql)) {
        // --- HANTAR NOTIFIKASI TELEGRAM ---
        $nama_pemohon_t = "";
        $no_telefon_t = "";
        $semak_pengguna = pg_query($sambungan, "SELECT nama_pemohon, no_telefon FROM pengguna WHERE email='$email'");
        if ($semak_pengguna && pg_num_rows($semak_pengguna) > 0) {
            $data_p = pg_fetch_assoc($semak_pengguna);
            $nama_pemohon_t = $data_p['nama_pemohon'];
            $no_telefon_t = $data_p['no_telefon'];
        }

        $mesejTelegram = "🚨 *Tempahan Baru!*\n";
        $mesejTelegram .= "🧑‍🏫 *Nama Pemohon:* " . $nama_pemohon_t . "\n";
        $mesejTelegram .= "email: " . $email . "\n";
        $mesejTelegram .= "No. Telefon: " . $no_telefon_t . "\n";
        $mesejTelegram .= "🏫 *Bilik:* " . $nama_bilik . "\n";
        $mesejTelegram .= "📅 *Tarikh:* " . $tarikh . "\n";
        $mesejTelegram .= "🕒 *Masa:* " . $masa_mula . " - " . $masa_tamat . "\n";
        $mesejTelegram .= "Sila log masuk ke sistem untuk menyemak tempahan ini.";
        hantarNotifikasiTelegram($mesejTelegram);
        // ----------------------------------

        header('Location: bookings.php?status=tambah');
        exit;
      } else {
        $mesej = 'Ralat sistem: ' . htmlspecialchars(pg_last_error($sambungan));
        $jenis_mesej = 'ralat';
      }
    }
  }
}

// --- PROSES KELULUSAN/TOLAK (Admin) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['keputusan']) && $adalah_admin) {
  $id = (int)$_POST['id_tempahan'];
  $keputusan = $_POST['keputusan']; // 'diluluskan' atau 'ditolak'

  if (in_array($keputusan, ['diluluskan','ditolak'])) {
    pg_query($sambungan, "UPDATE tempahan SET status='$keputusan' WHERE id_tempahan=$id");

    // --- HANTAR NOTIFIKASI TELEGRAM KEPUTUSAN ---
    $semak_tempahan = pg_query($sambungan, "SELECT email, nama_bilik, tarikh_tempahan FROM tempahan WHERE id_tempahan=$id");
    if($semak_tempahan && pg_num_rows($semak_tempahan) > 0) {
        $data_t = pg_fetch_assoc($semak_tempahan);
        $statusStr = strtoupper($keputusan);
        $ikon = ($keputusan == 'diluluskan') ? "✅" : "❌";
        $mesejTelegram = "$ikon *Keputusan Tempahan: $statusStr*\n";
        $mesejTelegram .= "Bilik *".$data_t['nama_bilik']."* pada *".$data_t['tarikh_tempahan']."* telah *$statusStr*.\n";
        $mesejTelegram .= "Pemohon: " . $data_t['email'];
        hantarNotifikasiTelegram($mesejTelegram);
    }
    // --------------------------------------------

    header("Location: bookings.php?status=$keputusan");
    exit;
  }
}

// --- PROSES MAKLUM BALAS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hantar_maklum_balas']) && !$adalah_admin) {
  $id_tempahan = (int)$_POST['id_tempahan'];
  $rating = (int)$_POST['rating'];
  $komen = pg_escape_string($sambungan, trim($_POST['komen']));
  
  if ($rating >= 1 && $rating <= 5) {
    pg_query($sambungan, "INSERT INTO penilaian (id_tempahan, rating, komen) VALUES ($id_tempahan, $rating, '$komen')");
    $mesej = 'Terima kasih atas maklum balas anda!';
    $jenis_mesej = 'berjaya';
  }
}

// Admin: lihat semua pengguna untuk dropdown
if ($adalah_admin) {
  $senarai_pengguna = pg_query($sambungan, "SELECT email, nama_pemohon FROM pengguna ORDER BY nama_pemohon ASC");
}

// Admin: semua tempahan | Pensyarah: tempahan sendiri sahaja
if ($adalah_admin) {
  $senarai_tempahan = pg_query($sambungan,
    "SELECT t.*, p.nama_pemohon,
     (SELECT id_penilaian FROM penilaian WHERE id_tempahan = t.id_tempahan LIMIT 1) AS id_penilaian
     FROM tempahan t
     JOIN pengguna p ON t.email = p.email
     ORDER BY CASE t.status WHEN 'menunggu' THEN 1 WHEN 'diluluskan' THEN 2 WHEN 'ditolak' THEN 3 ELSE 4 END, t.tarikh_tempahan DESC, t.masa_mula DESC");
} else {
  $senarai_tempahan = pg_query($sambungan,
    "SELECT t.*, p.nama_pemohon,
     (SELECT id_penilaian FROM penilaian WHERE id_tempahan = t.id_tempahan LIMIT 1) AS id_penilaian
     FROM tempahan t
     JOIN pengguna p ON t.email = p.email
     WHERE t.email = '$email_saya'
     ORDER BY t.tarikh_tempahan DESC, t.masa_mula DESC");
}

$tajuk_halaman = 'Tempahan Bilik';
require_once 'includes/header.php';
?>

<h1 class="tajuk-seksyen"><i class="bi bi-calendar2-check me-2"></i>Tempahan Bilik</h1>

<?php if ($mesej): ?>
<div class="makluman makluman-<?= $jenis_mesej ?>">
  <i class="bi bi-<?= $jenis_mesej==='berjaya' ? 'check-circle-fill' : ($jenis_mesej==='amaran' ? 'exclamation-triangle-fill' : 'x-circle-fill') ?>"></i>
  <?= $mesej ?>
</div>
<?php endif; ?>

<?php if (!$adalah_admin): ?>
<div class="makluman makluman-amaran">
  <i class="bi bi-info-circle-fill"></i>
  Semua tempahan perlu diluluskan oleh pentadbir sebelum menjadi aktif.
</div>
<?php endif; ?>

<!-- Borang Tambah Tempahan -->
<div class="borang-kad">
  <h5 style="color:var(--biru-utama);font-weight:600;" class="mb-3">
    <i class="bi bi-calendar2-plus me-2"></i>Borang Tempahan Bilik Baru
  </h5>
  <form method="POST" action="">
    <div class="row g-3">
      <?php if ($adalah_admin): ?>
      <div class="col-md-4">
        <label class="form-label">Nama Pemohon <span class="text-danger">*</span></label>
        <select name="email" class="form-select" required>
          <option value="">— Pilih Pemohon —</option>
          <?php
          pg_result_seek($senarai_pengguna, 0);
          while ($p = pg_fetch_assoc($senarai_pengguna)):
          ?>
          <option value="<?= htmlspecialchars($p['email']) ?>">
            <?= htmlspecialchars($p['nama_pemohon']) ?> (<?= htmlspecialchars($p['email']) ?>)
          </option>
          <?php endwhile; ?>
        </select>
      </div>
      <?php else: ?>
      <div class="col-md-4">
        <label class="form-label">Nama Pemohon</label>
        <input type="text" class="form-control" disabled
               value="<?= htmlspecialchars($_SESSION['nama_pemohon']) ?> (<?= htmlspecialchars($email_saya) ?>)">
      </div>
      <?php endif; ?>
      <div class="col-md-4">
        <label class="form-label">Nama Bilik <span class="text-danger">*</span></label>
        <select name="nama_bilik" class="form-select" required>
          <option value="">— Pilih Bilik —</option>
          <?php foreach ($SENARAI_BILIK as $bilik): ?>
          <option value="<?= $bilik ?>"><?= $bilik ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Tarikh Tempahan <span class="text-danger">*</span></label>
        <input type="date" name="tarikh_tempahan" class="form-control"
               min="<?= date('Y-m-d') ?>" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Masa Mula <span class="text-danger">*</span></label>
        <input type="time" name="masa_mula" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Masa Tamat <span class="text-danger">*</span></label>
        <input type="time" name="masa_tamat" class="form-control" required>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button type="submit" name="tambah" class="btn btn-atx-utama w-100">
          <i class="bi bi-calendar-plus me-1"></i>Tempah
        </button>
      </div>
    </div>
  </form>
</div>

<!-- ============================================================
     PAPARAN KALENDAR INTERAKTIF
     ============================================================ -->
<div class="kalendar-seksyen" id="seksyenKalendar">
  <h2 class="tajuk-seksyen">
    <i class="bi bi-calendar3 me-2"></i>Paparan Kalendar Interaktif
  </h2>

  <!-- Kawalan Kalendar -->
  <div class="kalendar-kawalan">
    <div class="kalendar-kawalan-kiri">
      <button class="kalendar-btn-nav" id="btnBulanLepas" title="Bulan Lepas">
        <i class="bi bi-chevron-left"></i>
      </button>
      <h3 class="kalendar-tajuk-bulan" id="tajukBulan"></h3>
      <button class="kalendar-btn-nav" id="btnBulanDepan" title="Bulan Depan">
        <i class="bi bi-chevron-right"></i>
      </button>
      <button class="kalendar-btn-hari-ini" id="btnHariIni">
        <i class="bi bi-calendar-event me-1"></i>Hari Ini
      </button>
    </div>
    <div class="kalendar-kawalan-kanan">
      <!-- Penapis Bilik -->
      <div class="kalendar-penapis">
        <select class="form-select kalendar-select-bilik" id="penapisBilik">
          <option value="">Semua Bilik</option>
          <?php foreach ($SENARAI_BILIK as $bilik): ?>
          <option value="<?= $bilik ?>"><?= $bilik ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <!-- Petunjuk Status -->
      <div class="kalendar-petunjuk">
        <span class="petunjuk-item">
          <span class="petunjuk-titik petunjuk-menunggu"></span>Menunggu
        </span>
        <span class="petunjuk-item">
          <span class="petunjuk-titik petunjuk-diluluskan"></span>Diluluskan
        </span>
        <span class="petunjuk-item">
          <span class="petunjuk-titik petunjuk-ditolak"></span>Ditolak
        </span>
      </div>
    </div>
  </div>

  <!-- Grid Kalendar -->
  <div class="kalendar-grid-wrap" id="kalendarGridWrap">
    <div class="kalendar-hari-header">
      <div class="kalendar-hari-nama">Ahd</div>
      <div class="kalendar-hari-nama">Isn</div>
      <div class="kalendar-hari-nama">Sel</div>
      <div class="kalendar-hari-nama">Rab</div>
      <div class="kalendar-hari-nama">Kha</div>
      <div class="kalendar-hari-nama">Jum</div>
      <div class="kalendar-hari-nama">Sab</div>
    </div>
    <div class="kalendar-grid" id="gridKalendar">
      <!-- JS akan isi grid -->
    </div>
    <!-- Pemuatan -->
    <div class="kalendar-loading" id="kalendarLoading">
      <div class="kalendar-spinner"></div>
      <span>Memuatkan kalendar...</span>
    </div>
  </div>

  <!-- Panel Butiran Hari (sidebar slide-in) -->
  <div class="kalendar-butiran-panel" id="panelButiran">
    <div class="butiran-header">
      <h4 class="butiran-tarikh" id="butiranTarikh"></h4>
      <button class="butiran-tutup" id="btnTutupButiran">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>
    <div class="butiran-senarai" id="butiranSenarai">
      <!-- JS akan isi senarai -->
    </div>
  </div>
</div>

<!-- ============================================================
     SKRIP KALENDAR INTERAKTIF
     ============================================================ -->
<script>
(function() {
  'use strict';

  // === STATE ===
  const state = {
    bulan: new Date().getMonth() + 1,
    tahun: new Date().getFullYear(),
    tempahan: [],
    penapisBilik: '',
    tarikhDipilih: null,
    sedangMuat: false,
    admin: <?= $adalah_admin ? 'true' : 'false' ?>
  };

  // === NAMA BULAN ===
  const NAMA_BULAN = [
    '', 'Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun',
    'Julai', 'Ogos', 'September', 'Oktober', 'November', 'Disember'
  ];
  const NAMA_HARI = ['Ahad', 'Isnin', 'Selasa', 'Rabu', 'Khamis', 'Jumaat', 'Sabtu'];

  // === ELEMEN DOM ===
  const el = {
    tajukBulan:     document.getElementById('tajukBulan'),
    gridKalendar:   document.getElementById('gridKalendar'),
    btnBulanLepas:  document.getElementById('btnBulanLepas'),
    btnBulanDepan:  document.getElementById('btnBulanDepan'),
    btnHariIni:     document.getElementById('btnHariIni'),
    penapisBilik:   document.getElementById('penapisBilik'),
    panelButiran:   document.getElementById('panelButiran'),
    butiranTarikh:  document.getElementById('butiranTarikh'),
    butiranSenarai: document.getElementById('butiranSenarai'),
    btnTutupButiran:document.getElementById('btnTutupButiran'),
    loading:        document.getElementById('kalendarLoading'),
  };

  // === WARNA STATUS ===
  const WARNA_STATUS = {
    menunggu:   { bg: 'rgba(96,165,250,.18)',  border: 'rgba(96,165,250,.4)',  text: '#60a5fa', label: 'Menunggu',   icon: 'bi-hourglass-split' },
    diluluskan: { bg: 'rgba(74,222,128,.15)',   border: 'rgba(74,222,128,.4)',  text: '#4ade80', label: 'Diluluskan', icon: 'bi-check-circle-fill' },
    ditolak:    { bg: 'rgba(248,113,113,.15)',  border: 'rgba(248,113,113,.4)', text: '#f87171', label: 'Ditolak',    icon: 'bi-x-circle-fill' },
  };

  // === WARNA BILIK (berputar) ===
  const WARNA_BILIK = [
    '#818cf8', '#f472b6', '#34d399', '#fbbf24', '#60a5fa', '#a78bfa', '#fb923c'
  ];
  function warnaUntukBilik(namaBilik) {
    let hash = 0;
    for (let i = 0; i < namaBilik.length; i++) hash = namaBilik.charCodeAt(i) + ((hash << 5) - hash);
    return WARNA_BILIK[Math.abs(hash) % WARNA_BILIK.length];
  }

  // === AMBIL DATA ===
  async function muatTempahan() {
    state.sedangMuat = true;
    el.loading.classList.add('aktif');
    el.gridKalendar.classList.add('kabur');

    try {
      const resp = await fetch(`api/api_tempahan.php?bulan=${state.bulan}&tahun=${state.tahun}`);
      const data = await resp.json();
      state.tempahan = data.tempahan || [];
    } catch (e) {
      console.error('Ralat memuatkan tempahan:', e);
      state.tempahan = [];
    }

    state.sedangMuat = false;
    el.loading.classList.remove('aktif');
    el.gridKalendar.classList.remove('kabur');
    renderKalendar();
  }

  // === RENDER KALENDAR ===
  function renderKalendar() {
    // Kemaskini tajuk
    el.tajukBulan.textContent = NAMA_BULAN[state.bulan] + ' ' + state.tahun;

    // Kira hari-hari
    const hariPertama = new Date(state.tahun, state.bulan - 1, 1).getDay();
    const jumlahHari  = new Date(state.tahun, state.bulan, 0).getDate();
    const hariIni     = new Date();
    const hariIniStr  = hariIni.getFullYear() + '-' +
                        String(hariIni.getMonth()+1).padStart(2,'0') + '-' +
                        String(hariIni.getDate()).padStart(2,'0');

    // Penapis bilik
    const bilikPenapis = state.penapisBilik;
    const tempahanDitapis = bilikPenapis
      ? state.tempahan.filter(t => t.bilik === bilikPenapis)
      : state.tempahan;

    // Kira tempahan mengikut tarikh
    const tempahanMap = {};
    tempahanDitapis.forEach(t => {
      if (!tempahanMap[t.tarikh]) tempahanMap[t.tarikh] = [];
      tempahanMap[t.tarikh].push(t);
    });

    // Bulan sebelumnya
    const hariSebelum = new Date(state.tahun, state.bulan - 1, 0).getDate();

    let html = '';

    // Sel kosong sebelum hari pertama
    for (let i = 0; i < hariPertama; i++) {
      const hari = hariSebelum - hariPertama + 1 + i;
      html += `<div class="kalendar-sel kalendar-sel-luar">
        <span class="kalendar-nombor-hari">${hari}</span>
      </div>`;
    }

    // Hari-hari bulan semasa
    for (let d = 1; d <= jumlahHari; d++) {
      const tarikhStr = state.tahun + '-' +
                        String(state.bulan).padStart(2,'0') + '-' +
                        String(d).padStart(2,'0');
      const adaTempahan = tempahanMap[tarikhStr] || [];
      const isHariIni   = tarikhStr === hariIniStr;
      const isDipilih   = tarikhStr === state.tarikhDipilih;
      const isLepas     = new Date(tarikhStr) < new Date(hariIniStr);

      let klas = 'kalendar-sel';
      if (isHariIni)        klas += ' kalendar-sel-hari-ini';
      if (isDipilih)        klas += ' kalendar-sel-dipilih';
      if (isLepas)          klas += ' kalendar-sel-lepas';
      if (adaTempahan.length > 0) klas += ' kalendar-sel-ada';

      // Kira status
      const statusCount = { menunggu: 0, diluluskan: 0, ditolak: 0 };
      adaTempahan.forEach(t => statusCount[t.status]++);

      // Titik-titik tempahan (max 4 ditunjukkan)
      let titikHTML = '';
      if (adaTempahan.length > 0) {
        const ditunjukkan = adaTempahan.slice(0, 3);
        titikHTML = '<div class="kalendar-titik-wrap">';
        ditunjukkan.forEach(t => {
          const warna = WARNA_STATUS[t.status];
          titikHTML += `<span class="kalendar-titik" style="background:${warna.text}" title="${t.bilik} (${t.masa_mula}–${t.masa_tamat})"></span>`;
        });
        if (adaTempahan.length > 3) {
          titikHTML += `<span class="kalendar-titik-lebih">+${adaTempahan.length - 3}</span>`;
        }
        titikHTML += '</div>';
      }

      // Kad mini tempahan (desktop sahaja)
      let kadMiniHTML = '';
      if (adaTempahan.length > 0) {
        const ditunjukkan = adaTempahan.slice(0, 2);
        kadMiniHTML = '<div class="kalendar-kad-mini-wrap">';
        ditunjukkan.forEach(t => {
          const warnaS = WARNA_STATUS[t.status];
          const warnaB = warnaUntukBilik(t.bilik);
          kadMiniHTML += `<div class="kalendar-kad-mini" style="border-left:3px solid ${warnaB};background:${warnaS.bg}">
            <span class="kad-mini-masa">${t.masa_mula}</span>
            <span class="kad-mini-bilik">${t.bilik.replace('Bilik Perbincangan ','BP ').replace('Ruang Belajar ','RB ').replace('Makmal Komputer','MK').replace('Auditorium Kecil','AK')}</span>
          </div>`;
        });
        if (adaTempahan.length > 2) {
          kadMiniHTML += `<div class="kalendar-kad-mini kalendar-kad-mini-lebih">+${adaTempahan.length - 2} lagi</div>`;
        }
        kadMiniHTML += '</div>';
      }

      // Ringkasan status
      let statusBarHTML = '';
      if (adaTempahan.length > 0) {
        statusBarHTML = '<div class="kalendar-status-bar">';
        const total = adaTempahan.length;
        if (statusCount.diluluskan) statusBarHTML += `<span class="status-bar-seg" style="width:${(statusCount.diluluskan/total*100)}%;background:${WARNA_STATUS.diluluskan.text}"></span>`;
        if (statusCount.menunggu)   statusBarHTML += `<span class="status-bar-seg" style="width:${(statusCount.menunggu/total*100)}%;background:${WARNA_STATUS.menunggu.text}"></span>`;
        if (statusCount.ditolak)    statusBarHTML += `<span class="status-bar-seg" style="width:${(statusCount.ditolak/total*100)}%;background:${WARNA_STATUS.ditolak.text}"></span>`;
        statusBarHTML += '</div>';
      }

      html += `<div class="${klas}" data-tarikh="${tarikhStr}" data-jumlah="${adaTempahan.length}">
        <span class="kalendar-nombor-hari">${d}</span>
        ${adaTempahan.length > 0 ? `<span class="kalendar-bilangan">${adaTempahan.length}</span>` : ''}
        ${kadMiniHTML}
        ${titikHTML}
        ${statusBarHTML}
      </div>`;
    }

    // Sel selepas hari terakhir
    const jumlahSel = hariPertama + jumlahHari;
    const selTambahan = jumlahSel % 7 === 0 ? 0 : 7 - (jumlahSel % 7);
    for (let i = 1; i <= selTambahan; i++) {
      html += `<div class="kalendar-sel kalendar-sel-luar">
        <span class="kalendar-nombor-hari">${i}</span>
      </div>`;
    }

    el.gridKalendar.innerHTML = html;

    // Pasang event listener untuk klik sel
    el.gridKalendar.querySelectorAll('.kalendar-sel:not(.kalendar-sel-luar)').forEach(sel => {
      sel.addEventListener('click', function() {
        const tarikh = this.dataset.tarikh;
        pilihTarikh(tarikh);
      });
    });
  }

  // === PILIH TARIKH ===
  function pilihTarikh(tarikh) {
    state.tarikhDipilih = tarikh;
    renderKalendar();

    // Tapis tempahan untuk tarikh ini
    const bilikPenapis = state.penapisBilik;
    let tempahanHari = state.tempahan.filter(t => t.tarikh === tarikh);
    if (bilikPenapis) tempahanHari = tempahanHari.filter(t => t.bilik === bilikPenapis);

    // Format tarikh
    const d = new Date(tarikh);
    const tarikhStr = `${NAMA_HARI[d.getDay()]}, ${d.getDate()} ${NAMA_BULAN[d.getMonth()+1]} ${d.getFullYear()}`;
    el.butiranTarikh.textContent = tarikhStr;

    // Render senarai butiran
    if (tempahanHari.length === 0) {
      el.butiranSenarai.innerHTML = `
        <div class="butiran-kosong">
          <i class="bi bi-calendar-x"></i>
          <p>Tiada tempahan pada tarikh ini</p>
          <span>Klik borang di atas untuk membuat tempahan baru</span>
        </div>`;
    } else {
      let html = '';
      tempahanHari.forEach(t => {
        const w = WARNA_STATUS[t.status];
        const wb = warnaUntukBilik(t.bilik);
        html += `
        <div class="butiran-kad" style="border-left:4px solid ${wb}">
          <div class="butiran-kad-header">
            <div class="butiran-kad-bilik">
              <i class="bi bi-door-open me-1" style="color:${wb}"></i>${t.bilik}
            </div>
            <span class="butiran-kad-status" style="background:${w.bg};color:${w.text};border:1px solid ${w.border}">
              <i class="${w.icon} me-1"></i>${w.label}
            </span>
          </div>
          <div class="butiran-kad-body">
            <div class="butiran-kad-masa">
              <i class="bi bi-clock me-1"></i>
              <strong>${t.masa_mula}</strong> — <strong>${t.masa_tamat}</strong>
            </div>
            <div class="butiran-kad-nama">
              <i class="bi bi-person me-1"></i>${t.nama}
              <code class="ms-1">${t.email}</code>
            </div>
          </div>
          ${state.admin && t.status === 'menunggu' ? `
          <div class="butiran-kad-aksi">
            <form method="POST" action="" class="d-inline">
              <input type="hidden" name="id_tempahan" value="${t.id}">
              <button type="submit" name="keputusan" value="diluluskan" class="btn-kalendar-lulus" onclick="return confirm('Luluskan tempahan ini?')">
                <i class="bi bi-check-lg me-1"></i>Lulus
              </button>
            </form>
            <form method="POST" action="" class="d-inline">
              <input type="hidden" name="id_tempahan" value="${t.id}">
              <button type="submit" name="keputusan" value="ditolak" class="btn-kalendar-tolak" onclick="return confirm('Tolak tempahan ini?')">
                <i class="bi bi-x-lg me-1"></i>Tolak
              </button>
            </form>
          </div>` : ''}
        </div>`;
      });
      el.butiranSenarai.innerHTML = html;
    }

    // Buka panel
    el.panelButiran.classList.add('terbuka');
  }

  // === TUTUP PANEL ===
  function tutupPanel() {
    el.panelButiran.classList.remove('terbuka');
    state.tarikhDipilih = null;
    renderKalendar();
  }

  // === NAVIGASI BULAN ===
  function bulanLepas() {
    state.bulan--;
    if (state.bulan < 1) { state.bulan = 12; state.tahun--; }
    tutupPanel();
    muatTempahan();
  }
  function bulanDepan() {
    state.bulan++;
    if (state.bulan > 12) { state.bulan = 1; state.tahun++; }
    tutupPanel();
    muatTempahan();
  }
  function hariIni() {
    const now = new Date();
    state.bulan = now.getMonth() + 1;
    state.tahun = now.getFullYear();
    tutupPanel();
    muatTempahan();
  }

  // === EVENT LISTENERS ===
  el.btnBulanLepas.addEventListener('click', bulanLepas);
  el.btnBulanDepan.addEventListener('click', bulanDepan);
  el.btnHariIni.addEventListener('click', hariIni);
  el.btnTutupButiran.addEventListener('click', tutupPanel);

  el.penapisBilik.addEventListener('change', function() {
    state.penapisBilik = this.value;
    renderKalendar();
    // Re-render panel jika terbuka
    if (state.tarikhDipilih) pilihTarikh(state.tarikhDipilih);
  });

  // Klik di luar panel tutup ia
  document.addEventListener('click', function(e) {
    if (el.panelButiran.classList.contains('terbuka') &&
        !el.panelButiran.contains(e.target) &&
        !e.target.closest('.kalendar-sel')) {
      tutupPanel();
    }
  });

  // Keyboard: Escape tutup panel
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') tutupPanel();
  });

  // === MULA! ===
  muatTempahan();

})();
</script>

<!-- Senarai Tempahan -->
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="tajuk-seksyen mb-0">
    <i class="bi bi-list-ul me-2"></i>
    <?= $adalah_admin ? 'Senarai Semua Tempahan' : 'Tempahan Saya' ?>
  </h2>
  <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">
    <i class="bi bi-printer me-1"></i>Cetak
  </button>
</div>

<div class="jadual-bekas">
  <table class="table table-hover">
    <thead>
      <tr>
        <th>#</th>
        <th>Nama Pemohon</th>
        <th>Emel</th>
        <th>Nama Bilik</th>
        <th>Tarikh</th>
        <th>Masa</th>
        <th>Status</th>
        <th class="text-center">Tindakan</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $bil = 1;
      if (pg_num_rows($senarai_tempahan) > 0):
        while ($b = pg_fetch_assoc($senarai_tempahan)): ?>
      <tr id="baris-tempahan-<?= $b['id_tempahan'] ?>">
        <td><span class="no-baris"><?= $bil++ ?></span></td>
        <td class="fw-500"><?= htmlspecialchars($b['nama_pemohon']) ?></td>
        <td><code><?= htmlspecialchars($b['email']) ?></code></td>
        <td><span class="baj-bilik"><?= htmlspecialchars($b['nama_bilik']) ?></span></td>
        <td><?= date('d/m/Y', strtotime($b['tarikh_tempahan'])) ?></td>
        <td><span class="baj-masa">
          <?= date('h:i A', strtotime($b['masa_mula'])) ?> &mdash;
          <?= date('h:i A', strtotime($b['masa_tamat'])) ?>
        </span></td>
        <td class="sel-status">
          <span class="baj-status baj-status-<?= $b['status'] ?>">
            <?php
            switch ($b['status']) {
              case 'menunggu':   echo '<i class="bi bi-hourglass-split me-1"></i>Menunggu'; break;
              case 'diluluskan': echo '<i class="bi bi-check-circle me-1"></i>Diluluskan'; break;
              case 'ditolak':    echo '<i class="bi bi-x-circle me-1"></i>Ditolak'; break;
            }
            ?>
          </span>
        </td>
        <td class="text-center sel-tindakan">
          <?php if ($adalah_admin && $b['status'] === 'menunggu'): ?>
          <button class="btn btn-sm btn-success me-1 btn-ajax-keputusan"
                  data-jenis="tempahan" data-id="<?= $b['id_tempahan'] ?>" data-keputusan="diluluskan"
                  onclick="prosesKelulusanTempahan(this)">
            <i class="bi bi-check-lg"></i>
          </button>
          <button class="btn btn-sm btn-danger me-1 btn-ajax-keputusan"
                  data-jenis="tempahan" data-id="<?= $b['id_tempahan'] ?>" data-keputusan="ditolak"
                  onclick="prosesKelulusanTempahan(this)">
            <i class="bi bi-x-lg"></i>
          </button>
          <?php endif; ?>

          <?php if ($adalah_admin || ($b['email'] === $email_saya && $b['status'] !== 'ditolak')): ?>
          <?php
            $tamat_datetime = strtotime($b['tarikh_tempahan'] . ' ' . $b['masa_tamat']);
            $sekarang = time();
            $boleh_nilai = (!$adalah_admin && $b['status'] === 'diluluskan' && $sekarang >= $tamat_datetime && empty($b['id_penilaian']));
          ?>
          <a href="booking_edit.php?id=<?= $b['id_tempahan'] ?>"
             class="btn btn-sm btn-warning me-1" title="Kemaskini">
            <i class="bi bi-pencil-fill"></i>
          </a>
          <button type="button" class="btn btn-sm btn-outline-danger me-1"
                  data-bs-toggle="modal" data-bs-target="#modalPadamT"
                  data-id="<?= $b['id_tempahan'] ?>"
                  data-bilik="<?= htmlspecialchars($b['nama_bilik']) ?>"
                  data-tarikh="<?= date('d/m/Y', strtotime($b['tarikh_tempahan'])) ?>"
                  data-nama="<?= htmlspecialchars($b['nama_pemohon']) ?>" title="Padam">
            <i class="bi bi-trash-fill"></i>
          </button>
          <?php if ($boleh_nilai): ?>
          <div class="d-inline-block inline-rating-group ms-1" data-id="<?= $b['id_tempahan'] ?>" data-bilik="<?= htmlspecialchars($b['nama_bilik']) ?>" style="cursor:pointer; color:#cbd5e1; font-size:1.2rem; position:relative; top:2px;">
            <i class="bi bi-star inline-star" data-val="1" title="1 Bintang"></i>
            <i class="bi bi-star inline-star" data-val="2" title="2 Bintang"></i>
            <i class="bi bi-star inline-star" data-val="3" title="3 Bintang"></i>
            <i class="bi bi-star inline-star" data-val="4" title="4 Bintang"></i>
            <i class="bi bi-star inline-star" data-val="5" title="5 Bintang"></i>
          </div>
          <?php elseif (!$adalah_admin && !empty($b['id_penilaian'])): ?>
          <span class="badge bg-success" style="font-size:0.75rem;"><i class="bi bi-check2-all me-1"></i>Dinilai</span>
          <?php endif; ?>
          <?php elseif ($b['status'] === 'ditolak'): ?>
          <span class="text-muted small">Ditolak</span>
          <?php else: ?>
          <span class="text-muted small">—</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile;
      else: ?>
      <tr>
        <td colspan="8" class="text-center py-4 text-muted">
          <i class="bi bi-inbox fs-4 d-block mb-1"></i>Tiada rekod tempahan lagi.
        </td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<!-- Modal Pengesahan Padam -->
<div class="modal fade" id="modalPadamT" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header" style="background:linear-gradient(135deg,#721c24,#dc3545);color:#fff;border:0;">
        <h5 class="modal-title">
          <i class="bi bi-exclamation-triangle-fill me-2"></i>Pengesahan Padam Tempahan
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body py-4">
        <p class="mb-1">Adakah anda pasti ingin memadam tempahan ini?</p>
        <p class="fw-bold mb-0" id="maklumatPadamTeks"></p>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <form method="POST" action="actions/booking_delete.php">
          <input type="hidden" name="id_tempahan" id="inputIdTempahan">
          <button type="submit" class="btn btn-danger">
            <i class="bi bi-trash-fill me-1"></i>Ya, Padam
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Maklum Balas -->
<div class="modal fade" id="modalMaklumBalas" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header" style="background:linear-gradient(135deg,#0ea5e9,#3b82f6);color:#fff;border:0;">
        <h5 class="modal-title">
          <i class="bi bi-star-fill me-2"></i>Beri Maklum Balas
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="">
        <div class="modal-body py-4">
          <p class="mb-3">Sila nilaikan pengalaman anda menggunakan <strong id="maklumBalasBilik"></strong>.</p>
          <input type="hidden" name="id_tempahan" id="inputIdTempahanMB">
          
          <div class="mb-3 text-center">
            <label class="form-label fw-bold d-block">Rating (Wajib)</label>
            <div class="rating-stars" style="font-size:2rem;color:#cbd5e1;cursor:pointer;">
              <i class="bi bi-star star-btn" data-val="1"></i>
              <i class="bi bi-star star-btn" data-val="2"></i>
              <i class="bi bi-star star-btn" data-val="3"></i>
              <i class="bi bi-star star-btn" data-val="4"></i>
              <i class="bi bi-star star-btn" data-val="5"></i>
            </div>
            <input type="hidden" name="rating" id="inputRating" required>
            <div class="invalid-feedback d-none" id="ratingError">Sila pilih sekurang-kurangnya 1 bintang.</div>
          </div>
          
          <div class="mb-3">
            <label class="form-label fw-bold">Ulasan Tambahan (Pilihan)</label>
            <textarea name="komen" class="form-control" rows="3" placeholder="Contoh: Bilik sangat selesa, tetapi penghawa dingin kurang sejuk."></textarea>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" name="hantar_maklum_balas" class="btn btn-primary" id="btnSubmitMB">Hantar</button>
        </div>
      </form>
    </div>
  </div>
</div>

</script>

<script>
const modalPadamT = document.getElementById('modalPadamT');
modalPadamT.addEventListener('show.bs.modal', function(e) {
  const btn = e.relatedTarget;
  document.getElementById('maklumatPadamTeks').textContent =
    btn.getAttribute('data-bilik') + ' — ' + btn.getAttribute('data-tarikh') +
    ' (Pemohon: ' + btn.getAttribute('data-nama') + ')';
  document.getElementById('inputIdTempahan').value = btn.getAttribute('data-id');
});

const modalMaklumBalas = document.getElementById('modalMaklumBalas');
if(modalMaklumBalas) {
  modalMaklumBalas.addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    document.getElementById('maklumBalasBilik').textContent = btn.getAttribute('data-bilik');
    document.getElementById('inputIdTempahanMB').value = btn.getAttribute('data-id');
    
    // reset stars
    if (!e.relatedTarget || !e.relatedTarget.classList.contains('inline-star')) {
      document.getElementById('inputRating').value = '';
      document.querySelectorAll('.star-btn').forEach(s => {
        s.classList.remove('bi-star-fill', 'text-warning');
        s.classList.add('bi-star');
      });
    }
  });

  const stars = document.querySelectorAll('.star-btn');
  function updateModalStars(val) {
    document.getElementById('inputRating').value = val;
    stars.forEach(s => {
      if(parseInt(s.getAttribute('data-val')) <= val) {
        s.classList.remove('bi-star');
        s.classList.add('bi-star-fill', 'text-warning');
      } else {
        s.classList.remove('bi-star-fill', 'text-warning');
        s.classList.add('bi-star');
      }
    });
  }

  stars.forEach(star => {
    star.addEventListener('click', function() {
      updateModalStars(parseInt(this.getAttribute('data-val')));
    });
  });
  
  // Inline stars hover & click
  document.querySelectorAll('.inline-rating-group').forEach(group => {
    const inlineStars = group.querySelectorAll('.inline-star');
    inlineStars.forEach(star => {
      star.addEventListener('mouseenter', function() {
        const val = parseInt(this.getAttribute('data-val'));
        inlineStars.forEach(s => {
          if(parseInt(s.getAttribute('data-val')) <= val) {
            s.classList.replace('bi-star', 'bi-star-fill');
            s.style.color = '#f59e0b';
          } else {
            s.classList.replace('bi-star-fill', 'bi-star');
            s.style.color = '#cbd5e1';
          }
        });
      });
      star.addEventListener('mouseleave', function() {
        inlineStars.forEach(s => {
          s.classList.replace('bi-star-fill', 'bi-star');
          s.style.color = '#cbd5e1';
        });
      });
      star.addEventListener('click', function() {
        const val = parseInt(this.getAttribute('data-val'));
        const bilik = group.getAttribute('data-bilik');
        const id = group.getAttribute('data-id');
        
        // Setup modal
        document.getElementById('maklumBalasBilik').textContent = bilik;
        document.getElementById('inputIdTempahanMB').value = id;
        updateModalStars(val);
        
        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('modalMaklumBalas'));
        modal.show();
      });
    });
  });

  const formMB = modalMaklumBalas.querySelector('form');
  formMB.addEventListener('submit', function(e) {
    if(!document.getElementById('inputRating').value) {
      e.preventDefault();
      document.getElementById('ratingError').classList.remove('d-none');
      document.getElementById('ratingError').classList.add('d-block');
    }
  });
}
</script>

<!-- Toast Notification -->
<div class="toast-atx-container" id="toastContainer"></div>

<?php if ($adalah_admin): ?>
<script>
async function prosesKelulusanTempahan(btn) {
  const jenis     = btn.dataset.jenis;
  const id        = parseInt(btn.dataset.id);
  const keputusan = btn.dataset.keputusan;
  const baris     = document.getElementById('baris-tempahan-' + id);

  const label = keputusan === 'diluluskan' ? 'luluskan tempahan ini' : 'tolak tempahan ini';
  if (!confirm('Adakah anda pasti ingin ' + label + '?')) return;

  baris.querySelectorAll('.btn-ajax-keputusan').forEach(b => {
    b.disabled = true;
    b.style.opacity = '.5';
  });
  btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

  try {
    const res = await fetch('api/api_kelulusan.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({ jenis, id, keputusan })
    });
    const data = await res.json();

    if (data.berjaya) {
      const selStatus = baris.querySelector('.sel-status');
      const oldBadge = selStatus.querySelector('.baj-status');
      oldBadge.classList.add('status-animasi-keluar');

      setTimeout(() => {
        const iconMap = { diluluskan: 'check-circle', ditolak: 'x-circle', menunggu: 'hourglass-split' };
        selStatus.innerHTML = `<span class="baj-status baj-status-${data.status} status-animasi-masuk">
          <i class="bi bi-${iconMap[data.status] || 'check-circle'} me-1"></i>${data.label}
        </span>`;
      }, 300);

      // Remove approve/reject buttons
      setTimeout(() => {
        baris.querySelectorAll('.btn-ajax-keputusan').forEach(b => b.remove());
      }, 300);

      tunjukToast(data.mesej, 'berjaya');

      // Reload calendar data
      if (typeof muatTempahan === 'function') muatTempahan();
    } else {
      tunjukToast(data.ralat || 'Ralat tidak diketahui', 'ralat');
      baris.querySelectorAll('.btn-ajax-keputusan').forEach(b => {
        b.disabled = false;
        b.style.opacity = '1';
      });
    }
  } catch (e) {
    tunjukToast('Ralat rangkaian. Sila cuba lagi.', 'ralat');
    baris.querySelectorAll('.btn-ajax-keputusan').forEach(b => {
      b.disabled = false;
      b.style.opacity = '1';
    });
  }
}
</script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
