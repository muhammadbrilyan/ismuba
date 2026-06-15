<?php
session_start();
include('../config/database.php');

// Proteksi: Jika belum login, tendang ke halaman login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../login.php");
    exit;
}

// Mengambil halaman yang dipilih dari URL, defaultnya 'dashboard'
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - IsmuBa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    
    <style>
        :root { --primary-color: #1B5E3B; --sidebar-width: 260px; }
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        /* --- SIDEBAR DESKTOP --- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            background: #ffffff;
            border-right: 1px solid #e9ecef;
            transition: all 0.3s;
            z-index: 1050;
        }

        .nav-link {
            color: #555;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: 0.2s;
            border-radius: 8px;
            margin: 4px 15px;
        }

        .nav-link:hover, .nav-link.active {
            background-color: #e8f5e9;
            color: var(--primary-color);
            font-weight: 600;
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            transition: all 0.3s;
        }

        /* --- RESPONSIVE (HP & TABLET) --- */
        @media (max-width: 991.98px) {
            .sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            .sidebar.show {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
            .overlay {
                display: none;
                position: fixed;
                top: 0; left: 0;
                width: 100%; height: 100%;
                background: rgba(0,0,0,0.5);
                z-index: 1040;
            }
            .overlay.show { display: block; }
        }

        /* Card Styling */
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <div class="overlay" id="overlay"></div>

    <div class="sidebar" id="sidebar">
        <div class="p-4 fs-4 fw-bold text-success border-bottom mb-3">
            <span class="bg-success text-white px-2 py-1 rounded me-1">SM</span> IsmuBa
        </div>
        
        <div class="nav flex-column">
            <a href="index.php?page=dashboard" class="nav-link <?= $page == 'dashboard' ? 'active' : '' ?>">
                <i class="ti ti-smart-home fs-5"></i> Dashboard
            </a>
            <a href="index.php?page=formulir" class="nav-link <?= $page == 'formulir' ? 'active' : '' ?>">
                <i class="ti ti-file-text fs-5"></i> Formulir Biodata
            </a>
            <a href="index.php?page=berkas" class="nav-link <?= $page == 'berkas' ? 'active' : '' ?>">
                <i class="ti ti-upload fs-5"></i> Upload Berkas
            </a>
            <a href="index.php?page=pembayaran" class="nav-link <?= $page == 'pembayaran' ? 'active' : '' ?>">
                <i class="ti ti-wallet fs-5"></i> Pembayaran
            </a>
            <a href="index.php?page=kartu_ujian" class="nav-link <?= $page == 'kartu_ujian' ? 'active' : '' ?>">
                <i class="ti ti-id fs-5"></i> Kartu Ujian
            </a>
            <a href="index.php?page=pengumuman" class="nav-link <?= $page == 'pengumuman' ? 'active' : '' ?>">
                <i class="ti ti-bell fs-5"></i> Pengumuman
            </a>
            
            <hr class="mx-3">
            
            <a href="../logout.php" class="nav-link text-danger">
                <i class="ti ti-logout fs-5"></i> Keluar
            </a>
        </div>
    </div>

    <div class="main-content">
        
        <div class="d-lg-none d-flex align-items-center justify-content-between mb-4 bg-white p-3 rounded shadow-sm">
            <h5 class="fw-bold mb-0 text-success">IsmuBa User</h5>
            <button class="btn btn-success p-1 px-2" id="toggleMenu">
                <i class="ti ti-menu-2 fs-4"></i>
            </button>
        </div>

        <div class="container-fluid">
            <?php 
                // Cek apakah file halaman ada, jika ada tampilkan
                $file = $page . ".php";
                if (file_exists($file)) {
                    include($file);
                } else {
                    echo "<div class='alert alert-warning'>Halaman <b>$page</b> belum dibuat atau tidak ditemukan.</div>";
                }
            ?>
        </div>

    </div>

    <script>
        const btn = document.getElementById('toggleMenu');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        if(btn) {
            btn.onclick = function() {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
            }
        }

        // Tutup sidebar jika overlay diklik
        overlay.onclick = function() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }
    </script>
    <!-- Wajib ada sebelum </body> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.x.x/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>