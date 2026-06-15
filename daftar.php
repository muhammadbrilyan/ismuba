<?php
include 'config/database.php'; // Menghubungkan ke database

if (isset($_POST['daftar'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi password agar aman
    $role = 'user'; // Otomatis menjadi user saat daftar mandiri

    $query = "INSERT INTO users (nama_lengkap, email, password, role) VALUES ('$nama', '$email', '$pass', '$role')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Pendaftaran akun berhasil! Silakan login.'); window.location='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun ismuba</title>
    </head>
<body>
    <h2>Form Pendaftaran Akun Baru</h2>
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Lengkap" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="daftar">Daftar Sekarang</button>
    </form>
</body>
</html>