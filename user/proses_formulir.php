<?php
session_start();
include('../config/database.php');

if (isset($_POST['simpan_formulir'])) {
    $user_id = $_SESSION['user_id'];
    
    // Tangkap data standar
    $nama_lengkap   = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $nisn           = mysqli_real_escape_string($conn, $_POST['nisn']);
    $tempat_lahir   = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tanggal_lahir  = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $jenis_kelamin  = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $alamat         = mysqli_real_escape_string($conn, $_POST['alamat']);
    
    // DATA BARU (Pastikan bagian ini ada)
    $asal_sekolah   = mysqli_real_escape_string($conn, $_POST['asal_sekolah']);
    $npsn_sekolah   = mysqli_real_escape_string($conn, $_POST['npsn_sekolah']);
    $alamat_sekolah = mysqli_real_escape_string($conn, $_POST['alamat_sekolah']);
    
    // Data Orang Tua
    $nama_ayah      = mysqli_real_escape_string($conn, $_POST['nama_ayah']);
    $nama_ibu       = mysqli_real_escape_string($conn, $_POST['nama_ibu']);
    $no_hp_ortu     = mysqli_real_escape_string($conn, $_POST['no_hp_ortu']);

    // QUERY UPDATE (Harus menyertakan kolom baru)
    $update = mysqli_query($conn, "UPDATE pendaftar SET 
        nama_lengkap = '$nama_lengkap',
        nisn = '$nisn',
        tempat_lahir = '$tempat_lahir',
        tanggal_lahir = '$tanggal_lahir',
        jenis_kelamin = '$jenis_kelamin',
        alamat = '$alamat',
        asal_sekolah = '$asal_sekolah',
        npsn_sekolah = '$npsn_sekolah',
        alamat_sekolah = '$alamat_sekolah',
        nama_ayah = '$nama_ayah',
        nama_ibu = '$nama_ibu',
        no_hp_ortu = '$no_hp_ortu'
 WHERE user_id = '$user_id'");

    if ($update) {
        header("Location: index.php?page=formulir&status=sukses");
    } else {
        echo "Gagal mengupdate: " . mysqli_error($conn);
    }
}