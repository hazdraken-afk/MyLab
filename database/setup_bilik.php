<?php
require '../config/db_connect.php';

$sql = "CREATE TABLE IF NOT EXISTS bilik (
    id_bilik INT NOT NULL AUTO_INCREMENT,
    nama_bilik VARCHAR(100) NOT NULL,
    kapasiti INT NOT NULL DEFAULT 10,
    status ENUM('aktif', 'tidak aktif') NOT NULL DEFAULT 'aktif',
    PRIMARY KEY (id_bilik),
    UNIQUE KEY unik_nama (nama_bilik)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (pg_query($sambungan, $sql)) {
    echo "Table 'bilik' created successfully.\n";
} else {
    echo "Error creating table: " . pg_last_error($sambungan) . "\n";
}

$default_rooms = [
  'Bilik Perbincangan A', 'Bilik Perbincangan B', 'Bilik Perbincangan C',
  'Ruang Belajar 1', 'Ruang Belajar 2', 'Makmal Komputer', 'Auditorium Kecil'
];

foreach ($default_rooms as $room) {
    $r = pg_escape_string($sambungan, $room);
    pg_query($sambungan, "INSERT IGNORE INTO bilik (nama_bilik, kapasiti) VALUES ('$r', 10)");
}
echo "Default rooms inserted.\n";
?>
