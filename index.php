<?php
session_start();
require_once 'config/db_connect.php';

$sudah_log_masuk = isset($_SESSION['email']);
$adalah_admin    = ($sudah_log_masuk && isset($_SESSION['peranan']) && $_SESSION['peranan'] === 'admin');

// Statistik umum
$r1 = pg_query($sambungan, "SELECT COUNT(*) AS jumlah FROM pengguna");
$jumlah_pengguna = pg_fetch_assoc($r1)['jumlah'];

$r2 = pg_query($sambungan, "SELECT COUNT(*) AS jumlah FROM tempahan");
$jumlah_tempahan = pg_fetch_assoc($r2)['jumlah'];



// ============================================================
// LANDING PAGE — Pelawat yang belum log masuk
// ============================================================
if (!$sudah_log_masuk):



$senarai_bilik_query = pg_query($sambungan, "SELECT * FROM bilik WHERE status='aktif' ORDER BY nama_bilik ASC");
$SENARAI_BILIK_FULL = [];
$SENARAI_BILIK = []; // Untuk dropdown kalendar
if ($senarai_bilik_query) {
    while ($row = pg_fetch_assoc($senarai_bilik_query)) {
        $SENARAI_BILIK_FULL[] = $row;
        $SENARAI_BILIK[] = $row['nama_bilik'];
    }
}
?>
<?php include 'new_landing_content.php'; ?>


<?php
// ============================================================
// DASHBOARD — Pengguna yang sudah log masuk
// ============================================================
else:

$r3 = pg_query($sambungan,
  "SELECT t.*, p.nama_pemohon
   FROM tempahan t
   JOIN pengguna p ON t.email = p.email
   ORDER BY CASE t.status WHEN 'menunggu' THEN 1 WHEN 'diluluskan' THEN 2 WHEN 'ditolak' THEN 3 ELSE 4 END, t.tarikh_tempahan DESC, t.masa_mula DESC
   LIMIT 5");

// Kiraan menunggu kelulusan (admin sahaja)
$jumlah_menunggu = 0;
if ($adalah_admin) {
  $r_mt = pg_query($sambungan, "SELECT COUNT(*) AS jum FROM tempahan WHERE status='menunggu'");
  $jumlah_menunggu = pg_fetch_assoc($r_mt)['jum'];
}

$tajuk_halaman = 'Laman Utama';
require_once 'includes/header.php';
?>

<!-- Hero Banner -->
<div class="hero-banner d-flex justify-content-between align-items-center flex-wrap gap-4">
  <div style="flex: 1; min-width: 300px;">
    <div class="hero-tajuk"><i class="bi bi-building me-2"></i>MyLab</div>
    <div class="hero-subtajuk mt-1">Sistem Tempahan Bilik Pintar</div>
    <div class="hero-tarikh"><i class="bi bi-clock me-1"></i><?= date('l, d F Y') ?></div>

    <div style="margin-top:.75rem;background:rgba(255,255,255,.12);display:inline-block;padding:.3rem .9rem;border-radius:50px;font-size:.82rem;font-weight:500;position:relative;z-index:1;">
      <i class="bi bi-person-check me-1"></i>
      Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama_pemohon']) ?></strong>
    </div>
  </div>

  <div class="quote-box" style="position:relative; z-index:1; flex: 0 1 400px; background: rgba(255,255,255,0.7); padding: 1.5rem 1.5rem 1rem; border-radius: 16px; border: 1px solid rgba(124,58,237,0.1); backdrop-filter: blur(10px); border-left: 4px solid var(--biru-cerah);">
    <?php
      $quotes = [
        ["A room without books is like a body without a soul.", "Marcus Tullius Cicero"],
        ["The reading of all good books is like conversation with the finest men of past centuries.", "René Descartes"],
        ["Today a reader, tomorrow a leader.", "Margaret Fuller"],
        ["Education is the most powerful weapon which you can use to change the world.", "Nelson Mandela"],
        ["The beautiful thing about learning is that no one can take it away from you.", "B.B. King"],
        ["Reading is essential for those who seek to rise above the ordinary.", "Jim Rohn"],
        ["Books are a uniquely portable magic.", "Stephen King"],
        ["There is no friend as loyal as a book.", "Ernest Hemingway"],
        ["Knowledge is power.", "Sir Francis Bacon"],
        ["The mind is not a vessel to be filled, but a fire to be kindled.", "Plutarch"]
      ];
      $random_quote = $quotes[array_rand($quotes)];
    ?>
    <i class="bi bi-quote fs-1 position-absolute" style="top: -15px; left: 5px; color: var(--biru-cerah); opacity: 0.2;"></i>
    <div class="fst-italic" style="color: var(--teks-gelap); font-weight: 600; font-size: 0.95rem; line-height: 1.5; position: relative; z-index: 2;">"<?= htmlspecialchars($random_quote[0]) ?>"</div>
    <div class="text-end mt-2" style="font-size: 0.75rem; color: var(--teks-pudar); font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase;">— <?= htmlspecialchars($random_quote[1]) ?></div>
  </div>
</div>

<!-- Statistik -->
<div class="row g-4 mb-4">
  <div class="col-md-3">
    <div class="kad-stat kad-stat-biru">
      <i class="bi bi-people-fill kad-stat-ikon"></i>
      <div class="kad-stat-angka"><?= $jumlah_pengguna ?></div>
      <div class="kad-stat-label">Pengguna Berdaftar</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="kad-stat kad-stat-hijau">
      <i class="bi bi-calendar2-check-fill kad-stat-ikon"></i>
      <div class="kad-stat-angka"><?= $jumlah_tempahan ?></div>
      <div class="kad-stat-label">Tempahan Bilik</div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="kad-stat kad-stat-ungu">
      <i class="bi bi-hourglass-split kad-stat-ikon"></i>
      <div class="kad-stat-angka"><?= $adalah_admin ? $jumlah_menunggu : 0 ?></div>
      <div class="kad-stat-label"><?= $adalah_admin ? 'Menunggu Kelulusan' : 'Tempahan Menunggu' ?></div>
    </div>
  </div>
</div>

<!-- Tindakan Pantas -->
<h2 class="tajuk-seksyen"><i class="bi bi-grid-3x2-gap me-2"></i>Tindakan Pantas</h2>
<div class="row g-4 mb-5">
  <div class="col-md-3">
    <a href="bookings.php" class="kad-tindakan kad-tindakan-tempahan">
      <i class="bi bi-calendar2-plus display-5 d-block mb-2" style="opacity:.7;"></i>
      <div style="font-size:1.05rem;font-weight:600;">Tempahan Bilik</div>
      <div style="font-size:.78rem;opacity:.75;margin-top:.2rem;">Tempah bilik perpustakaan</div>
    </a>
  </div>

  <?php if ($adalah_admin): ?>
  <div class="col-md-3">
    <a href="users.php" class="kad-tindakan kad-tindakan-pengguna">
      <i class="bi bi-people display-5 d-block mb-2" style="opacity:.7;"></i>
      <div style="font-size:1.05rem;font-weight:600;">Pengurusan Pengguna</div>
      <div style="font-size:.78rem;opacity:.75;margin-top:.2rem;">Urus akaun pengguna</div>
    </a>
  </div>
  <?php endif; ?>
</div>

<?php if ($adalah_admin): ?>
<!-- ============================================================
     DASHBOARD GRAFIK (Admin sahaja) — Chart.js
     ============================================================ -->
<h2 class="tajuk-seksyen"><i class="bi bi-bar-chart-line me-2"></i>Analisis & Statistik</h2>
<div class="row g-4 mb-5">
  <!-- Carta Harian -->
  <div class="col-lg-6">
    <div class="carta-bekas">
      <div class="carta-header">
        <h6 class="carta-tajuk"><i class="bi bi-calendar-day me-2"></i>Tempahan Harian</h6>
        <span class="carta-sub">7 hari terakhir</span>
      </div>
      <div class="carta-body">
        <canvas id="cartaHarian"></canvas>
      </div>
    </div>
  </div>

  <!-- Carta Mingguan -->
  <div class="col-lg-6">
    <div class="carta-bekas">
      <div class="carta-header">
        <h6 class="carta-tajuk"><i class="bi bi-calendar-week me-2"></i>Tempahan Mingguan</h6>
        <span class="carta-sub">4 minggu terakhir</span>
      </div>
      <div class="carta-body">
        <canvas id="cartaMingguan"></canvas>
      </div>
    </div>
  </div>

  <!-- Carta Bulanan -->
  <div class="col-lg-6">
    <div class="carta-bekas">
      <div class="carta-header">
        <h6 class="carta-tajuk"><i class="bi bi-calendar-month me-2"></i>Tempahan Bulanan</h6>
        <span class="carta-sub">6 bulan terakhir</span>
      </div>
      <div class="carta-body">
        <canvas id="cartaBulanan"></canvas>
      </div>
    </div>
  </div>

  <!-- Carta Tahunan -->
  <div class="col-lg-6">
    <div class="carta-bekas">
      <div class="carta-header">
        <h6 class="carta-tajuk"><i class="bi bi-calendar-check me-2"></i>Tempahan Tahunan</h6>
        <span class="carta-sub">5 tahun terakhir</span>
      </div>
      <div class="carta-body">
        <canvas id="cartaTahunan"></canvas>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Tempahan Terbaharu -->
<h2 class="tajuk-seksyen"><i class="bi bi-clock-history me-2"></i>Tempahan Terbaharu</h2>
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
      </tr>
    </thead>
    <tbody>
      <?php
      $bil = 1;
      if (pg_num_rows($r3) > 0):
        while ($b = pg_fetch_assoc($r3)): ?>
      <tr>
        <td><span class="no-baris"><?= $bil++ ?></span></td>
        <td class="fw-500"><?= htmlspecialchars($b['nama_pemohon']) ?></td>
        <td><code><?= htmlspecialchars($b['email']) ?></code></td>
        <td><span class="baj-bilik"><?= htmlspecialchars($b['nama_bilik']) ?></span></td>
        <td><?= date('d/m/Y', strtotime($b['tarikh_tempahan'])) ?></td>
        <td><span class="baj-masa">
          <?= date('h:i A', strtotime($b['masa_mula'])) ?> &mdash;
          <?= date('h:i A', strtotime($b['masa_tamat'])) ?>
        </span></td>
        <td>
          <span class="baj-status baj-status-<?= $b['status'] ?>">
            <?= ucfirst($b['status']) ?>
          </span>
        </td>
      </tr>
      <?php endwhile;
      else: ?>
      <tr>
        <td colspan="7" class="text-center py-4 text-muted">
          <i class="bi bi-inbox fs-4 d-block mb-1"></i>Tiada rekod tempahan lagi.
        </td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<div class="text-end mt-2">
  <a href="bookings.php" class="btn btn-atx-utama btn-sm">
    <i class="bi bi-arrow-right me-1"></i>Lihat Semua Tempahan
  </a>
</div>

<?php if ($adalah_admin): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
// ── DASHBOARD CHARTS ──
(async function() {
  Chart.defaults.color = '#64748B';
  Chart.defaults.borderColor = '#e2e8f0';
  Chart.defaults.font.family = 'Inter, sans-serif';

  try {
    const res = await fetch('api/api_statistik.php');
    const data = await res.json();

    // Fungsi utiliti untuk gradient (Bar)
    const getBarGradient = (ctx, color1, color2) => {
      const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, 300);
      g.addColorStop(0, color1);
      g.addColorStop(1, color2);
      return g;
    };
    
    // Fungsi utiliti untuk gradient (Line)
    const getLineGradient = (ctx, color) => {
      const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, 250);
      g.addColorStop(0, color);
      g.addColorStop(1, 'rgba(255,255,255,0)');
      return g;
    };

    const commonOptions = {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: {
        y: { beginAtZero: true, ticks: { stepSize: 1 } },
        x: { grid: { display: false } }
      }
    };

    // 1. Carta Harian (Line)
    new Chart(document.getElementById('cartaHarian'), {
      type: 'line',
      data: {
        labels: data.tempahan_harian.map(d => d.label),
        datasets: [{
          label: 'Tempahan',
          data: data.tempahan_harian.map(d => d.nilai),
          borderColor: '#3b82f6',
          backgroundColor: ctx => getLineGradient(ctx, 'rgba(59,130,246,.3)'),
          fill: true, tension: 0.4, pointRadius: 4,
          pointBackgroundColor: '#3b82f6', pointBorderColor: '#fff', borderWidth: 3
        }]
      },
      options: commonOptions
    });

    // 2. Carta Mingguan (Bar)
    new Chart(document.getElementById('cartaMingguan'), {
      type: 'bar',
      data: {
        labels: data.tempahan_mingguan.map(d => d.label),
        datasets: [{
          label: 'Tempahan',
          data: data.tempahan_mingguan.map(d => d.nilai),
          backgroundColor: ctx => getBarGradient(ctx, 'rgba(16,185,129,.8)', 'rgba(5,150,105,.6)'),
          borderRadius: 8, barPercentage: 0.6
        }]
      },
      options: commonOptions
    });

    // 3. Carta Bulanan (Line)
    new Chart(document.getElementById('cartaBulanan'), {
      type: 'line',
      data: {
        labels: data.tempahan_bulanan.map(d => d.label),
        datasets: [{
          label: 'Tempahan',
          data: data.tempahan_bulanan.map(d => d.nilai),
          borderColor: '#8b5cf6',
          backgroundColor: ctx => getLineGradient(ctx, 'rgba(139,92,246,.3)'),
          fill: true, tension: 0.4, pointRadius: 4,
          pointBackgroundColor: '#8b5cf6', pointBorderColor: '#fff', borderWidth: 3
        }]
      },
      options: commonOptions
    });

    // 4. Carta Tahunan (Bar)
    new Chart(document.getElementById('cartaTahunan'), {
      type: 'bar',
      data: {
        labels: data.tempahan_tahunan.map(d => d.label),
        datasets: [{
          label: 'Tempahan',
          data: data.tempahan_tahunan.map(d => d.nilai),
          backgroundColor: ctx => getBarGradient(ctx, 'rgba(245,158,11,.8)', 'rgba(217,119,6,.6)'),
          borderRadius: 8, barPercentage: 0.6
        }]
      },
      options: commonOptions
    });


  } catch(e) {
    console.error('Ralat memuat statistik:', e);
  }
})();
</script>
<?php endif; ?>

<?php
require_once 'includes/footer.php';
endif;
?>
