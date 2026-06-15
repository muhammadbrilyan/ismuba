<?php
// 1. KONEKSI DATABASE
$config_path = __DIR__ . '/../config/database.php'; 
include_once $config_path;

// Pastikan session user_id tersedia
if (!isset($_SESSION['user_id'])) {
    die("Sesi berakhir, silakan login kembali.");
}

// Sinkronisasi variabel penamaan ID pengguna agar kompatibel dengan query lama dan baru
$id_user = $_SESSION['user_id']; 
$user_id = $_SESSION['user_id']; 

// =========================================================================
// STRATEGI VALIDASI ASLI (DIKEMBALIKAN & DI-SINKRONISASI PENUH)
// =========================================================================

// Ambil data status pembayaran terakhir untuk user ini
$sql_pembayaran = "SELECT status_bayar FROM pembayaran WHERE user_id = '$id_user' ORDER BY id DESC LIMIT 1";
$query_pembayaran = mysqli_query($conn, $sql_pembayaran);
$data_bayar = mysqli_fetch_assoc($query_pembayaran);

// Ambil status bayar asli (lunas/proses/tolak)
$status_pembayaran = isset($data_bayar['status_bayar']) ? trim($data_bayar['status_bayar']) : 'Belum Bayar';

// Query pemeriksaan berkas pending asli milik Anda
$sql_cek = "SELECT 
                status_verifikasi, 
                (SELECT COUNT(*) FROM berkas WHERE user_id = '$id_user' AND status_verifikasi != 'Terverifikasi') as berkas_pending
            FROM pendaftar 
            WHERE user_id = '$id_user'";

$query_cek = mysqli_query($conn, $sql_cek);

// Error Handling jika terjadi masalah struktur tabel
if (!$query_cek) {
    echo "<div class='container mt-5'><div class='alert alert-danger shadow-sm text-center'>
            <h5 class='fw-bold'><i class='ti ti-alert-triangle me-2'></i>Kesalahan Struktur Database</h5>
            <p>Sistem tidak menemukan kolom yang diperlukan. Error: <u>" . mysqli_error($conn) . "</u></p>
          </div></div>";
    return;
}

$status_akses   = mysqli_fetch_assoc($query_cek);
$status_global  = isset($status_akses['status_verifikasi']) ? trim($status_akses['status_verifikasi']) : 'Belum Daftar';
$berkas_pending = $status_akses['berkas_pending'] ?? 0;

// =========================================================================
// LOGIKA GERBANG BLOKIR AKSES ASLI (AKTIF KEMBALI)
// =========================================================================

// FUNGSI ASLI: Jika belum lunas, sekat akses kartu
if (strtolower($status_pembayaran) !== 'lunas') {
    echo "<div class='container mt-5'>
            <div class='card border-0 shadow-sm p-5 text-center' style='border-radius: 20px;'>
                <div class='bg-danger-subtle text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-4' style='width: 80px; height: 80px;'>
                    <i class='ti ti-lock fs-1' style='font-size: 35px;'></i>
                </div>
                <h4 class='fw-bold text-dark mb-2'>Akses Kartu Ujian Terkunci!</h4>
                <p class='text-muted small mb-4 mx-auto' style='max-width: 500px;'>
                    Maaf, Anda belum dapat melihat atau mencetak kartu ujian. Silakan selesaikan proses administrasi pembayaran pendaftaran Anda terlebih dahulu dan tunggu konfirmasi pembayaran dari pihak admin.
                </p>
                <div class='d-flex justify-content-center gap-2'>
                    <a href='index.php?page=pembayaran' class='btn btn-success rounded-pill px-4 fw-bold'>
                        <i class='ti ti-credit-card me-1'></i> Periksa Pembayaran
                    </a>
                </div>
            </div>
          </div>";
    return; 
}

// FUNGSI ASLI: Jika berkas belum terverifikasi sepenuhnya, sekat akses kartu
if (strtolower($status_global) !== 'terverifikasi' || $berkas_pending > 0) {
    echo "<div class='container mt-5'>
            <div class='card border-0 shadow-sm p-5 text-center' style='border-radius: 20px;'>
                <div class='bg-warning-subtle text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-4' style='width: 80px; height: 80px;'>
                    <i class='ti ti-file-alert fs-1 text-warning' style='font-size: 35px;'></i>
                </div>
                <h4 class='fw-bold text-dark mb-2'>Verifikasi Berkas Belum Selesai</h4>
                <p class='text-muted small mb-4 mx-auto' style='max-width: 500px;'>
                    Pembayaran Anda telah lunas, namun data profil pendaftaran atau berkas dokumen unggahan Anda masih dalam tahap peninjauan/belum sepenuhnya disetujui oleh tim verifikator.
                </p>
                <div class='d-flex justify-content-center gap-2'>
                    <a href='index.php?page=berkas' class='btn btn-warning text-dark rounded-pill px-4 fw-bold'>
                        <i class='ti ti-file-search me-1'></i> Periksa Status Berkas
                    </a>
                </div>
            </div>
          </div>";
    return;
}

// =========================================================================
// 2. QUERY UTAMA AMAN (Hanya dieksekusi jika lolos gerbang pembayaran & berkas)
// =========================================================================

// Ambil data dasar pendaftar
$query_pendaftar = mysqli_query($conn, "SELECT * FROM pendaftar WHERE user_id = '$id_user' LIMIT 1");
$data_pendaftar  = mysqli_fetch_assoc($query_pendaftar);

// Ambil data jadwal ujian secara aman
$query_ujian = mysqli_query($conn, "SELECT jadwal_ujian, lokasi_ujian FROM ujian ORDER BY id ASC LIMIT 1");
$data_ujian  = mysqli_fetch_assoc($query_ujian);

// Ambil data profil sekolah secara aman
$query_sekolah = mysqli_query($conn, "SELECT nama_sekolah, logo FROM profil_sekolah ORDER BY id ASC LIMIT 1");
$data_sekolah  = mysqli_fetch_assoc($query_sekolah);

// Ambil nama file pas foto dari tabel berkas secara spesifik tanpa filter verifikasi ketat
$query_foto = mysqli_query($conn, "SELECT nama_file FROM berkas WHERE user_id = '$id_user' AND (tipe_berkas = 'Pas Foto 3x4' OR tipe_berkas LIKE '%Foto%') ORDER BY id DESC LIMIT 1");
$data_foto  = mysqli_fetch_assoc($query_foto);

// =========================================================================
// 3. PENGATURAN PATH FOTO SISWA (Multi-Fallback System)
// =========================================================================
$nama_file  = $data_foto['nama_file'] ?? '';
$foto_siswa = "../assets/img/no-image.png"; 

if (!empty($nama_file)) {
    $opsi_1 = __DIR__ . "/../storage/berkas/" . $nama_file;
    $opsi_2 = __DIR__ . "/storage/berkas/" . $nama_file;

    if (file_exists($opsi_1)) {
        $foto_siswa = "../storage/berkas/" . $nama_file;
    } elseif (file_exists($opsi_2)) {
        $foto_siswa = "storage/berkas/" . $nama_file;
    } else {
        $foto_siswa = "../storage/berkas/" . $nama_file;
    }
}

// 4. LOGO SEKOLAH
$logo_raw = $data_sekolah['logo'] ?? '';
$logo_sekolah = (!empty($logo_raw)) ? ((strpos($logo_raw, '/') !== false) ? $logo_raw : "../assets/img/" . $logo_raw) : "../assets/img/logo-default.png";

// 5. FORMAT JADWAL
$jadwal_raw = $data_ujian['jadwal_ujian'] ?? '';
if (!empty($jadwal_raw)) {
    $jadwal_ts = strtotime($jadwal_raw);
    $tgl_ujian = ($jadwal_ts !== false) ? date('d F Y', $jadwal_ts) : $jadwal_raw;
    $jam_ujian = ($jadwal_ts !== false) ? date('H:i', $jadwal_ts) . ' WIB' : '-';
} else {
    $tgl_ujian = 'Belum ditentukan';
    $jam_ujian = 'Belum ditentukan';
}
?>

<style>
    .kartu-container {
        max-width: 800px;
        margin: 30px auto;
        padding: 40px;
        background: #fff;
        border: 2px solid #222;
        position: relative;
        font-family: 'Arial', sans-serif;
    }
    .kop-kartu {
        display: flex; align-items: center;
        border-bottom: 4px double #000;
        padding-bottom: 15px; margin-bottom: 25px;
    }
    .foto-3x4 {
        width: 113px; height: 151px;
        border: 1px solid #000; object-fit: cover;
        margin-top: 10px; background: #f8f9fa;
    }
    .watermark-bg {
        position: absolute; top: 50%; left: 50%;
        transform: translate(-50%, -50%) rotate(-30deg);
        font-size: 100px; font-weight: bold; color: rgba(0,0,0,0.03);
        z-index: 0; pointer-events: none;
    }
    @media print {
        .btn-print { display: none; }
        body * { visibility: hidden; }
        .kartu-container, .kartu-container * { visibility: visible; }
        .kartu-container { position: absolute; left: 0; top: 0; margin: 0; border: 1px solid #000; width: 100%; }
    }
</style>

<div class="container pb-5">
    <div class="text-end mb-3 btn-print">
        <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="ti ti-printer me-2"></i> Cetak Kartu Ujian
        </button>
    </div>

    <div class="kartu-container shadow">
        <div class="watermark-bg">ISMUBA</div>
        <div class="kop-kartu">
            <img src="<?= $logo_sekolah ?>" width="90" alt="Logo Sekolah">
            <div class="text-center w-100">
                <h5 class="fw-bold mb-0">PANITIA PENERIMAAN MURID BARU</h5>
                <h3 class="fw-bold mb-0"><?= strtoupper($data_sekolah['nama_sekolah'] ?? 'SMP MUHAMMADIYAH CISAUK') ?></h3>
                <p class="mb-0">Tahun Pelajaran 2026/2027</p>
            </div>
        </div>

        <h4 class="text-center fw-bold mb-4" style="text-decoration: underline;">KARTU PESERTA UJIAN SELEKSI</h4>

        <div class="row position-relative" style="z-index: 1;">
            <div class="col-8">
                <table class="table table-borderless">
                    <tr><td width="35%">No. Pendaftaran</td><td>: <strong><?= $data_pendaftar['no_pendaftaran'] ?? 'BELUM DIATUR' ?></strong></td></tr>
                    <tr><td>Nama Lengkap</td><td>: <span class="text-uppercase fw-bold"><?= $data_pendaftar['nama_lengkap'] ?? '-' ?></span></td></tr>
                    <tr><td>NISN</td><td>: <?= $data_pendaftar['nisn'] ?? '-' ?></td></tr>
                    <tr><td>Asal Sekolah</td><td>: <?= $data_pendaftar['asal_sekolah'] ?? '-' ?></td></tr>
                    <tr class="table-light"><td class="py-2 fw-bold">Jadwal Ujian</td><td class="py-2">: <span class="badge bg-success fs-6"><?= $tgl_ujian ?></span></td></tr>
                    <tr><td>Waktu Ujian</td><td>: <strong><?= $jam_ujian ?></strong></td></tr>
                    <tr><td>Lokasi</td><td>: <strong><?= $data_ujian['lokasi_ujian'] ?? 'Gedung SMP Muhammadiyah Cisauk' ?></strong></td></tr>
                </table>
            </div>
            <div class="col-4 text-center">
                <p class="mb-1 small">Pas Foto 3x4</p>
                <img src="<?= $foto_siswa ?>" class="foto-3x4 shadow-sm" alt="Foto Siswa">
                <div class="mt-4">
                    <p class="mb-0 small">Cisauk, <?= date('d M Y') ?></p>
                    <p class="small mb-4">Panitia SPMB,</p>
                    <div style="height: 40px;"></div> 
                    <p class="fw-bold mb-0">Adm. IsmuBa</p>
                </div>
            </div>
        </div>

        <div class="mt-5 border-top pt-3">
            <p class="small text-muted mb-0"><i>* Kartu ini wajib dibawa untuk melakukan presensi kepada panitia sebelum memasuki ruang ujian.</i></p>
            <p class="small text-muted mb-0"><i>* Berpakaian rapi, sopan, dan bersepatu menggunakan seragam sekolah asal (SD/MI).</i></p>
            <p class="small text-muted mb-0"><i>* Harap hadir 15 menit sebelum waktu ujian dimulai.</i></p>
        </div>
    </div>
</div>