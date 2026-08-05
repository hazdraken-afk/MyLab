<?php
require_once '../config/db_connect.php';

$queries = [
    "ALTER TABLE pengguna MODIFY peranan ENUM('pelajar', 'pensyarah', 'admin') NOT NULL DEFAULT 'pensyarah'",
    "UPDATE pengguna SET peranan = 'pensyarah' WHERE peranan = 'pelajar'",
    "ALTER TABLE pengguna MODIFY peranan ENUM('pensyarah', 'admin') NOT NULL DEFAULT 'pensyarah'",
    "CREATE TABLE IF NOT EXISTS penilaian (
        id_penilaian INT NOT NULL AUTO_INCREMENT,
        id_tempahan INT NOT NULL,
        rating INT NOT NULL,
        komen TEXT,
        tarikh_penilaian DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id_penilaian),
        FOREIGN KEY (id_tempahan) REFERENCES tempahan(id_tempahan) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
];

foreach ($queries as $query) {
    if (pg_query($sambungan, $query)) {
        echo "Berjaya: $query\n";
    } else {
        echo "Ralat: " . pg_last_error($sambungan) . " pada $query\n";
    }
}
echo "Selesai kemas kini pangkalan data.\n";
?>
