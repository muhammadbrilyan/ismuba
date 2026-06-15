<?php
include('config/database.php');

// Ambil status pendaftaran
$query_setting = mysqli_query($conn, "SELECT key_value FROM konten WHERE key_name = 'status_pendaftaran'");
$status = mysqli_fetch_assoc($query_setting)['key_value'] ?? 'Tutup';

// Fungsi helper untuk mengambil konten teks
function getSetting($conn, $key) {
    $key = mysqli_real_escape_string($conn, $key);
    $q = mysqli_query($conn, "SELECT key_value FROM konten WHERE key_name = '$key'");
    if ($q && mysqli_num_rows($q) > 0) {
        $d = mysqli_fetch_assoc($q);
        return $d['key_value'];
    }
    return '';
}

$v = time(); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPMB - SMP Muhammadiyah Cisauk</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --primary: #1B5E3B;
            --primary-dark: #0f3d26;
            --secondary: #FFD700;
            --light-green: #f0fdf4;
            --dark: #1a1a1a;
            --soft-gray: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--dark);
            scroll-behavior: smooth;
            background-color: #fff;
        }

        /* Navbar Enhancement */
        .navbar {
            padding: 20px 0;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(27, 94, 59, 0.1);
            transition: all 0.3s ease;
        }
        .navbar.scrolled {
            padding: 12px 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .navbar-brand { font-weight: 800; color: var(--primary) !important; letter-spacing: -1px; }
        .nav-link { color: var(--dark); font-weight: 600; font-size: 0.95rem; }
        .nav-link:hover { color: var(--primary) !important; }

        /* Hero Section */
        .hero {
            position: relative;
            min-height: 90vh;
            background: linear-gradient(135deg, rgba(27, 94, 59, 0.9), rgba(15, 61, 38, 0.95)), url('assets/img/banner-utama.jpg?v=<?= $v ?>');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            color: white;
            border-radius: 0 0 80px 80px;
            overflow: hidden;
        }

        .hero-title {
            font-size: clamp(2.8rem, 6vw, 4.5rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -2px;
        }

        .hero-stats {
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        /* Profile Section */
        .img-container {
            position: relative;
        }
        .img-container::before {
            content: '';
            position: absolute;
            top: 20px; left: -20px;
            width: 100%; height: 100%;
            background: var(--secondary);
            border-radius: 30px;
            z-index: -1;
        }
        .img-container img {
            width: 100%;
            border-radius: 30px;
            object-fit: cover;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }

        /* Steps Section */
        .step-box {
            border: 1px solid rgba(0,0,0,0.05);
            padding: 45px 30px;
            border-radius: 35px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: white;
            height: 100%;
        }
        .step-box:hover {
            border-color: var(--primary);
            background: white;
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(27, 94, 59, 0.1);
        }
        .step-icon {
            width: 70px; height: 70px;
            background: var(--light-green);
            color: var(--primary);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 25px;
            transition: 0.3s;
        }
        .step-box:hover .step-icon {
            background: var(--primary);
            color: white;
        }

        /* News Section */
        .news-card {
            border: none;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.03);
            background: white;
            height: 100%;
            transition: 0.3s;
        }
        .news-card:hover {
            transform: scale(1.02);
            box-shadow: 0 20px 45px rgba(0,0,0,0.07);
        }
        .news-img img {
            width: 100%; height: 250px; object-fit: cover;
        }

        /* Buttons */
        .btn {
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s ease;
        }
        .btn-primary { background-color: var(--primary); border: none; }
        .btn-primary:hover { background-color: var(--primary-dark); transform: scale(1.05); }
        .btn-warning { 
            background-color: var(--secondary); 
            color: var(--dark); 
            box-shadow: 0 10px 20px rgba(255, 215, 0, 0.3);
        }
        .btn-warning:hover { transform: scale(1.05); background-color: #f5cf00; }

        .section-title { font-weight: 800; font-size: clamp(2rem, 4vw, 2.8rem); color: var(--primary); letter-spacing: -1px; }
        
        .bg-custom-light { background-color: var(--soft-gray); }

        /* Floating Animation */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .float-anim { animation: float 3s ease-in-out infinite; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand fs-3" href="#">ISMUBA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="ti ti-menu-2"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto gap-2">
                    <li class="nav-item"><a class="nav-link px-3" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#visimisi">Visi & Misi</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#alur">Alur SPMB</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#berita">Berita</a></li>
                    <li class="nav-item ms-lg-3">
                        <a href="login.php" class="btn btn-primary px-4 shadow-sm">Masuk <i class="ti ti-arrow-right ms-1"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="beranda" class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 text-center text-lg-start">
                    <div class="animate__animated animate__fadeInDown">
                        <span class="badge rounded-pill bg-warning text-dark px-3 py-2 mb-3 fw-bold">TAHUN AJARAN 2026/2027</span>
                    </div>
                    <h1 class="hero-title mb-4 animate__animated animate__fadeInLeft">Mari Bergabung Bersama Keluarga Besar IsmuBa</h1>
                    <p class="fs-5 opacity-75 mb-5 animate__animated animate__fadeInLeft animate__delay-1s" style="max-width: 600px;">Membentuk pribadi yang unggul dalam ilmu pengetahuan dan anggun dalam moralitas keislaman melalui pendidikan berbasis karakter.</p>
                    
                    <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3 animate__animated animate__fadeInUp animate__delay-1s">
                        <?php if($status == 'Buka'): ?>
                            <a href="register.php" class="btn btn-warning btn-lg shadow-lg">DAFTAR SEKARANG <i class="ti ti-edit-circle ms-1"></i></a>
                        <?php else: ?>
                            <a href="register.php" class="btn btn-warning btn-lg shadow-lg">Yukk Daftar ! <i class="ti ti-rocket ms-1"></i></a>
                        <?php endif; ?>
                        <a href="#alur" class="btn btn-outline-light btn-lg px-5">Lihat Alur <i class="ti ti-player-play ms-1"></i></a>
                    </div>

                    <div class="hero-stats d-flex justify-content-center justify-content-lg-start gap-5 animate__animated animate__fadeIn animate__delay-2s">
                        <div>
                            <h3 class="fw-bold mb-0">A+</h3>
                            <small class="opacity-75">Akreditasi</small>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0">20+</h3>
                            <small class="opacity-75">Ekstrakurikuler</small>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0">100%</h3>
                            <small class="opacity-75">Gedung Sendiri</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="visimisi" class="py-5 my-5">
        <div class="container py-lg-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <div class="img-container float-anim">
                        <img src="assets/img/kepala-sekolah.jpg?v=<?= $v ?>" alt="Kepala Sekolah" onerror="this.src='https://placehold.co/800x1000?text=Foto+Sekolah'">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="ps-lg-4">
                        <h6 class="text-success fw-bold mb-2 text-uppercase" style="letter-spacing: 2px;">Tentang Kami</h6>
                        <h2 class="section-title mb-4">Membangun Generasi Rabbani & Berprestasi</h2>
                        <p class="text-muted mb-5">Kami percaya setiap anak memiliki potensi unik. Di SMP Muhammadiyah Cisauk, kami menyediakan lingkungan belajar yang kondusif untuk menumbuhkan bakat dan akhlak mereka.</p>
                        
                        <div class="p-4 bg-custom-light rounded-4 border-start border-5 border-success mb-5 shadow-sm">
                            <h5 class="fw-bold text-success"><i class="ti ti-quote"></i> Visi Kami</h5>
                            <p class="mb-0 fst-italic fs-5">"Terwujudnya sekolah yang unggul dalam prestasi, anggun dalam moral, dan berbudaya lingkungan."</p>
                        </div>

                        <div class="row g-4">
                            <div class="col-12">
                                <h5 class="fw-bold text-dark mb-3"><i class="ti ti-circle-check-filled text-success me-2"></i> Misi Utama Kami:</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-start gap-2">
                                            <div class="bg-success rounded-circle p-1 mt-1"><i class="ti ti-check text-white fs-6"></i></div>
                                            <p class="mb-0 text-muted">Pendidikan Islami Modern</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-start gap-2">
                                            <div class="bg-success rounded-circle p-1 mt-1"><i class="ti ti-check text-white fs-6"></i></div>
                                            <p class="mb-0 text-muted">Karakter Mandiri & Disiplin</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-start gap-2">
                                            <div class="bg-success rounded-circle p-1 mt-1"><i class="ti ti-check text-white fs-6"></i></div>
                                            <p class="mb-0 text-muted">Integrasi Teknologi Belajar</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-start gap-2">
                                            <div class="bg-success rounded-circle p-1 mt-1"><i class="ti ti-check text-white fs-6"></i></div>
                                            <p class="mb-0 text-muted">Budaya Lingkungan Sekolah</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="alur" class="py-5 bg-custom-light rounded-5 mx-2 mx-lg-4 shadow-sm">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="section-title">Alur Pendaftaran Online</h2>
                <p class="text-muted mx-auto" style="max-width: 500px;">Kami mempermudah proses pendaftaran dengan sistem satu pintu yang bisa diakses dari mana saja.</p>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-3 col-md-6">
                    <div class="step-box text-center">
                        <div class="step-icon mx-auto"><i class="ti ti-user-plus fs-1"></i></div>
                        <h5 class="fw-bold mb-3">1. Buat Akun</h5>
                        <p class="small text-muted mb-0">Lakukan registrasi awal untuk mendapatkan akses masuk ke sistem pendaftaran.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-box text-center">
                        <div class="step-icon mx-auto"><i class="ti ti-file-text fs-1"></i></div>
                        <h5 class="fw-bold mb-3">2. Isi Formulir</h5>
                        <p class="small text-muted mb-0">Lengkapi biodata calon siswa dan unggah dokumen persyaratan yang diminta.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-box text-center">
                        <div class="step-icon mx-auto"><i class="ti ti-credit-card fs-1"></i></div>
                        <h5 class="fw-bold mb-3">3. Pembayaran</h5>
                        <p class="small text-muted mb-0">Bayar biaya pendaftaran melalui transfer bank dan unggah bukti bayarnya.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-box text-center">
                        <div class="step-icon mx-auto"><i class="ti ti-confetti fs-1"></i></div>
                        <h5 class="fw-bold mb-3">4. Selesai</h5>
                        <p class="small text-muted mb-0">Ikuti ujian seleksi sesuai jadwal dan pantau pengumuman di akun Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="berita" class="py-5 my-5">
        <div class="container py-lg-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5 gap-3">
                <div class="text-center text-md-start">
                    <h2 class="section-title">Kabar & Kegiatan Terbaru</h2>
                    <p class="text-muted mb-0">Ikuti perkembangan dan keseruan aktivitas di sekolah kami.</p>
                </div>
                <a href="#" class="btn btn-outline-success rounded-pill px-4">Lihat Semua Berita</a>
            </div>
            <div class="row g-4">
                <?php for($i=1; $i<=3; $i++): 
                    $judul = getSetting($conn, "berita_{$i}_judul");
                    $isi = getSetting($conn, "berita_{$i}_isi");
                ?>
                <div class="col-lg-4 animate__animated animate__fadeInUp">
                    <div class="news-card">
                        <div class="news-img">
                            <img src="assets/img/berita_<?= $i ?>.jpg?v=<?= $v ?>" onerror="this.src='https://placehold.co/800x600?text=Aktivitas+Sekolah'">
                        </div>
                        <div class="p-4">
                            <div class="d-flex mb-3">
                                <span class="badge bg-light text-success border border-success-subtle px-3 py-2">Terbaru</span>
                            </div>
                            <h5 class="fw-bold text-dark mb-3 leading-tight"><?= !empty($judul) ? $judul : 'Kegiatan Belajar Mengajar' ?></h5>
                            <p class="text-muted small mb-4"><?= !empty($isi) ? (strlen($isi) > 100 ? substr($isi, 0, 100).'...' : $isi) : 'Kami berkomitmen memberikan pendidikan terbaik untuk putra-putri Anda.' ?></p>
                            <a href="#" class="text-success fw-bold text-decoration-none small">Baca Selengkapnya <i class="ti ti-chevron-right fs-6"></i></a>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-5 mt-5" style="border-radius: 60px 60px 0 0;">
        <div class="container pt-4">
            <div class="row g-5">
                <div class="col-lg-5">
                    <h3 class="fw-bold text-white mb-4">ISMUBA</h3>
                    <p class="opacity-50" style="max-width: 400px;">SMP Muhammadiyah Cisauk merupakan institusi pendidikan yang berfokus pada integrasi Ilmu Pengetahuan dan Karakter Keislaman.</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="text-white opacity-50 hover-opacity-100 fs-4"><i class="ti ti-brand-facebook"></i></a>
                        <a href="#" class="text-white opacity-50 hover-opacity-100 fs-4"><i class="ti ti-brand-instagram"></i></a>
                        <a href="#" class="text-white opacity-50 hover-opacity-100 fs-4"><i class="ti ti-brand-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-bold mb-4">Navigasi</h6>
                    <ul class="list-unstyled opacity-50 small d-grid gap-2">
                        <li><a href="#beranda" class="text-white text-decoration-none">Beranda</a></li>
                        <li><a href="#visimisi" class="text-white text-decoration-none">Visi & Misi</a></li>
                        <li><a href="#alur" class="text-white text-decoration-none">Alur Pendaftaran</a></li>
                        <li><a href="login.php" class="text-white text-decoration-none">Masuk</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="fw-bold mb-4">Hubungi Kami</h6>
                    <ul class="list-unstyled opacity-50 small d-grid gap-3">
                        <li class="d-flex gap-3">
                            <i class="ti ti-map-pin fs-5 text-success"></i>
                            <span>Jl. Raya Cisauk No. 123, Kabupaten Tangerang, Banten.</span>
                        </li>
                        <li class="d-flex gap-3">
                            <i class="ti ti-phone fs-5 text-success"></i>
                            <span>(021) 1234-5678 / 0812-3456-7890</span>
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="my-5 opacity-10">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <p class="text-center small opacity-50 mb-0">&copy; 2026 SMP Muhammadiyah Cisauk. All Rights Reserved.</p>
                <div class="small opacity-50">Developed with ❤️ for Education</div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Efek navbar saat scroll
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                document.getElementById('mainNavbar').classList.add('scrolled');
            } else {
                document.getElementById('mainNavbar').classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>