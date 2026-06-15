<?php
// Contoh Query UPDATE untuk semua siswa sekaligus
if (isset($_POST['update_semua_siswa'])) {
    $jadwal = $_POST['jadwal_ujian']; // format: YYYY-MM-DD HH:MM:SS
    $lokasi = $_POST['lokasi_ujian'];
    
    // Update semua pendaftar agar memiliki jadwal yang sama
    $query = mysqli_query($conn, "UPDATE ujian SET jadwal_ujian = '$jadwal', lokasi_ujian = '$lokasi'");
}
?>