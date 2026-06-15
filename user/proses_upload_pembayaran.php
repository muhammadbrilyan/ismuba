<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../config/database.php'; 

// PERBAIKAN: Nama isset disesuaikan dengan atribut 'name' pada tombol di pembayaran.php
if (isset($_POST['proses_upload_pembayaran'])) { 
    $user_id = $_SESSION['user_id'] ?? 0;
    $nominal = mysqli_real_escape_string($conn, $_POST['nominal']);
    
    if ($user_id == 0) {
        echo "<script>alert('Sesi habis, silahkan login kembali'); window.location='../login.php';</script>";
        exit;
    }

    $file_name = $_FILES['bukti_transfer']['name'];
    $file_tmp  = $_FILES['bukti_transfer']['tmp_name'];
    $file_size = $_FILES['bukti_transfer']['size'];
    $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    $new_file_name = "BYR_" . $user_id . "_" . time() . "." . $file_ext;
    $upload_dir    = "../storage/pembayaran/";

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];
    
    if (in_array($file_ext, $allowed_ext)) {
        if ($file_size < 2048000) { 
            if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
                
                // Pastikan kolom status_bayar sesuai dengan struktur di phpMyAdmin Anda
                $query = "INSERT INTO pembayaran (user_id, nominal, bukti_transfer, status_bayar, tgl_bayar) 
                          VALUES ('$user_id', '$nominal', '$new_file_name', 'Proses', NOW())";
                
                if (mysqli_query($conn, $query)) {
                    echo "<script>alert('Bukti pembayaran berhasil dikirim! Mohon tunggu verifikasi admin.'); window.location='index.php?page=pembayaran';</script>";
                } else {
                    echo "Gagal menyimpan data ke database: " . mysqli_error($conn);
                }
            } else {
                echo "Gagal mengunggah file. Periksa izin folder storage.";
            }
        } else {
            echo "<script>alert('Ukuran file terlalu besar! Maksimal 2MB.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Format file tidak didukung!'); window.history.back();</script>";
    }
} else {
    header("Location: index.php?page=pembayaran");
    exit;
}
?>