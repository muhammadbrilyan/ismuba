<?php
// 1. Matikan laporan error fatal
mysqli_report(MYSQLI_REPORT_OFF); 

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_ismuba";

// 2. Proses koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// 3. Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// 4. Set charset
mysqli_set_charset($conn, "utf8");

// 5. TAMBAHKAN GARIS WAKTU (TIMEZONE)
// Mengatur zona waktu ke Asia/Jakarta agar pengecekan tgl_buka & tgl_tutup akurat
date_default_timezone_set('Asia/Jakarta');
?>