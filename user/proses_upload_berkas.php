<?php
session_start();

// 1. KONEKSI DATABASE
$path_koneksi = __DIR__ . '/../config/database.php';

if (file_exists($path_koneksi)) {
    include($path_koneksi);
} else {
    die("Error: File koneksi tidak ditemukan di: " . $path_koneksi);
}

// Sinkronisasi variabel koneksi jika di database.php menggunakan $koneksi
if (!isset($conn) && isset($koneksi)) {
    $conn = $koneksi;
}

// 2. PROSES UPLOAD
if (isset($_POST['submit_berkas'])) {
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Sesi habis, silakan login kembali.'); window.location='../login.php';</script>";
        exit;
    }

    $user_id   = $_SESSION['user_id'];
    $tipe      = mysqli_real_escape_string($conn, $_POST['tipe']);
    
    $file_name = $_FILES['file_berkas']['name'];
    $file_tmp  = $_FILES['file_berkas']['tmp_name'];
    $file_size = $_FILES['file_berkas']['size'];
    $file_err  = $_FILES['file_berkas']['error'];
    $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    // Validasi apakah ada file yang dipilih
    if ($file_err === 4) {
        echo "<script>alert('Silakan pilih file berkas terlebih dahulu!'); window.location='index.php?page=berkas';</script>";
        exit;
    }

    // Validasi Ukuran File Maksimal 2MB (2.097.152 bytes)
    if ($file_size > 2097152) {
        echo "<script>alert('Ukuran file terlalu besar! Maksimal adalah 2MB.'); window.location='index.php?page=berkas';</script>";
        exit;
    }

    // Folder tujuan penyimpanan fisik file
    $upload_dir = "../storage/berkas/";
    
    // Pastikan folder tersedia di server
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Format nama file unik yang sinkron dengan sistem pencarian berkas
    $new_file_name = "BRK_" . $user_id . "_" . time() . "." . $file_ext;
    $target_file   = $upload_dir . $new_file_name;

    // Daftar ekstensi yang diperbolehkan
    $allowed = array("jpg", "jpeg", "png", "pdf");

    if (in_array($file_ext, $allowed)) {
        if (move_uploaded_file($file_tmp, $target_file)) {
            // Simpan data ke tabel berkas dengan kolom tipe_berkas & status_verifikasi sesuai database Anda
            $query = "INSERT INTO berkas (user_id, tipe_berkas, nama_file, status_verifikasi, catatan_admin) 
                      VALUES ('$user_id', '$tipe', '$new_file_name', 'Proses', '')";
            
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Berkas $tipe berhasil diunggah!'); window.location='index.php?page=berkas';</script>";
                exit;
            } else {
                // Jika database gagal, hapus file fisik yang terlanjur terupload agar storage tidak penuh
                if (file_exists($target_file)) {
                    unlink($target_file);
                }
                $db_error = mysqli_real_escape_string($conn, mysqli_error($conn));
                echo "<script>alert('Gagal menyimpan data ke database! Error: $db_error'); window.location='index.php?page=berkas';</script>";
                exit;
            }
        } else {
            echo "<script>alert('Gagal mengunggah file secara fisik ke server! Periksa izin permission folder storage.'); window.location='index.php?page=berkas';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Format file tidak didukung! Pilih file berformat JPG, JPEG, PNG, atau PDF.'); window.location='index.php?page=berkas';</script>";
        exit;
    }
} else {
    header("Location: index.php?page=berkas");
    exit;
}
?>