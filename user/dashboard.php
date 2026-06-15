<?php
// 1. Pastikan koneksi dan session tersedia
if (!isset($conn)) {
    include('../config/database.php'); 
}

if (!isset($user_id)) {
    session_start();
    $user_id = $_SESSION['user_id'] ?? 0;
}

// 2. Ambil data pendaftar dasar
$sql = "SELECT * FROM pendaftar WHERE user_id = '$user_id'";
$res = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($res);

$status_verif = $data['status_verifikasi'] ?? 'Belum Daftar';
$no_reg = $data['no_pendaftaran'] ?? 'BELUM GENERATE';

// --- SINKRONISASI STATUS UJIAN & KEHADIRAN ---
// Ambil status kehadiran dari tabel 'ujian'
$query_hadir = mysqli_query($conn, "SELECT status_kehadiran FROM ujian WHERE user_id = '$user_id' LIMIT 1");
$data_hadir = mysqli_fetch_assoc($query_hadir);
$is_hadir = ($data_hadir && $data_hadir['status_kehadiran'] == 'Hadir');

// Ambil hasil lulus dari tabel 'ujian_seleksi'
$query_hasil_ujian = mysqli_query($conn, "SELECT status_lulus FROM ujian_seleksi WHERE user_id = '$user_id' LIMIT 1");
$data_ujian = mysqli_fetch_assoc($query_hasil_ujian);
$status_lulus_ujian = $data_ujian['status_lulus'] ?? '';

// Ambil status pembayaran terakhir dari tabel pembayaran
$query_pembayaran = mysqli_query($conn, "SELECT status_bayar FROM pembayaran WHERE user_id = '$user_id' ORDER BY id DESC LIMIT 1");
$data_bayar = mysqli_fetch_assoc($query_pembayaran);
$status_bayar = $data_bayar['status_bayar'] ?? 'Belum Ada';

// 3. LOGIKA PROGRES STEPPER (Digital Stepper)
$step1 = true; 
$step2 = (!empty($data['nisn']) && !empty($data['tempat_lahir'])); 

$check_berkas = mysqli_query($conn, "SELECT id FROM berkas WHERE user_id = '$user_id' LIMIT 1");
$step3 = ($step2 && $check_berkas && mysqli_num_rows($check_berkas) > 0);
$step4 = ($step3 && $status_verif == 'Terverifikasi');

$step5 = ($step4 && $status_bayar == 'Lunas'); 
$step6 = ($step5 && $is_hadir); 
$step7 = ($step6 && !empty($status_lulus_ujian)); 
?>

<style>
    .step-wrapper { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; position: relative; }
    .step-item { flex: 1; text-align: center; position: relative; z-index: 1; }
    .step-item::after { content: ""; position: absolute; width: 100%; height: 2px; background: #e0e0e0; top: 15px; left: 50%; z-index: -1; }
    .step-item:last-child::after { content: none; }
    .step-icon { width: 30px; height: 30px; border-radius: 50%; background: #fff; border: 2px solid #e0e0e0; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: bold; color: #999; }
    .step-item.active .step-icon { background: #198754; border-color: #198754; color: #fff; }
    .step-item.active .step-text { color: #198754; font-weight: bold; }
    .step-text { font-size: 10px; text-transform: uppercase; color: #999; }
    
    .banner-reg { background: #2d5a3c; color: white; border-radius: 15px; padding: 20px; position: relative; overflow: hidden; }
    .banner-reg.bg-danger { background: #dc3545 !important; } 
    
    .status-badge-top { position: absolute; top: 20px; right: 20px; background: rgba(255,255,255,0.2); padding: 5px 15px; border-radius: 20px; font-size: 12px; border: 1px solid rgba(255,255,255,0.3); }
    .schedule-item { border-bottom: 1px dashed #eee; padding: 10px 0; }
    .schedule-item:last-child { border-bottom: none; }
</style>

<div class="mb-4">
    <h4 class="fw-bold">Beranda</h4>
    <p class="text-muted small">Selamat datang, <?= strtoupper($data['nama_lengkap'] ?? 'CALON SISWA') ?> — SPMB 2026/2027</p>
</div>

<div class="banner-reg shadow-sm mb-4 <?php 
    if ($status_verif == 'Tidak Valid' || $status_bayar == 'Tolak' || ($data_hadir && $data_hadir['status_kehadiran'] == 'Tidak Hadir') || $status_lulus_ujian == 'Tidak Lulus') {
        echo 'bg-danger';
    }
?>">
    <div class="status-badge-top">
        <i class="ti ti-info-circle me-1"></i> 
        <?php 
            if ($status_verif == 'Tidak Valid') echo "VERIFIKASI DATA ANDA DITOLAK";
            elseif ($status_bayar == 'Tolak') echo "PEMBAYARAN DITOLAK";
            elseif ($data_hadir && $data_hadir['status_kehadiran'] == 'Tidak Hadir') echo "SELEKSI GUGUR (ALPA)";
            elseif ($status_lulus_ujian == 'Tidak Lulus') echo "TIDAK LULUS SELEKSI";
            elseif ($status_lulus_ujian == 'Lulus') echo "SELAMAT! ANDA LULUS";
            elseif (!$step2) echo "Menunggu Pengisian Data";
            elseif (!$step4) echo "Proses Verifikasi Berkas";
            elseif (!$step5) echo "Menunggu Verifikasi Pembayaran";
            elseif (!$step6) echo "Menunggu Pelaksanaan Ujian";
            elseif (!$step7) echo "Ujian Selesai - Menunggu Kelulusan";
            else echo $status_verif;
        ?>
    </div>
    <small class="opacity-75">Nomor Pendaftaran Anda</small>
    <h2 class="fw-bold mb-1"><?= ($step2) ? $no_reg : '---' ?></h2>
    <p class="mb-0 small"><?= strtoupper($data['nama_lengkap'] ?? '-') ?> • <?= $data['asal_sekolah'] ?? '-' ?> • NISN: <?= $data['nisn'] ?? '-' ?></p>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px;">
            <h6 class="fw-bold mb-4">Progres Pendaftaran Anda</h6>
            <div class="step-wrapper">
                <?php 
                $steps = [1 => "Daftar Akun", 2 => "Isi Formulir", 3 => "Upload Berkas", 4 => "Verifikasi Berkas", 5 => "Verifikasi Pembayaran", 6 => "Ujian Seleksi", 7 => "Pengumuman"];
                $current_states = [$step1, $step2, $step3, $step4, $step5, $step6, $step7];
                foreach($steps as $i => $name): 
                    $isActive = $current_states[$i-1];
                ?>
                <div class="step-item <?= $isActive ? 'active' : '' ?>">
                    <div class="step-icon"><?= $isActive ? '<i class="ti ti-check"></i>' : $i ?></div>
                    <div class="step-text"><?= $name ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="alert <?php 
                if ($status_verif == 'Tidak Valid' || $status_bayar == 'Tolak' || ($data_hadir && $data_hadir['status_kehadiran'] == 'Tidak Hadir') || $status_lulus_ujian == 'Tidak Lulus') {
                    echo 'alert-danger';
                } else {
                    echo 'alert-light border';
                }
            ?> p-3 mb-0" style="border-radius: 12px;">
                <div class="d-flex align-items-center">
                    <i class="ti <?php 
                        if ($status_verif == 'Tidak Valid' || $status_bayar == 'Tolak' || ($data_hadir && $data_hadir['status_kehadiran'] == 'Tidak Hadir') || $status_lulus_ujian == 'Tidak Lulus') {
                            echo 'ti-circle-x text-danger';
                        } else {
                            echo 'ti-alert-circle text-warning';
                        }
                    ?> fs-4 me-2"></i>
                    <span class="small text-muted">
                        <?php if($status_verif == 'Tidak Valid'): ?>
                            <strong class="text-danger">Verifikasi Ditolak:</strong> Berkas Anda tidak valid. Silahkan cek menu Berkas untuk perbaikan.
                        <?php elseif($status_bayar == 'Tolak'): ?>
                            <strong class="text-danger">Pembayaran Ditolak:</strong> Bukti transfer Anda ditolak admin. Silahkan upload ulang bukti pembayaran yang valid.
                        <?php elseif($data_hadir && $data_hadir['status_kehadiran'] == 'Tidak Hadir'): ?>
                            <strong class="text-danger">Gugur Seleksi:</strong> Anda dinyatakan tidak hadir pada pelaksanaan ujian seleksi resmi.Harap hubungi admin untuk mengikuti ujian seleksi susulan
                        <?php elseif($status_lulus_ujian == 'Tidak Lulus'): ?>
                            <strong class="text-danger">Pengumuman Hasil:</strong> Mohon maaf, Anda dinyatakan <strong class="text-danger">Tidak Lulus</strong> seleksi gelombang ini. Tetap semangat!
                        <?php elseif($status_lulus_ujian == 'Lulus'): ?>
                            <strong class="text-success">Selamat!</strong> Anda dinyatakan <strong class="text-success">LULUS SELEKSI</strong>. Silahkan cek menu Pengumuman untuk melihat penempatan kelas anda.
                        <?php elseif(!$step2): ?>
                            Silahkan lengkapi <strong>Formulir Biodata</strong> untuk mendapatkan nomor pendaftaran.
                        <?php elseif(!$step3): ?>
                            Biodata tersimpan. Silahkan <strong>Upload Berkas</strong>.
                        <?php elseif(!$step4): ?>
                            Berkas Anda sedang diperiksa oleh panitia. Mohon tunggu 1-2 hari kerja.
                        <?php elseif(!$step5): ?>
                            Berkas Valid. Silahkan lakukan atau tunggu konfirmasi <strong>Pembayaran Pendaftaran</strong>.
                        <?php elseif(!$step6): ?>
                            Administrasi Selesai. Silahkan cetak <strong>Kartu Ujian</strong> dan ikuti <strong>Ujian Seleksi</strong> sesuai dengan jadwal yang ditentukan.
                        <?php else: ?>
                            Seluruh tahapan seleksi selesai. Silahkan pantau berkala menu <strong>Pengumuman</strong>.
                        <?php endif; ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px;">
            <h6 class="fw-bold mb-3">Ringkasan Data Pendaftaran</h6>
            <table class="table table-sm table-borderless mb-0">
                <tr class="small">
                    <td width="30%" class="text-muted py-2">No. Pendaftaran</td>
                    <td class="fw-bold text-success py-2"><?= ($step2) ? $no_reg : '<span class="badge bg-light text-muted">Lengkapi Formulir Terlebih Dahulu</span>' ?></td>
                </tr>
                <tr class="small">
                    <td class="text-muted py-2">Nama Lengkap</td>
                    <td class="py-2"><?= strtoupper($data['nama_lengkap'] ?? '-') ?></td>
                </tr>
                <tr class="small">
                    <td class="text-muted py-2">NISN</td>
                    <td class="py-2"><?= $data['nisn'] ?? '-' ?></td>
                </tr>
                <tr class="small">
                    <td class="text-muted py-2">Asal Sekolah</td>
                    <td class="py-2"><?= $data['asal_sekolah'] ?? '-' ?></td>
                </tr>
                <tr class="small">
                    <td class="text-muted py-2">NPSN Sekolah</td>
                    <td class="py-2"><?= $data['npsn_sekolah'] ?? '-' ?></td>
                </tr>
                <tr class="small">
                    <td class="text-muted py-2">Alamat Sekolah</td>
                    <td class="py-2"><?= $data['alamat_sekolah'] ?? '-' ?></td>
                </tr>
                <tr class="small">
                    <td class="text-muted py-2">Jenis Kelamin</td>
                    <td class="py-2"><?= $data['jenis_kelamin'] ?? '-' ?></td>
                </tr>
                <tr class="small">
                    <td class="text-muted py-2">Tanggal Daftar</td>
                    <td class="py-2"><?= isset($data['created_at']) ? date('d M Y', strtotime($data['created_at'])) : '-' ?></td>
                </tr>
                <tr class="small">
                    <td class="text-muted py-2">Status Berkas</td>
                    <td class="py-2">
                        <?php if($status_verif == 'Tidak Valid'): ?>
                            <span class="badge bg-danger-subtle text-danger px-3">Ditolak</span>
                        <?php elseif($step4): ?>
                            <span class="badge bg-success-subtle text-success px-3">Terverifikasi</span>
                        <?php elseif($step3): ?>
                            <span class="badge bg-warning-subtle text-warning px-3">Menunggu Verifikasi</span>
                        <?php else: ?>
                            <span class="badge bg-light text-muted px-3">Belum Upload</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr class="small">
                    <td class="text-muted py-2">Status Pembayaran</td>
                    <td class="py-2">
                        <?php if($status_bayar == 'Lunas'): ?>
                            <span class="badge bg-success-subtle text-success px-3">Lunas</span>
                        <?php elseif($status_bayar == 'Proses'): ?>
                            <span class="badge bg-warning-subtle text-warning px-3">Sedang Diverifikasi</span>
                        <?php elseif($status_bayar == 'Tolak'): ?>
                            <span class="badge bg-danger-subtle text-danger px-3">Ditolak</span>
                        <?php else: ?>
                            <span class="badge bg-light text-muted px-3">Belum Ada Data</span>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 mb-3" style="border-radius: 15px;">
            <h6 class="fw-bold mb-3 small">Notifikasi</h6>
            <?php if($data_hadir && $data_hadir['status_kehadiran'] == 'Tidak Hadir'): ?>
                 <div class="d-flex align-items-start mb-2">
                    <div class="bg-danger-subtle text-danger p-2 rounded me-2"><i class="ti ti-alert-triangle"></i></div>
                    <div>
                        <p class="mb-0 fw-bold" style="font-size: 11px;">Absensi: Tidak Hadir</p>
                        <small class="text-muted" style="font-size: 9px;">harap hubungi admin untuk mengikuti ujian seleksi susulan.</small>
                    </div>
                </div>
            <?php endif; ?>

            <?php if($status_lulus_ujian == 'Tidak Lulus'): ?>
                 <div class="d-flex align-items-start mb-2">
                    <div class="bg-danger-subtle text-danger p-2 rounded me-2"><i class="ti ti-circle-x"></i></div>
                    <div>
                        <p class="mb-0 fw-bold" style="font-size: 11px;">Hasil Seleksi: Tidak Lulus</p>
                        <small class="text-muted" style="font-size: 9px;">Jangan berkecil hati, coba lagi di gelombang berikutnya.</small>
                    </div>
                </div>
            <?php elseif($status_lulus_ujian == 'Lulus'): ?>
                 <div class="d-flex align-items-start mb-2">
                    <div class="bg-success-subtle text-success p-2 rounded me-2"><i class="ti ti-trophy"></i></div>
                    <div>
                        <p class="mb-0 fw-bold" style="font-size: 11px;">Hasil Seleksi: LULUS</p>
                        <small class="text-muted" style="font-size: 9px;">Selamat! Segera periksa berkas daftar ulang Anda.</small>
                    </div>
                </div>
            <?php endif; ?>

            <div class="mb-2">
                <?php if($status_verif == 'Tidak Valid'): ?>
                    <div class="d-flex align-items-start mb-3">
                        <div class="bg-danger-subtle text-danger p-2 rounded me-2"><i class="ti ti-circle-x fs-5"></i></div>
                        <div>
                            <p class="mb-0 fw-bold" style="font-size: 11px;">Verifikasi Ditolak</p>
                            <small class="text-muted" style="font-size: 9px;">Ada berkas yang tidak sesuai. Segera perbaiki di menu Berkas.</small>
                        </div>
                    </div>
                <?php elseif($status_bayar == 'Tolak'): ?>
                    <div class="d-flex align-items-start mb-3">
                        <div class="bg-danger-subtle text-danger p-2 rounded me-2"><i class="ti ti-wallet fs-5"></i></div>
                        <div>
                            <p class="mb-0 fw-bold" style="font-size: 11px;">Pembayaran Ditolak</p>
                            <small class="text-muted" style="font-size: 9px;">Bukti transfer tidak sah. Re-upload di menu Pembayaran.</small>
                        </div>
                    </div>
                <?php elseif(!$step2): ?>
                    <div class="d-flex align-items-start mb-3">
                        <div class="bg-warning-subtle text-warning p-2 rounded me-2"><i class="ti ti-edit fs-5"></i></div>
                        <div>
                            <p class="mb-0 fw-bold" style="font-size: 11px;">Formulir Belum Lengkap</p>
                            <small class="text-muted" style="font-size: 9px;">Lengkapi biodata Anda untuk mendapatkan nomor pendaftaran.</small>
                        </div>
                    </div>
                <?php elseif(!$step3): ?>
                    <div class="d-flex align-items-start mb-3">
                        <div class="bg-primary-subtle text-primary p-2 rounded me-2"><i class="ti ti-upload fs-5"></i></div>
                        <div>
                            <p class="mb-0 fw-bold" style="font-size: 11px;">Ayo Upload Berkas!</p>
                            <small class="text-muted" style="font-size: 9px;">Segera unggah scan KK, Ijazah, dan Foto Anda.</small>
                        </div>
                    </div>
                <?php elseif(!$step4): ?>
                    <div class="d-flex align-items-start mb-3">
                        <div class="bg-info-subtle text-info p-2 rounded me-2"><i class="ti ti-clock fs-5"></i></div>
                        <div>
                            <p class="mb-0 fw-bold" style="font-size: 11px;">Tahap Verifikasi</p>
                            <small class="text-muted" style="font-size: 9px;">Panitia sedang mengecek kelengkapan berkas Anda.</small>
                        </div>
                    </div>
                <?php elseif(!$step5): ?>
                    <div class="d-flex align-items-start mb-3">
                        <div class="bg-success-subtle text-success p-2 rounded me-2"><i class="ti ti-wallet fs-5"></i></div>
                        <div>
                            <p class="mb-0 fw-bold" style="font-size: 11px;">Pembayaran Tersedia</p>
                            <small class="text-muted" style="font-size: 9px;">Berkas disetujui. Silahkan lakukan pembayaran pendaftaran.</small>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="d-flex align-items-start mb-3">
                        <div class="bg-success-subtle text-success p-2 rounded me-2"><i class="ti ti-check fs-5"></i></div>
                        <div>
                            <p class="mb-0 fw-bold" style="font-size: 11px;">Administrasi Selesai</p>
                            <small class="text-muted" style="font-size: 9px;">Pantau jadwal ujian seleksi secara berkala.</small>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="alert alert-success border-0 shadow-sm" style="border-radius: 15px;">
            <h6 class="fw-bold small"><i class="ti ti-help-circle me-1"></i> Butuh Bantuan?</h6>
            <p class="mb-0" style="font-size: 11px;">Hubungi panitia melalui menu Bantuan jika ada kendala.</p>
        </div>
    </div>
</div>