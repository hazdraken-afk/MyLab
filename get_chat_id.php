<?php
require_once 'telegram.php';

$url = "https://api.telegram.org/bot" . TELEGRAM_BOT_TOKEN . "/getUpdates";

// Guna cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($ch);
curl_close($ch);

$data = json_decode($result, true);

echo "<h2>Dapatkan Chat ID Telegram Anda</h2>";

if (isset($data['result']) && count($data['result']) > 0) {
    // Cari mesej terkini
    $mesejTerkini = end($data['result']);
    $chat_id = $mesejTerkini['message']['chat']['id'];
    $nama = $mesejTerkini['message']['from']['first_name'] ?? 'Pengguna';
    
    echo "<p>Tahniah! Kami berjaya mengesan mesej dari anda.</p>";
    echo "<p>Nama Telegram: <strong>$nama</strong></p>";
    echo "<p>Chat ID anda ialah: <strong style='font-size:24px; color:blue;'>$chat_id</strong></p>";
    
    echo "<hr>";
    echo "<h3>Langkah Seterusnya:</h3>";
    echo "<p>Buka fail <strong>telegram.php</strong>, cari baris ini:</p>";
    echo "<code>define('TELEGRAM_CHAT_ID', 'SILA_ISI_CHAT_ID_ANDA_DI_SINI');</code>";
    echo "<p>Gantikan ia menjadi:</p>";
    echo "<code>define('TELEGRAM_CHAT_ID', '$chat_id');</code>";
    echo "<p>Selepas itu, anda boleh memadam fail get_chat_id.php ini.</p>";
} else {
    echo "<p style='color:red;'>Belum ada mesej diterima oleh bot.</p>";
    echo "<p>Sila pergi ke Telegram, cari bot anda (<strong>@MyLabTempahan_Bot</strong>), tekan 'Start' dan hantar apa-apa mesej (contoh: 'Hello').</p>";
    echo "<p>Selepas hantar mesej, <a href='get_chat_id.php'>Refresh (F5)</a> halaman ini.</p>";
}
?>
