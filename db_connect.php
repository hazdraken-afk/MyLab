<?php
// ============================================================
//  Sistem E-Library Kolej Vokasional Kangar — Sambungan Pangkalan Data
//  (Migrated to Supabase PostgreSQL)
// ============================================================
date_default_timezone_set('Asia/Kuala_Lumpur');

// Supabase Connection Settings
// NOTE: Make sure the pdo_pgsql / pgsql extension is enabled in php.ini
$host = "aws-0-ap-northeast-1.pooler.supabase.com";
$port = "5432";
$dbname = "postgres";
$user = "postgres.cqmxqwjnhryvyhckumna";
$password = "[YOUR-PASSWORD]";

$sambungan = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$sambungan) {
    die("
    <div style='font-family:sans-serif;padding:2rem;background:#fff3cd;border:1px solid #ffc107;border-radius:8px;margin:2rem;'>
      <h3 style='color:#856404;'>⚠ Ralat Sambungan Pangkalan Data</h3>
      <p>Tidak dapat menyambung ke Supabase PostgreSQL.</p>
      <p>Sila pastikan extension pgsql telah diaktifkan dalam php.ini dan kata laluan adalah betul.</p>
    </div>");
}

// Ensure client encoding is utf8 (PostgreSQL usually defaults to UTF8)
pg_set_client_encoding($sambungan, "UTF8");

?>
