<?php
// ============================================================
// FILE: C:\xampp\htdocs\ismuba\admin\pendaftar_hapus.php
// Dipanggil via: index.php?page=pendaftar_hapus&id=XX
// ============================================================

// Pastikan koneksi tersedia
if (!isset($conn)) {
    include('../config/database.php');
}

// 1. Ambil & validasi ID dari URL
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo "<script>alert('ID tidak valid!'); window.location='index.php?page=pendaftar';</script>";
    exit;
}

// 2. Ambil data pendaftar (untuk mendapatkan user_id sebelum dihapus)
$q_cek = mysqli_query($conn, "SELECT id, user_id, nama_lengkap FROM pendaftar WHERE id = '$id' LIMIT 1");

if (!$q_cek || mysqli_num_rows($q_cek) == 0) {
    echo "<script>alert('Data pendaftar tidak ditemukan!'); window.location='index.php?page=pendaftar';</script>";
    exit;
}

$data    = mysqli_fetch_assoc($q_cek);
$user_id = $data['user_id'];
$nama    = $data['nama_lengkap'];

// 3. Hapus file fisik berkas dari storage/berkas/
//    Ambil semua nama file milik user ini dari tabel berkas
$q_berkas = mysqli_query($conn, "SELECT nama_file FROM berkas WHERE user_id = '$user_id'");
if ($q_berkas && mysqli_num_rows($q_berkas) > 0) {
    while ($b = mysqli_fetch_assoc($q_berkas)) {
        $path_file = __DIR__ . '/../storage/berkas/' . $b['nama_file'];
        if (file_exists($path_file)) {
            unlink($path_file); // Hapus file fisik
        }
    }
}

// 4. Hapus file fisik bukti pembayaran dari storage/pembayaran/
$q_bayar = mysqli_query($conn, "SELECT bukti_transfer FROM pembayaran WHERE user_id = '$user_id'");
if ($q_bayar && mysqli_num_rows($q_bayar) > 0) {
    while ($pb = mysqli_fetch_assoc($q_bayar)) {
        if (!empty($pb['bukti_transfer'])) {
            $path_bukti = __DIR__ . '/../storage/pembayaran/' . $pb['bukti_transfer'];
            if (file_exists($path_bukti)) {
                unlink($path_bukti);
            }
        }
    }
}

// 5. Hapus data dari tabel-tabel terkait (urutan penting agar tidak error foreign key)
mysqli_query($conn, "DELETE FROM berkas    WHERE user_id = '$user_id'");
mysqli_query($conn, "DELETE FROM pembayaran WHERE user_id = '$user_id'");
mysqli_query($conn, "DELETE FROM ujian_seleksi WHERE user_id = '$user_id'"); // Hapus jika ada
mysqli_query($conn, "DELETE FROM log_aktivitas WHERE user_id = '$user_id'"); // Hapus jika ada

// 6. Hapus data utama dari tabel pendaftar
$hapus = mysqli_query($conn, "DELETE FROM pendaftar WHERE id = '$id'");

if ($hapus) {
    echo "<script>
        alert('Data pendaftar atas nama \"" . addslashes($nama) . "\" beserta seluruh berkas terkait berhasil dihapus.');
        window.location='index.php?page=pendaftar';
    </script>";
} else {
    echo "<script>
        alert('Gagal menghapus data: " . addslashes(mysqli_error($conn)) . "');
        window.location='index.php?page=pendaftar';
    </script>";
}
exit;