<?php
// Token bot Telegram anda
define('TELEGRAM_BOT_TOKEN', '8925496098:AAHtk6pp2p2TlsK1RFVP74cJs3DJ74up75A');

// Sila dapatkan Chat ID anda dan letak di sini
// Cara dapatkan Chat ID: Mesej bot anda, kemudian layari:
// https://api.telegram.org/bot8925496098:AAHtk6pp2p2TlsK1RFVP74cJs3DJ74up75A/getUpdates
define('TELEGRAM_CHAT_ID', '-5409517343');

function hantarNotifikasiTelegram($mesej) {
    if (TELEGRAM_CHAT_ID == 'SILA_ISI_CHAT_ID_ANDA_DI_SINI') {
        return false; // Jangan hantar kalau chat ID belum diset
    }

    $url = "https://api.telegram.org/bot" . TELEGRAM_BOT_TOKEN . "/sendMessage";
    $data = [
        'chat_id' => TELEGRAM_CHAT_ID,
        'text' => $mesej,
        'parse_mode' => 'Markdown'
    ];
    
    // Guna cURL untuk hantar request
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Timeout 5 saat
    $result = curl_exec($ch);
    curl_close($ch);
    
    return $result;
}
?>
