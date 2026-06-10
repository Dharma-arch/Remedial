<?php
// ============================================
// config/koneksi.php
// ============================================

ini_set('display_errors', 1);
error_reporting(E_ALL);

$host   = 'localhost';
$user   = 'root';
$pass   = 'root';       // MAMP = 'root' | XAMPP = ''
$dbname = 'agenda_osis';

// Buat koneksi MySQLi
$koneksi = new mysqli($host, $user, $pass, $dbname);

// Cek koneksi
if ($koneksi->connect_errno) {
    die('<div style="font-family:sans-serif;padding:2rem;background:#fee2e2;color:#991b1b;border-radius:8px;">
        <strong>Koneksi Database Gagal!</strong><br>
        Error: ' . htmlspecialchars($koneksi->connect_error) . '
    </div>');
}

// Set charset
$koneksi->set_charset('utf8mb4');

// Fungsi helper sanitasi
function bersihkan($koneksi, $input) {
    return htmlspecialchars(strip_tags($koneksi->real_escape_string(trim($input))));
}

// Fungsi format tanggal Indonesia
function formatTanggalID($tanggal) {
    $bulan = [
        '01' => 'Januari',  '02' => 'Februari', '03' => 'Maret',
        '04' => 'April',    '05' => 'Mei',       '06' => 'Juni',
        '07' => 'Juli',     '08' => 'Agustus',   '09' => 'September',
        '10' => 'Oktober',  '11' => 'November',  '12' => 'Desember'
    ];
    $parts = explode('-', $tanggal);
    return $parts[2] . ' ' . $bulan[$parts[1]] . ' ' . $parts[0];
}