<?php
error_reporting(E_ALL);
ini_set('display_errors', 1); // Set ke 1 untuk debugging agar terlihat jika ada file yang gagal di-include
session_start();
include('../config/database.php');

// Proteksi Halaman Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Ambil data statistik ringkas untuk Navbar/Global
$count_pendaftar = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pendaftar"));
$count_bayar = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pembayaran WHERE status_bayar = 'Lunas'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - IsmuBa</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fa;
        }
        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }
        #sidebar-container {
            min-width: 260px;
            max-width: 260px;
            min-height: 100vh;
            transition: all 0.3s;
        }
        #content-container {
            width: 100%;
        }
        .navbar-admin {
            background-color: white;
            border-bottom: 1px solid #e0e0e0;
        }
        /* Responsif Sidebar Mobile */
        @media (max-width: 768px) {
            #sidebar-container {
                margin-left: -260px;
            }
            #sidebar-container.active {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<div id="wrapper">
    <div id="sidebar-container" class="bg-white shadow-sm">
        <?php include "sidebar.php"; ?>
    </div>

    <div id="content-container">
        <nav class="navbar navbar-expand-lg navbar-admin px-4 py-3">
            <div class="container-fluid p-0">
                <button class="btn btn-light d-md-none me-3" id="toggle-sidebar">
                    <i class="ti ti-menu-2"></i>
                </button>
                
                <div class="d-none d-md-block">
                    <span class="text-muted small">Halo Admin,</span>
                    <h6 class="fw-bold mb-0">Selamat Datang Kembali</h6>
                </div>

                <div class="ms-auto d-flex align-items-center">
                    <div class="text-end me-3 d-none d-sm-block">
                        <div class="fw-bold small"><?= $_SESSION['username']; ?></div>
                        <span class="badge bg-success" style="font-size: 10px;">Administrator</span>
                    </div>
                    <img src="https://ui-avatars.com/api/?name=Admin&background=198754&color=fff" class="rounded-circle" width="40">
                </div>
            </div>
        </nav>

        <div class="p-4">
            <?php 
            if (isset($_GET['page'])) {
                $page = $_GET['page'];
                switch ($page) {
                    case 'dashboard': include "dashboard.php"; break;
                    case 'pendaftar': include "pendaftar.php"; break;
                    case 'verifikasi': include "verifikasi.php"; break;
                    case 'pembayaran': include "pembayaran.php"; break;
                    case 'seleksi': include "seleksi.php"; break;
                    case 'kelulusan': include "kelulusan.php";break;
                    case 'penempatan_kelas': include "penempatan_kelas.php"; break;
                    case 'pengumuman': include "pengumuman.php"; break;
                    case 'laporan': include "laporan.php"; break;
                    case 'konten': include "konten.php"; break;
                    case 'pengaturan': include "pengaturan.php"; break;
                    case 'pendaftar_detail': include "pendaftar_detail.php"; break;
                    default:
                        include "dashboard.php";
                        break;
                }
            } else {
                include "dashboard.php";
            }
            ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Script Toggle Sidebar untuk Mobile
    document.getElementById('toggle-sidebar').addEventListener('click', function() {
        document.getElementById('sidebar-container').classList.toggle('active');
    });
</script>
</body>
</html>