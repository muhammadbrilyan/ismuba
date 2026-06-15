<?php
// Pastikan tidak ada spasi atau baris kosong sebelum tag <?php

// Gunakan jalur relatif sederhana. ../ berarti naik 1 folder ke atas
include "../config.php"; 

session_start();

// Tambahkan pengecekan koneksi segera setelah include
if (!isset($conn)) {
    die("Variabel koneksi database (\$conn) tidak ditemukan. Periksa file config.php Anda.");
}

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$act = $_GET['act'] ?? '';

// --- LANJUTKAN KODE TAMBAH & HAPUS ADMIN ANDA DI BAWAH ---

// --- LOGIKA TAMBAH ADMIN ---
if ($act == 'tambah') {
    // Pastikan name di modal sesuai: nama_lengkap, username, password
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = "admin"; // Gunakan huruf kecil sesuai ENUM di database Anda

    // Cek username duplikat
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah digunakan!'); window.history.back();</script>";
        exit;
    }

    $query = "INSERT INTO users (username, nama_lengkap, password, role) 
              VALUES ('$username', '$nama', '$password', '$role')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Akun Admin berhasil dibuat!'); window.location='index.php?page=pengaturan';</script>";
    } else {
        echo "<script>alert('Gagal simpan: " . mysqli_error($conn) . "'); window.history.back();</script>";
    }
}

// --- LOGIKA HAPUS ADMIN ---
if ($act == 'hapus') {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Proteksi hapus diri sendiri
    if (isset($_SESSION['user_id']) && $id == $_SESSION['user_id']) {
        echo "<script>alert('Gagal! Anda tidak bisa menghapus akun sendiri.'); window.location='index.php?page=pengaturan';</script>";
        exit;
    }

    if (mysqli_query($conn, "DELETE FROM users WHERE id = '$id' AND role = 'admin'")) {
        echo "<script>alert('Admin berhasil dihapus!'); window.location='index.php?page=pengaturan';</script>";
    } else {
        echo "<script>alert('Gagal menghapus!'); window.location='index.php?page=pengaturan';</script>";
    }
}
?>