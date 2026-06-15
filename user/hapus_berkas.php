<?php
include_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: index.php?page=berkas");
    exit;
}

$id_berkas = $_GET['id'];
$user_id = $_SESSION['user_id'];

// 1. Cari nama file di database sebelum dihapus
$query = mysqli_query($conn, "SELECT nama_file FROM berkas WHERE id = '$id_berkas' AND user_id = '$user_id'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    $nama_file = $data['nama_file'];
    
    // 2. Daftar folder pengecekan (Sesuai diskusi sebelumnya)
    $daftar_folder = [
        "../assets/uploads/bukti/",
        "../assets/uploads/",
        "../uploads/pembayaran/",
        "../uploads/"
    ];

    // 3. Hapus file fisik dari server jika ditemukan
    foreach ($daftar_folder as $folder) {
        if (file_exists($folder . $nama_file)) {
            unlink($folder . $nama_file);
        }
    }

    // 4. Hapus data dari database
    mysqli_query($conn, "DELETE FROM berkas WHERE id = '$id_berkas' AND user_id = '$user_id'");
    
    echo "<script>alert('Berkas berhasil dihapus!'); window.location='index.php?page=berkas';</script>";
} else {
    echo "<script>alert('Berkas tidak ditemukan atau bukan milik Anda!'); window.location='index.php?page=berkas';</script>";
}
?>