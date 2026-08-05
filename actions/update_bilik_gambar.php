<?php
require '../config/db_connect.php';

$sql = "ALTER TABLE bilik ADD COLUMN gambar VARCHAR(255) DEFAULT 'default_room.png' AFTER kapasiti";
if (pg_query($sambungan, $sql)) {
    echo "Column 'gambar' added successfully.\n";
} else {
    echo "Error or column already exists: " . pg_last_error($sambungan) . "\n";
}
?>
