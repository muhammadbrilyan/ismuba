<?php
// Koneksi dan Session sudah diasumsikan ada di index.php atau di atas file ini
$user_id = $_SESSION['user_id'];

// Ambil data pendaftar jika sudah pernah mengisi
$query = mysqli_query($conn, "SELECT * FROM pendaftar WHERE user_id = '$user_id'");
$data = mysqli_fetch_assoc($query);

// Jika data kosong (pendaftar baru), kita buat array kosong agar tidak error
if (!$data) {
    $data = [];
}
?>

<div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="border-radius: 20px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4"><i class="ti ti-forms me-2 text-primary"></i>Formulir Biodata Pendaftar</h5>
        <hr>

        <form action="proses_formulir.php" method="POST">
            
            <div class="mb-5">
                <h6 class="fw-bold text-uppercase text-success mb-3">A. DATA PRIBADI</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small text-muted">Nama Lengkap (Sesuai Ijazah)</label>
                        <input type="text" name="nama_lengkap" class="form-control" 
                               value="<?= isset($data['nama_lengkap']) ? htmlspecialchars($data['nama_lengkap']) : ''; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small text-muted">NISN</label>
                        <input type="text" name="nisn" class="form-control" 
                               value="<?= isset($data['nisn']) ? htmlspecialchars($data['nisn']) : ''; ?>" 
                               placeholder="Contoh: 0081234567">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small text-muted">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control" 
                               value="<?= isset($data['tempat_lahir']) ? htmlspecialchars($data['tempat_lahir']) : ''; ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small text-muted">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" 
                               value="<?= isset($data['tanggal_lahir']) ? $data['tanggal_lahir'] : ''; ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small text-muted">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select">
                            <?php $jk = isset($data['jenis_kelamin']) ? $data['jenis_kelamin'] : ''; ?>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" <?= ($jk == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="Perempuan" <?= ($jk == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted">Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control" rows="2"><?= isset($data['alamat']) ? htmlspecialchars($data['alamat']) : ''; ?></textarea>
                </div>
            </div>

            <div class="mb-5">
                <h6 class="fw-bold text-uppercase text-success mb-3">B. DATA ASAL SEKOLAH</h6>
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-bold small text-muted">Nama Sekolah Asal</label>
                        <input type="text" name="asal_sekolah" class="form-control" placeholder="Contoh: SDN Cisauk"
                               value="<?= isset($data['asal_sekolah']) ? htmlspecialchars($data['asal_sekolah']) : ''; ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small text-muted">NPSN Sekolah Asal</label>
                        <input type="text" name="npsn_sekolah" class="form-control" placeholder="20616873"
                               value="<?= isset($data['npsn_sekolah']) ? htmlspecialchars($data['npsn_sekolah']) : ''; ?>">
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold small text-muted">Alamat Sekolah Asal</label>
                        <input type="text" name="alamat_sekolah" class="form-control" placeholder="Jl. Raya Cisauk, Tangerang Selatan"
                               value="<?= isset($data['alamat_sekolah']) ? htmlspecialchars($data['alamat_sekolah']) : ''; ?>">
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h6 class="fw-bold text-uppercase text-success mb-3">C. DATA ORANG TUA / WALI</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small text-muted">Nama Ayah / Wali</label>
                        <input type="text" name="nama_ayah" class="form-control" 
                               value="<?= isset($data['nama_ayah']) ? htmlspecialchars($data['nama_ayah']) : ''; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small text-muted">No. WhatsApp Orang Tua</label>
                        <input type="text" name="no_hp_ortu" class="form-control" 
                               value="<?= isset($data['no_hp_ortu']) ? htmlspecialchars($data['no_hp_ortu']) : ''; ?>" placeholder="081234567890">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold small text-muted">Nama Ibu Kandung</label>
                        <input type="text" name="nama_ibu" class="form-control" 
                               value="<?= isset($data['nama_ibu']) ? htmlspecialchars($data['nama_ibu']) : ''; ?>">
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-end">
                <button type="submit" name="simpan_formulir" class="btn btn-success px-5 rounded-pill">
                    <i class="ti ti-device-floppy me-1"></i> Simpan Biodata
                </button>
            </div>
        </form>
    </div>
</div>