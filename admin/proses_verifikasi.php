<?php
session_start();
// Pastikan path ke database.php benar
include('../config/database.php');

/**
 * FILE: proses_verifikasi.php
 * Deskripsi: Menangani pembaruan status berkas dari panel admin.
 * Status yang didukung: 'Proses', 'Terverifikasi', 'Tidak Valid'
 */

// 1. Validasi Keamanan: Hanya Admin yang boleh mengakses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak!']);
    exit;
}

// 2. Cek apakah ada data yang dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Ambil data dan bersihkan dari upaya SQL Injection
    // Menggunakan variabel $_POST sesuai perubahan yang Anda inginkan
    $id_berkas = mysqli_real_escape_string($conn, $_POST['id_berkas']);
    $status    = mysqli_real_escape_string($conn, $_POST['status_verifikasi']);
    $catatan   = mysqli_real_escape_string($conn, $_POST['catatan_admin']);

    // Validasi input wajib (ID Berkas dan Status tidak boleh kosong)
    if (empty($id_berkas) || empty($status)) {
        echo "Data tidak lengkap. ID Berkas atau Status kosong.";
        exit;
    }

    /**
     * 3. Validasi Nilai Status
     * Harus sama persis dengan ENUM di database yang sudah di-ALTER
     * ('Proses', 'Terverifikasi', 'Tidak Valid')
     */
    $allowed_status = ['Terverifikasi', 'Proses', 'Tidak Valid'];
    if (!in_array($status, $allowed_status)) {
        echo "Gagal: Nilai status '$status' tidak dikenali oleh sistem.";
        exit;
    }

    // 4. Proses Update ke Database
    // Query ini akan mengupdate tabel 'berkas' berdasarkan ID
    $sql = "UPDATE berkas SET 
            status_verifikasi = '$status', 
            catatan_admin = '$catatan' 
            WHERE id = '$id_berkas'";

    if (mysqli_query($conn, $sql)) {
        /**
         * Jika Anda menggunakan AJAX di sisi Admin, 'success' akan ditangkap oleh JS.
         * Jika Anda menggunakan Form biasa, sebaiknya ganti echo 'success' dengan:
         * header("Location: data_berkas.php?status=sukses");
         */
        echo "success";
    } else {
        // Akan menampilkan error jika struktur ENUM database belum diubah
        echo "Error Database: " . mysqli_error($conn);
    }

} else {
    // Jika file diakses langsung tanpa POST
    echo "Metode pengiriman data salah (Gunakan POST).";
}
?>