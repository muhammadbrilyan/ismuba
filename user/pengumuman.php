<?php
// 1. AMBIL DATA KELULUSAN & KELAS
$query_status = mysqli_query($conn, "SELECT s.status_lulus, pk.nama_kelas 
                                     FROM ujian_seleksi s
                                     LEFT JOIN penempatan_kelas pk ON s.user_id = pk.user_id
                                     WHERE s.user_id = '$user_id'");

$status_lulus = 'Proses';
$kelas = '';

if ($query_status && mysqli_num_rows($query_status) > 0) {
    $data_status = mysqli_fetch_assoc($query_status);
    $status_lulus = $data_status['status_lulus'] ?? 'Proses';
    $kelas = $data_status['nama_kelas'] ?? ''; 
}

// 2. AMBIL PENGUMUMAN UMUM
$tgl_skrg = date('Y-m-d');
$query_umum = mysqli_query($conn, "SELECT * FROM pengumuman 
                                   WHERE status = 'Aktif' 
                                   AND tanggal_publish <= '$tgl_skrg' 
                                   AND tanggal_expired >= '$tgl_skrg' 
                                   ORDER BY tanggal_publish DESC");
?>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<div class="mb-4">
    <h4 class="fw-bold text-success mb-0">Pusat Pengumuman</h4>
    <p class="text-muted small">Informasi resmi hasil seleksi SMP Muhammadiyah 1 Cisauk.</p>
</div>

<div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4 animate__animated animate__fadeInUp">
    <?php if ($status_lulus == 'Lulus') : ?>
        <div class="card-body p-0 text-center">
            <div class="selebrasi-header p-5 text-white position-relative">
                <div class="position-relative" style="z-index: 2;">
                    <div class="animate__animated animate__bounceInDown animate__delay-1s">
                        <div class="bg-white d-inline-flex p-4 rounded-circle shadow-lg mb-4 text-success">
                            <i class="ti ti-trophy" style="font-size: 5rem;"></i>
                        </div>
                    </div>
                    <h1 class="fw-bolder animate__animated animate__zoomIn animate__delay-1s">SELAMAT!</h1>
                    <h3 class="fw-bold mb-3">Alhamdulillah, Kamu Lulus!</h3>
                    <p class="lead px-md-5 opacity-90">
                        Selamat bergabung menjadi bagian dari keluarga besar <strong>SMP Muhammadiyah 1 Cisauk</strong>. Perjuanganmu membuahkan hasil yang membanggakan!
                    </p>
                </div>
                <div class="confetti-bg"></div>
            </div>
            
            <div class="p-4 bg-white animate__animated animate__fadeInUp animate__delay-2s">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="p-4 border-dashed rounded-4 bg-success-subtle border-success shadow-sm mb-3">
                            <small class="text-success d-block text-uppercase fw-bolder mb-2" style="letter-spacing: 2px;">Ruang Belajar Kamu</small>
                            <h2 class="fw-bold text-success mb-0">
                                <i class="ti ti-door-enter me-2"></i><?= !empty($kelas) ? 'KELAS '.strtoupper($kelas) : 'PLOT KELAS SEDANG DISIAPKAN' ?>
                            </h2>
                        </div>
                        <p class="text-muted small italic">"Pendidikan adalah tiket ke masa depan, hari esok dimiliki oleh orang-orang yang mempersiapkannya hari ini."</p>
                    </div>
                </div>
            </div>
        </div>

        <script>
            // Efek Ledakan Confetti saat halaman dibuka
            var duration = 5 * 1000;
            var animationEnd = Date.now() + duration;
            var defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 0 };

            function randomInRange(min, max) {
              return Math.random() * (max - min) + min;
            }

            var interval = setInterval(function() {
              var timeLeft = animationEnd - Date.now();
              if (timeLeft <= 0) return clearInterval(interval);
              var particleCount = 50 * (timeLeft / duration);
              confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 } }));
              confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 } }));
            }, 250);
        </script>

    <?php elseif ($status_lulus == 'Tidak Lulus') : ?>
        <div class="card-body p-5 text-center">
            <div class="animate__animated animate__headShake">
                <div class="bg-light d-inline-flex p-4 rounded-circle mb-4 text-danger shadow-sm">
                    <i class="ti ti-heart-half-filled" style="font-size: 4rem;"></i>
                </div>
            </div>
            <h3 class="fw-bold text-dark">Jangan Berkecil Hati, Teman!</h3>
            <p class="text-muted px-md-5 mb-4">
                Terima kasih sudah berjuang dengan hebat. Meski saat ini belum bisa bergabung di SMP Muhammadiyah 1 Cisauk, percayalah masih banyak jalan menuju sukses. Satu pintu tertutup, ribuan pintu lain sedang menantimu. Tetap semangat dan terus belajar!
            </p>
            <div class="badge bg-secondary-subtle text-secondary px-4 py-2 rounded-pill fw-bold">HASIL SELEKSI: BELUM LULUS</div>
        </div>

    <?php else : ?>
        <div class="card-body p-5 text-center">
            <div class="loading-animation mb-4">
                <div class="spinner-grow text-success" role="status" style="width: 3rem; height: 3rem;"></div>
            </div>
            <h4 class="fw-bold">Sedang Menghitung Hasil...</h4>
            <p class="text-muted mb-0">Panitia sedang merekapitulasi nilai terbaikmu. <br>Pantau terus halaman ini ya!</p>
        </div>
    <?php endif; ?>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4 animate__animated animate__fadeIn animate__delay-3s">
    <h6 class="fw-bold mb-4 text-dark d-flex align-items-center">
        <span class="bg-success text-white p-2 rounded-3 me-2"><i class="ti ti-news"></i></span>
        Pengumuman Umum
    </h6>
    
    <?php if ($query_umum && mysqli_num_rows($query_umum) > 0) : ?>
        <?php while ($row = mysqli_fetch_assoc($query_umum)) : 
            $color = ($row['kategori'] == 'Penting') ? 'danger' : (($row['kategori'] == 'Jadwal') ? 'success' : 'primary');
        ?>
        <div class="d-flex mb-4 border-bottom pb-4 last-child-border-0">
            <div class="me-3">
                <span class="badge bg-<?= $color ?>-subtle text-<?= $color ?> rounded-pill px-2" style="font-size: 10px;">
                    <?= $row['kategori'] ?>
                </span>
            </div>
            <div class="w-100">
                <div class="d-flex justify-content-between align-items-start mb-1">
                    <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($row['judul']) ?></h6>
                    <small class="text-muted small"><?= date('d M Y', strtotime($row['tanggal_publish'])) ?></small>
                </div>
                <p class="text-secondary small mb-0 mt-2" style="line-height: 1.6;">
                    <?= nl2br(htmlspecialchars($row['isi_pengumuman'])) ?>
                </p>
            </div>
        </div>
        <?php endwhile; ?>
    <?php else : ?>
        <div class="text-center py-4">
            <p class="text-muted small mb-0">Belum ada informasi tambahan saat ini.</p>
        </div>
    <?php endif; ?>
</div>

<style>
    .selebrasi-header {
        background: linear-gradient(135deg, #198754 0%, #20c997 100%);
        min-height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .border-dashed {
        border: 2px dashed #198754 !important;
    }
    .last-child-border-0:last-child { border-bottom: 0 !important; margin-bottom: 0 !important; padding-bottom: 0 !important; }
    .bg-success-subtle { background-color: #e6f4ea !important; }
    .confetti-bg {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background-image: url('https://www.transparenttextures.com/patterns/confetti.png');
        opacity: 0.1;
    }
    .opacity-90 { opacity: 0.9; }
</style>