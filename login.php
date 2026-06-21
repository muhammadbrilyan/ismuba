<?php
session_start();
include('config/database.php');

// 1. Jika sudah login, langsung lempar ke dashboard sesuai role
if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: user/index.php");
    }
    exit;
}

// 2. Proses Login saat tombol diklik
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");

    // Cek apakah username ditemukan
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi Password
        if (password_verify($password, $row['password'])) {
            // Set Session
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            // Redirect berdasarkan role
            if ($row['role'] == 'admin') {
                header("Location: admin/index.php");
            } else {
                header("Location: user/index.php");
            }
            exit;
        } else {
            // Password salah
            $error_msg = "Password yang Anda masukkan salah!";
        }
    } else {
        // Username tidak ditemukan
        $error_msg = "Username tidak terdaftar!";
    }
    $error = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPMB IsmuBa</title>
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
        .login-card {
            max-width: 400px;
            width: 100%;
            margin: auto;
            border: none;
            border-radius: 20px;
        }
        .header-box {
            background-color: var(--primary-green);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 20px 20px 0 0;
        }
        .btn-primary-green {
            background-color: var(--primary-green);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
        }
        .btn-primary-green:hover {
            background-color: var(--dark-green);
            color: white;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
        }
        .input-group-text {
            border-radius: 0 10px 10px 0;
            cursor: pointer;
            background: white;
        }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="card login-card shadow-lg">
            <div class="header-box">
                <i class="ti ti-lock fs-1 mb-2"></i>
                <h4 class="fw-bold mb-0">Selamat Datang</h4>
                <p class="small mb-0 opacity-75">Silakan login untuk melanjutkan</p>
            </div>

            <div class="card-body p-4">
                <?php if (isset($error)) : ?>
                    <div class="alert alert-danger text-center small py-2">
                        <?= $error_msg; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Password</label>
                        <div class="input-group">
                            <input type="password" name="password" id="loginPass" class="form-control" placeholder="Masukkan password" required>
                            <span class="input-group-text" onclick="toggleLoginPass()">
                                <i class="ti ti-eye" id="loginEyeIcon"></i>
                            </span>
                        </div>
                    </div>

                    <button type="submit" name="login" class="btn btn-primary-green w-100 mb-3 shadow-sm">
                        Masuk Sekarang
                    </button>
                    
                    <div class="text-center">
                        <p class="small text-muted">Belum punya akun? <a href="register.php" class="text-success fw-bold text-decoration-none">Daftar di sini</a></p>
                        <hr>
                        <a href="/mualim/index.php" class="text-muted small text-decoration-none"><i class="ti ti-arrow-left"></i> Kembali ke Beranda</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleLoginPass() {
            var passField = document.getElementById("loginPass");
            var icon = document.getElementById("loginEyeIcon");
            
            if (passField.type === "password") {
                passField.type = "text";
                icon.classList.replace("ti-eye", "ti-eye-off");
            } else {
                passField.type = "password";
                icon.classList.replace("ti-eye-off", "ti-eye");
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>