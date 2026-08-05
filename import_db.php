<?php
$conn = mysqli_connect('127.0.0.1', 'root', '');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql = file_get_contents('MyLab.sql');
if (mysqli_multi_query($conn, $sql)) {
    echo "Database imported successfully";
} else {
    echo "Error importing database: " . pg_last_error($conn);
}
mysqli_close($conn);
?>
