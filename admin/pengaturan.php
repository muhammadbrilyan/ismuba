<?php
// 1. Ambil Data Profil Sekolah
$q_profil = mysqli_query($conn, "SELECT * FROM profil_sekolah LIMIT 1");
$profil = mysqli_fetch_assoc($q_profil);

if (!$profil) {
    $profil = [
        'nama_sekolah' => '', 'npsn' => '', 'alamat' => '', 
        'telepon' => '', 'email' => '', 'logo' => '',
        'rekening_pembayaran' => '', 'atas_nama_rekening' => ''
    ];
}

// 2. Ambil Data Pengaturan (Periode & Biaya)
$q_setting = mysqli_query($conn, "SELECT * FROM pengaturan LIMIT 1");
$setting = mysqli_fetch_assoc($q_setting);

if (!$setting) {
    $setting = [
        'tahun_ajaran' => '', 'kuota_siswa' => '', 
        'tgl_buka' => '', 'tgl_tutup' => '', 'biaya_pendaftaran' => '',
        'nama_bank' => '', 'no_rekening' => '', 'atas_nama_rekening' => '',
        'status_pendaftaran' => 'Tutup'
    ];
}

// 3. Ambil Data Jadwal Ujian Global (Untuk Tab Lokasi & Ujian)
$q_u   = mysqli_query($conn, "SELECT * FROM ujian ORDER BY id ASC LIMIT 1");
$d_u   = mysqli_fetch_assoc($q_u);

// Format datetime-local memerlukan format: YYYY-MM-DDTHH:MM
$val_j = (!empty($d_u['jadwal_ujian'])) ? date('Y-m-d\TH:i', strtotime($d_u['jadwal_ujian'])) : '';
?>

<style>
    .nav-settings .nav-link {
        color: #6c757d;
        border: none;
        border-bottom: 3px solid transparent;
        padding: 10px 20px;
        font-weight: 500;
    }
    .nav-settings .nav-link.active {
        color: #198754 !important;
        background: none;
        border-bottom-color: #198754;
    }
    .card-settings {
        border-radius: 15px;
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
</style>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Pengaturan Sistem</h4>
            <p class="text-muted small">Konfigurasi sekolah, periode, dan akun admin</p>
        </div>
        <button type="submit" form="form-utama" name="simpan_pengaturan" class="btn btn-success rounded-pill px-4">
            <i class="ti ti-device-floppy me-2"></i> Simpan Perubahan
        </button>
    </div>

    <?php if(isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4" role="alert">
            <i class="ti ti-circle-check me-2"></i> Pengaturan berhasil diperbarui!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card card-settings">
        <div class="card-header bg-white pt-3">
            <ul class="nav nav-tabs nav-settings border-0" id="settingTab" role="tablist">
                <li class="nav-item"><button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button">Info Sekolah</button></li>
                <li class="nav-item"><button class="nav-link" id="periode-tab" data-bs-toggle="tab" data-bs-target="#periode" type="button">Periode SPMB</button></li>
                <li class="nav-item"><button class="nav-link" id="ujian-tab" data-bs-toggle="tab" data-bs-target="#ujian" type="button">Lokasi & Jadwal Ujian</button></li>
                <li class="nav-item"><button class="nav-link" id="admin-tab" data-bs-toggle="tab" data-bs-target="#admin" type="button">Manajemen Admin</button></li>
                <li class="nav-item"><button class="nav-link" id="biaya-tab" data-bs-toggle="tab" data-bs-target="#biaya" type="button">Biaya Pendaftaran</button></li>
                <li class="nav-item"><button class="nav-link" id="backup-tab" data-bs-toggle="tab" data-bs-target="#backup" type="button">Sistem & Backup</button></li>
            </ul>
        </div>

        <div class="card-body p-4">
            <form id="form-utama" action="proses_pengaturan.php" method="POST" enctype="multipart/form-data">
                <div class="tab-content" id="myTabContent">

                    <div class="tab-pane fade show active" id="info" role="tabpanel">
                        <h6 class="fw-bold mb-3 text-success">Informasi Sekolah</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nama Sekolah</label>
                                <input type="text" name="nama_sekolah" class="form-control" value="<?= htmlspecialchars($profil['nama_sekolah']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">NPSN</label>
                                <input type="text" name="npsn" class="form-control" value="<?= htmlspecialchars($profil['npsn']) ?>">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($profil['alamat']) ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nomor Telepon</label>
                                <input type="text" name="telepon" class="form-control" value="<?= htmlspecialchars($profil['telepon']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Email Sekolah</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($profil['email']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Logo Sekolah</label>
                                <input type="file" name="logo" class="form-control" accept="image/*">
                                <?php if($profil['logo']): ?>
                                    <div class="mt-2 small text-muted">Logo saat ini: <?= $profil['logo'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="periode" role="tabpanel">
                        <h6 class="fw-bold mb-3 text-success">Pengaturan Periode SPMB</h6>
                        <div class="row g-3">
                            <div class="col-md-12 mb-2">
                                <div class="p-3 bg-light rounded border">
                                    <label class="form-label small fw-bold d-block text-dark">Status Pendaftaran (Master Switch)</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status_pendaftaran" id="st1" value="Buka" <?= ($setting['status_pendaftaran'] == 'Buka') ? 'checked' : '' ?>>
                                        <label class="form-check-label text-success fw-bold" for="st1">BUKA</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status_pendaftaran" id="st2" value="Tutup" <?= ($setting['status_pendaftaran'] == 'Tutup') ? 'checked' : '' ?>>
                                        <label class="form-check-label text-danger fw-bold" for="st2">TUTUP</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Tahun Ajaran</label>
                                <input type="text" name="tahun_ajaran" class="form-control" value="<?= htmlspecialchars($setting['tahun_ajaran']) ?>" placeholder="Contoh: 2025/2026">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Kuota Siswa Diterima</label>
                                <input type="number" name="kuota_siswa" class="form-control" value="<?= $setting['kuota_siswa'] ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Tgl Buka Pendaftaran</label>
                                <input type="date" name="tgl_buka" class="form-control" value="<?= $setting['tgl_buka'] ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Tgl Tutup Pendaftaran</label>
                                <input type="date" name="tgl_tutup" class="form-control" value="<?= $setting['tgl_tutup'] ?>">
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="ujian" role="tabpanel">
                        <h6 class="fw-bold mb-3 text-success">Lokasi & Jadwal Ujian Seleksi</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Tanggal & Waktu Ujian</label>
                                <input type="datetime-local" name="jadwal_ujian" class="form-control" value="<?= $val_j ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Lokasi Ujian</label>
                                <input type="text" name="lokasi_ujian" class="form-control" value="<?= htmlspecialchars($d_u['lokasi_ujian'] ?? '') ?>" placeholder="Contoh: Gedung SMP Muhammadiyah Cisauk">
                            </div>
                            
                            <div class="col-12 mt-4">
                                <div class="alert alert-warning py-2 small">
                                    <i class="ti ti-alert-triangle me-1"></i> Perubahan pada jadwal dan lokasi ini akan langsung terupdate di <strong>Kartu Ujian</strong> seluruh siswa.
                                </div>
                                <button type="submit" name="simpan_jadwal" class="btn btn-success rounded-pill px-4">
                                    <i class="ti ti-calendar-check me-2"></i> Update Jadwal Global
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="admin" role="tabpanel">
                        <h6 class="fw-bold mb-3 text-success">Manajemen Admin Sistem</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Username Admin</label>
                                <input type="text" name="admin_username" class="form-control" placeholder="Username baru/lama">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Nama Lengkap</label>
                                <input type="text" name="admin_nama" class="form-control" placeholder="Nama Admin">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Password (Isi jika ingin ganti)</label>
                                <input type="password" name="admin_password" class="form-control" placeholder="******">
                            </div>
                            <div class="col-12 mt-3 text-end">
                                <button type="submit" name="simpan_admin" class="btn btn-dark rounded-pill px-4">Simpan / Tambah Admin</button>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="biaya" role="tabpanel">
                        <h6 class="fw-bold mb-3 text-success">Biaya & Informasi Rekening Tujuan</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Biaya Pendaftaran (Rp)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">Rp</span>
                                    <input type="number" name="biaya_pendaftaran" class="form-control" value="<?= $setting['biaya_pendaftaran'] ?>" placeholder="Contoh: 350000">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nama Bank Tujuan</label>
                                <input type="text" name="nama_bank" class="form-control" value="<?= htmlspecialchars($setting['nama_bank'] ?? '') ?>" placeholder="Contoh: Bank BSI / BRI / Mandiri">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nomor Rekening</label>
                                <input type="text" name="no_rekening" class="form-control" value="<?= htmlspecialchars($setting['no_rekening'] ?? '') ?>" placeholder="Masukkan nomor rekening">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Atas Nama Rekening (a.n)</label>
                                <input type="text" name="atas_nama_rekening" class="form-control" value="<?= htmlspecialchars($setting['atas_nama_rekening'] ?? '') ?>" placeholder="Masukkan nama pemilik rekening">
                            </div>
                            <div class="col-12 mt-3">
                                <div class="alert alert-info py-2 small mb-0">
                                    <i class="ti ti-info-circle me-1"></i> Data di atas akan muncul pada halaman <strong>Pembayaran Siswa</strong> sebagai instruksi transfer pendaftaran.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="backup" role="tabpanel">
                        <h6 class="fw-bold mb-3 text-success">Sistem & Backup</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="card border-0 bg-light p-3 h-100">
                                    <h6 class="fw-bold"><i class="ti ti-database-export me-2 text-success"></i>Backup Database</h6>
                                    <p class="small text-muted">Unduh seluruh data sistem dalam format SQL untuk keamanan data berkala.</p>
                                    <a href="proses_pengaturan.php?aksi=backup" class="btn btn-success btn-sm rounded-pill px-4 align-self-start">
                                        <i class="ti ti-download me-1"></i> Download SQL
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Script untuk mengingat tab yang aktif setelah reload (Optional tapi Bagus)
    document.addEventListener("DOMContentLoaded", function(){
        var hash = window.location.hash;
        if (hash) {
            var triggerEl = document.querySelector('button[data-bs-target="' + hash + '"]');
            if (triggerEl) {
                bootstrap.Tab.getInstance(triggerEl).show();
            }
        }
    });
</script>