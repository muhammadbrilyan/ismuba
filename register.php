<?php
include('config/database.php');

// 1. Ambil data pengaturan
$setting_query = mysqli_query($conn, "SELECT * FROM pengaturan WHERE id = 1");
$s = mysqli_fetch_assoc($setting_query);

// Jika data setting belum ada, defaultkan ke tutup agar tidak error
$status_manual = $s['status_pendaftaran'] ?? 'Tutup';
$tgl_buka       = $s['tgl_buka'];
$tgl_tutup      = $s['tgl_tutup'];

// PERBAIKAN LOGIKA: Gunakan strtotime untuk membandingkan angka (timestamp) agar akurat
$skr    = strtotime(date('Y-m-d')); // Hanya ambil tanggal hari ini tanpa jam
$buka   = strtotime($tgl_buka);
$tutup  = strtotime($tgl_tutup);

$is_open = false;

// Pendaftaran terbuka jika:
// Status manual bernilai 'Buka' DAN hari ini berada di antara rentang tanggal buka/tutup
if ($status_manual == 'Buka' && ($skr >= $buka && $skr <= $tutup)) {
    $is_open = true;
}

// 2. Proses Registrasi
if (isset($_POST['register'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek_user = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>alert('Username sudah digunakan!');</script>";
    } else {
        $query_user = "INSERT INTO users (username, password, role, email) VALUES ('$username', '$password', 'user', '$email')";
        
        if (mysqli_query($conn, $query_user)) {
            $user_id = mysqli_insert_id($conn);
            $no_reg = "REG-" . date('Y') . "-" . rand(1000, 9999);
            
            // Simpan ke tabel pendaftar
            mysqli_query($conn, "INSERT INTO pendaftar (user_id, nama_lengkap, no_pendaftaran) VALUES ('$user_id', '$nama', '$no_reg')");
            
            echo "<script>
                alert('Selamat! Akun Anda berhasil dibuat. Silakan Login.');
                window.location='login.php';
            </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Akun - IsmuBa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        :root {
            --primary-green: #198754; 
            --dark-green: #146c43;
        }
        body { 
            background: linear-gradient(135deg, #e9f5ee 0%, #ffffff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .register-card {
            max-width: 450px;
            width: 100%;
            margin: auto;
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }
        .header-box {
            background-color: var(--primary-green);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .btn-primary-green {
            background-color: var(--primary-green);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-primary-green:hover {
            background-color: var(--dark-green);
            transform: translateY(-2px);
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
        }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="card register-card shadow-lg">
            <div class="header-box">
                <i class="ti ti-user-plus fs-1 mb-2"></i>
                <h4 class="fw-bold mb-0">Buat Akun Baru</h4>
                <p class="small mb-0 opacity-75">Silakan isi data diri Anda dengan benar</p>
            </div>

            <div class="card-body p-4">
                <?php if (!$is_open): ?>
                    <div class="text-center py-4">
                        <div class="alert alert-danger border-0 mb-4">
                            <i class="ti ti-calendar-off fs-1 d-block mb-2"></i>
                            <h6 class="fw-bold">Pendaftaran Sedang Ditutup</h6>
                            <p class="small">Periode: <?= date('d M Y', strtotime($tgl_buka)) ?> s/d <?= date('d M Y', strtotime($tgl_tutup)) ?></p>
                            <span class="badge bg-danger">Status: <?= $status_manual ?></span>
                        </div>
                        <a href="../index.php" class="btn btn-outline-secondary w-100 rounded-pill">Kembali ke Beranda</a>
                    </div>
                <?php else: ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Lengkap Siswa</label>
                            <input type="text" name="nama" class="form-control" placeholder="Sesuai Ijazah" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Untuk login nanti" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="passInput" class="form-control" placeholder="Minimal 6 karakter" required>
                                <span class="input-group-text" onclick="togglePass()" style="cursor: pointer;">
                                    <i class="ti ti-eye" id="eyeIcon"></i>
                                </span>
                            </div>
                        </div>

                        <button type="submit" name="register" class="btn btn-primary-green w-100 mb-3 shadow-sm">
                            <i class="ti ti-circle-check me-1"></i> Buat Akun Sekarang
                        </button>
                        
                        <div class="text-center mb-2">
                            <p class="small text-muted mb-1">Sudah punya akun? <a href="login.php" class="text-success fw-bold text-decoration-none">Login Sekarang</a></p>
                        </div>  
                            
                       <div class="text-center">
    <p class="small text-muted">atau <br>
        <a href="/mualim/index.php" class="text-success fw-bold text-decoration-none">
            <i class="ti ti-arrow-back-up me-1"></i>kembali ke Beranda Sekolah ?
        </a>
    </p>
</div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function togglePass() {
            var x = document.getElementById("passInput");
            var icon = document.getElementById("eyeIcon");
            if (x.type === "password") {
                x.type = "text";
                icon.classList.replace("ti-eye", "ti-eye-off");
            } else {
                x.type = "password";
                icon.classList.replace("ti-eye-off", "ti-eye");
            }
        }
    </script>
</body>
</html>