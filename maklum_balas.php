<?php
session_start();
require_once 'config/db_connect.php';

if (!isset($_SESSION['email']) || $_SESSION['peranan'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$tajuk_halaman = 'Maklum Balas';
require_once 'includes/header.php';

// Ambil data maklum balas
$sql = "SELECT p.id_penilaian, p.rating, p.komen, p.tarikh_penilaian,
               t.nama_bilik, t.tarikh_tempahan, t.masa_mula, t.masa_tamat,
               u.nama_pemohon, u.email
        FROM penilaian p
        JOIN tempahan t ON p.id_tempahan = t.id_tempahan
        JOIN pengguna u ON t.email = u.email
        ORDER BY p.tarikh_penilaian DESC";
$result = pg_query($sambungan, $sql);

// Kira purata rating
$sql_avg = "SELECT AVG(rating) as avg_rating, COUNT(id_penilaian) as total FROM penilaian";
$res_avg = pg_query($sambungan, $sql_avg);
$row_avg = pg_fetch_assoc($res_avg);
$avg_rating = round($row_avg['avg_rating'], 1);
$total_review = $row_avg['total'];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="tajuk-seksyen mb-0"><i class="bi bi-star-half me-2"></i>Maklum Balas & Penilaian Bilik</h1>
</div>

<div class="row mb-4">
  <div class="col-md-4">
    <div class="kad-stat kad-stat-biru">
      <i class="bi bi-chat-square-text-fill kad-stat-ikon"></i>
      <div class="kad-stat-angka"><?= $total_review ?></div>
      <div class="kad-stat-label">Jumlah Ulasan Diterima</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="kad-stat kad-stat-ungu">
      <i class="bi bi-star-fill kad-stat-ikon"></i>
      <div class="kad-stat-angka"><?= $avg_rating > 0 ? $avg_rating : '0.0' ?> <span style="font-size:1.5rem">/ 5.0</span></div>
      <div class="kad-stat-label">Purata Rating Keseluruhan</div>
    </div>
  </div>
</div>

<div class="jadual-bekas">
  <table class="table table-hover">
    <thead>
      <tr>
        <th>#</th>
        <th>Tarikh Ulasan</th>
        <th>Pemohon (Pensyarah)</th>
        <th>Bilik & Masa Tempahan</th>
        <th>Rating</th>
        <th style="width:35%">Komen/Aduan</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $bil = 1;
      if (pg_num_rows($result) > 0):
        while ($row = pg_fetch_assoc($result)): ?>
      <tr>
        <td><span class="no-baris"><?= $bil++ ?></span></td>
        <td><?= date('d/m/Y h:i A', strtotime($row['tarikh_penilaian'])) ?></td>
        <td>
          <div class="fw-bold"><?= htmlspecialchars($row['nama_pemohon']) ?></div>
          <code style="font-size:0.75rem"><?= htmlspecialchars($row['email']) ?></code>
        </td>
        <td>
          <span class="baj-bilik mb-1 d-inline-block"><?= htmlspecialchars($row['nama_bilik']) ?></span><br>
          <span style="font-size:0.8rem" class="text-muted">
            <?= date('d/m/Y', strtotime($row['tarikh_tempahan'])) ?> 
            (<?= date('h:ia', strtotime($row['masa_mula'])) ?> - <?= date('h:ia', strtotime($row['masa_tamat'])) ?>)
          </span>
        </td>
        <td>
          <div style="color:#fbbf24;font-size:1.1rem;">
            <?php
            for($i=1; $i<=5; $i++) {
              if($i <= $row['rating']) echo '<i class="bi bi-star-fill"></i>';
              else echo '<i class="bi bi-star"></i>';
            }
            ?>
          </div>
        </td>
        <td>
          <?php if (!empty($row['komen'])): ?>
            <div style="font-size:0.9rem;white-space:pre-wrap;"><?= htmlspecialchars($row['komen']) ?></div>
          <?php else: ?>
            <span class="text-muted small"><em>Tiada ulasan</em></span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; else: ?>
      <tr>
        <td colspan="6" class="text-center py-5 text-muted">
          <i class="bi bi-star d-block mb-2" style="font-size:2rem;opacity:0.5"></i>
          Belum ada sebarang maklum balas direkodkan.
        </td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once 'includes/footer.php'; ?>
