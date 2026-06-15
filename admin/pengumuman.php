<?php
// --- A. LOGIKA SIMPAN PENGUMUMAN ---
if (isset($_POST['publikasikan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $kategori = $_POST['kategori'];
    $status = $_POST['status'];
    $tgl_p = $_POST['tgl_publish'];
    $tgl_e = $_POST['tgl_expired'];
    $isi = mysqli_real_escape_string($conn, $_POST['isi_pengumuman']);

    $query = "INSERT INTO pengumuman (judul, kategori, status, tanggal_publish, tanggal_expired, isi_pengumuman) 
              VALUES ('$judul', '$kategori', '$status', '$tgl_p', '$tgl_e', '$isi')";
    
    if(mysqli_query($conn, $query)){
        echo "<script>alert('Pengumuman berhasil dipublikasikan!'); window.location='index.php?page=pengumuman';</script>";
    }
}

// --- B. LOGIKA HAPUS ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pengumuman WHERE id_pengumuman = '$id'");
    echo "<script>window.location='index.php?page=pengumuman';</script>";
}
?>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Buat Pengumuman Baru</h5>
                <button class="btn btn-outline-success btn-sm rounded-pill px-3"><i class="ti ti-mail"></i> Kirim Notif Email</button>
            </div>
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Judul Pengumuman</label>
                    <input type="text" name="judul" class="form-control bg-light border-0" placeholder="Contoh: Jadwal Ujian Seleksi SPMB 2026" required>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Kategori</label>
                        <select name="kategori" class="form-select bg-light border-0">
                            <option value="Jadwal">Jadwal</option>
                            <option value="Penting">Penting</option>
                            <option value="Umum">Umum</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" class="form-select bg-light border-0">
                            <option value="Draft">Draft</option>
                            <option value="Aktif">Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Tanggal Publish</label>
                        <input type="date" name="tgl_publish" class="form-control bg-light border-0" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Tanggal Expired</label>
                        <input type="date" name="tgl_expired" class="form-control bg-light border-0" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Isi Pengumuman</label>
                    <textarea name="isi_pengumuman" class="form-control bg-light border-0" rows="6" placeholder="Tulis isi pengumuman di sini..." required></textarea>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="pin">
                    <label class="form-check-label small text-muted" for="pin">Pin di atas (pengumuman penting)</label>
                </div>
                <button type="submit" name="publikasikan" class="btn btn-success rounded-pill px-4 shadow-sm fw-bold"><i class="ti ti-send me-1"></i> Publikasikan</button>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3">Pengumuman Aktif</h5>
            <div class="overflow-auto" style="max-height: 600px;">
                <?php
                $list = mysqli_query($conn, "SELECT * FROM pengumuman ORDER BY id_pengumuman DESC");
                while ($p = mysqli_fetch_assoc($list)) :
                    $color = ($p['kategori'] == 'Jadwal') ? 'success' : (($p['kategori'] == 'Penting') ? 'danger' : 'primary');
                ?>
                <div class="border rounded-3 p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-<?= $color ?>-subtle text-<?= $color ?> rounded-pill px-2" style="font-size: 10px;"><?= $p['kategori'] ?></span>
                        <div class="dropdown">
                            <i class="ti ti-dots-vertical text-muted cursor-pointer" data-bs-toggle="dropdown"></i>
                            <ul class="dropdown-menu shadow border-0">
                                <li><a class="dropdown-item small text-danger" href="index.php?page=pengumuman&hapus=<?= $p['id_pengumuman'] ?>" onclick="return confirm('Hapus pengumuman ini?')">Hapus</a></li>
                            </ul>
                        </div>
                    </div>
                    <h6 class="fw-bold mb-1" style="font-size: 14px;"><?= $p['judul'] ?></h6>
                    <p class="text-muted mb-2" style="font-size: 12px;"><?= substr($p['isi_pengumuman'], 0, 100) ?>...</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted" style="font-size: 10px;"><i class="ti ti-calendar me-1"></i><?= date('d M Y', strtotime($p['tanggal_publish'])) ?></span>
                        <span class="badge <?= ($p['status'] == 'Aktif') ? 'bg-success' : 'bg-secondary' ?> px-2" style="font-size: 9px;"><?= $p['status'] ?></span>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>