<?php
include "../config/database.php";

if (isset($_POST['update_konfirmasi'])) {
    $id = $_POST['id'];
    $status = $_POST['status_bayar'];
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan_admin']);

    // Update status dan catatan berdasarkan ID pembayaran
    $query = "UPDATE pembayaran SET status_bayar = '$status', catatan_admin = '$catatan' WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Status pembayaran berhasil diperbarui!'); window.location='index.php?page=pembayaran';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>