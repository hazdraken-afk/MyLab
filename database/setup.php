<?php
// ============================================================
//  Skrip Persediaan (Setup) — Jalankan SEKALI sahaja
//  URL: http://localhost/e-library/setup.php
// ============================================================

require_once '../config/db_connect.php';

echo "<div style='font-family:Poppins,sans-serif;max-width:700px;margin:2rem auto;padding:2rem;background:#fff;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,.1);'>";
echo "<h2 style='color:#003366;'>⚙ Persediaan Pangkalan Data MyLab</h2>";
echo "<hr>";

// Padam jadual lama
pg_query($sambungan, "SET FOREIGN_KEY_CHECKS=0");
pg_query($sambungan, "DROP TABLE IF EXISTS tempahan");
pg_query($sambungan, "DROP TABLE IF EXISTS pengguna");
pg_query($sambungan, "SET FOREIGN_KEY_CHECKS=1");
echo "<p>✅ Jadual lama telah dipadam.</p>";

// Cipta jadual pengguna
$sql1 = "CREATE TABLE pengguna (
  nama_pemohon   VARCHAR(100) NOT NULL,
  email          VARCHAR(100) NOT NULL,
  no_telefon     VARCHAR(15)  NOT NULL,
  kata_laluan    VARCHAR(255) NOT NULL,
  peranan        ENUM('pensyarah','admin') NOT NULL DEFAULT 'pensyarah',
  PRIMARY KEY (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (pg_query($sambungan, $sql1)) {
  echo "<p>✅ Jadual <code>pengguna</code> berjaya dicipta.</p>";
} else {
  echo "<p>❌ Ralat: " . pg_last_error($sambungan) . "</p>";
}

// Cipta jadual tempahan — dengan status kelulusan
$sql2 = "CREATE TABLE tempahan (
  id_tempahan      INT         NOT NULL AUTO_INCREMENT,
  email            VARCHAR(100) NOT NULL,
  nama_bilik       VARCHAR(50) NOT NULL,
  tarikh_tempahan  DATE        NOT NULL,
  masa_mula        TIME        NOT NULL,
  masa_tamat       TIME        NOT NULL,
  status           ENUM('menunggu','diluluskan','ditolak') NOT NULL DEFAULT 'menunggu',
  PRIMARY KEY (id_tempahan),
  FOREIGN KEY (email)
    REFERENCES pengguna(email)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (pg_query($sambungan, $sql2)) {
  echo "<p>✅ Jadual <code>tempahan</code> berjaya dicipta (dengan lajur <code>status</code> kelulusan).</p>";
} else {
  echo "<p>❌ Ralat: " . pg_last_error($sambungan) . "</p>";
}

// Cipta jadual penilaian (maklum balas)
$sql3 = "CREATE TABLE penilaian (
  id_penilaian INT NOT NULL AUTO_INCREMENT,
  id_tempahan INT NOT NULL,
  rating INT NOT NULL,
  komen TEXT,
  tarikh_penilaian DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_penilaian),
  FOREIGN KEY (id_tempahan) REFERENCES tempahan(id_tempahan) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (pg_query($sambungan, $sql3)) {
  echo "<p>✅ Jadual <code>penilaian</code> berjaya dicipta.</p>";
} else {
  echo "<p>❌ Ralat: " . pg_last_error($sambungan) . "</p>";
}

// Data contoh pengguna
$data_pengguna = [
  ['Pentadbir Sistem',              'admin@kvkangar.edu.my',   '0100000000', 'Admin123',   'admin'],
  ['Ahmad Haziq bin Razali',        'haziq@kvkangar.edu.my',   '0123456789', 'password123', 'pensyarah'],
  ['Nurul Ain binti Zakaria',       'ain@kvkangar.edu.my',     '0134567890', 'password123', 'pensyarah'],
  ['Muhammad Irfan bin Hassan',     'irfan@kvkangar.edu.my',   '0145678901', 'password123', 'pensyarah'],
  ['Dr. Siti Rohani binti Osman',   'srohani@kvkangar.edu.my', '0156789012', 'password123', 'pensyarah'],
];

$berjaya = 0;
foreach ($data_pengguna as $d) {
  $sql = "INSERT INTO pengguna (nama_pemohon, email, no_telefon, kata_laluan, peranan)
          VALUES ('{$d[0]}','{$d[1]}','{$d[2]}','{$d[3]}','{$d[4]}')";
  if (pg_query($sambungan, $sql)) $berjaya++;
}
echo "<p>✅ $berjaya pengguna contoh berjaya ditambah.</p>";

// Data tempahan contoh (campuran status)
$data_tempahan = [
  ['haziq@kvkangar.edu.my',   'Bilik Perbincangan A', '2026-04-20', '09:00:00', '11:00:00', 'menunggu'],
  ['ain@kvkangar.edu.my',     'Ruang Belajar 1',      '2026-04-20', '10:00:00', '12:00:00', 'diluluskan'],
  ['irfan@kvkangar.edu.my',   'Bilik Perbincangan B', '2026-04-21', '14:00:00', '16:00:00', 'menunggu'],
];

$berjaya_t = 0;
foreach ($data_tempahan as $d) {
  $sql = "INSERT INTO tempahan (email, nama_bilik, tarikh_tempahan, masa_mula, masa_tamat, status)
          VALUES ('{$d[0]}','{$d[1]}','{$d[2]}','{$d[3]}','{$d[4]}','{$d[5]}')";
  if (pg_query($sambungan, $sql)) $berjaya_t++;
}
echo "<p>✅ $berjaya_t tempahan contoh berjaya ditambah.</p>";


echo "<hr>";
echo "<h3 style='color:#28a745;'>🎉 Persediaan Selesai!</h3>";
echo "<div style='background:#e8f0fe;padding:1rem;border-radius:8px;margin-bottom:1rem;'>";
echo "<p style='margin:0;font-weight:600;color:#003366;'>⚡ Sistem Kelulusan Admin Aktif</p>";
echo "<p style='margin:.5rem 0 0;font-size:.85rem;color:#4a5568;'>Semua tempahan bilik oleh pensyarah akan masuk ke status <strong>Menunggu Kelulusan</strong>. Admin perlu meluluskan/menolak sebelum ia menjadi aktif.</p>";
echo "</div>";
echo "<p><strong>Akaun Admin:</strong> admin@kvkangar.edu.my (Kata Laluan: <code>Admin123</code>)</p>";
echo "<p><strong>Akaun Pensyarah:</strong> haziq@kvkangar.edu.my (Kata laluan: <code>password123</code>)</p>";
echo "<br>";
echo "<a href='admin_login.php' style='display:inline-block;background:linear-gradient(135deg,#1a1a2e,#16213e);color:#f5a623;padding:.6rem 1.5rem;border-radius:8px;text-decoration:none;font-weight:600;border:1px solid rgba(245,166,35,.3);margin-right:.5rem;'>
  Log Masuk Pentadbir →
</a>";
echo "<a href='login.php' style='display:inline-block;background:linear-gradient(135deg,#003366,#0055a5);color:#fff;padding:.6rem 1.5rem;border-radius:8px;text-decoration:none;font-weight:600;'>
  Log Masuk Pensyarah →
</a>";
echo "</div>";
?>
