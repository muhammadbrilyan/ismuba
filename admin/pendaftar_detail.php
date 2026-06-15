<?php
// 1. Ambil ID dari URL dan sanitasi
$id = mysqli_real_escape_string($conn, $_GET['id']);

// 2. Logika Update Status Global & Sinkronisasi Berkas
if (isset($_POST['update_status_berkas'])) {
    $status_baru = mysqli_real_escape_string($conn, $_POST['status_verifikasi']);
    
    mysqli_begin_transaction($conn);

    try {
        // A. Update status di tabel pendaftar
        $query_pendaftar = "UPDATE pendaftar SET status_verifikasi = '$status_baru' WHERE id = '$id'";
        mysqli_query($conn, $query_pendaftar);

        // B. Ambil user_id untuk sinkronisasi ke tabel berkas
        $q_uid = mysqli_query($conn, "SELECT user_id FROM pendaftar WHERE id = '$id'");
        $d_uid = mysqli_fetch_assoc($q_uid);
        $u_id  = $d_uid['user_id'];

        // C. Sinkronisasi status ke SEMUA berkas milik user tersebut
        // Menggunakan $status_baru agar nilainya sama ('Terverifikasi', 'Proses', atau 'Tidak Valid')
        $query_berkas = "UPDATE berkas SET status_verifikasi = '$status_baru' WHERE user_id = '$u_id'";
        
        if (!mysqli_query($conn, $query_berkas)) {
            throw new Exception(mysqli_error($conn));
        }

        mysqli_commit($conn);
        echo "<script>alert('Status Pendaftar & Berkas berhasil diperbarui!'); window.location='index.php?page=pendaftar_detail&id=$id';</script>";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "<script>alert('Gagal: " . $e->getMessage() . "');</script>";
    }
}

// 3. Logika Update Catatan Admin per Berkas
if (isset($_POST['simpan_catatan'])) {
    $id_berkas = mysqli_real_escape_string($conn, $_POST['id_berkas']);
    $catatan   = mysqli_real_escape_string($conn, $_POST['catatan']);

    $q_catatan = "UPDATE berkas SET catatan_admin = '$catatan' WHERE id = '$id_berkas'";
    if (mysqli_query($conn, $q_catatan)) {
        echo "<script>alert('Catatan berhasil disimpan!'); window.location='index.php?page=pendaftar_detail&id=$id';</script>";
    }
}

// 4. Query ambil data lengkap pendaftar untuk ditampilkan
$query = mysqli_query($conn, "SELECT * FROM pendaftar WHERE id = '$id'");
$d = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$d) {
    echo "<div class='alert alert-danger'>Data pendaftar tidak ditemukan.</div>";
    exit;
}

// Fungsi bantu untuk menghindari error jika kolom database kosong / null
function cek_data($val) {
    return (isset($val) && trim($val) !== '') ? htmlspecialchars($val) : '-';
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Detail Pendaftar: <?= cek_data($d['nama_lengkap']) ?></h4>
        <p class="text-muted small">ID Pendaftaran: #<?= $d['id'] ?></p>
    </div>
    <a href="?page=pendaftar" class="btn btn-secondary btn-sm rounded-pill px-3">
        <i class="ti ti-arrow-left"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-success"><i class="ti ti-user me-1"></i> Informasi Biodata</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless align-middle mb-0">
                    <tr><td width="180" class="text-muted small">No Pendaftaran</td><td>: <?= cek_data($d['no_pendaftaran']) ?></td></tr>
                    <tr><td class="text-muted small">Nama Lengkap</td><td class="fw-bold">: <?= cek_data($d['nama_lengkap']) ?></td></tr>
                    <tr><td class="text-muted small">NISN</td><td>: <?= cek_data($d['nisn']) ?></td></tr>
                    <tr><td class="text-muted small">Asal Sekolah</td><td>: <?= cek_data($d['asal_sekolah'] ?? $d['sekolah_asal'] ?? null) ?></td></tr>
                    <tr><td class="text-muted small">NPSN Sekolah</td><td>: <?= cek_data($d['npsn_sekolah'] ?? $d['npsn'] ?? null) ?></td></tr>
                    <tr><td class="text-muted small">Alamat Sekolah</td><td>: <?= cek_data($d['alamat_sekolah'] ?? null) ?></td></tr>
                    <tr><td class="text-muted small">Jenis Kelamin</td><td>: <?= cek_data($d['jenis_kelamin']) ?></td></tr>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-success"><i class="ti ti-file-upload me-1"></i> Berkas Lampiran & Catatan</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th class="ps-4">Jenis Berkas</th>
                                <th>Nama File</th>
                                <th width="250">Catatan Admin</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $u_id = $d['user_id'];
                            $q_berkas = mysqli_query($conn, "SELECT * FROM berkas WHERE user_id = '$u_id'");
                            if(mysqli_num_rows($q_berkas) > 0):
                                while($b = mysqli_fetch_assoc($q_berkas)):
                                    $path_file = '../storage/berkas/' . $b['nama_file'];
                                    $ext = strtolower(pathinfo($b['nama_file'], PATHINFO_EXTENSION));
                            ?>
                                <tr>
                                    <td class="ps-4 fw-bold small"><?= cek_data($b['tipe_berkas'] ?? $b['jenis_berkas'] ?? null) ?></td>
                                    <td class="text-muted small"><?= cek_data($b['nama_file']) ?></td>
                                    <td>
                                        <form method="POST" class="input-group input-group-sm">
                                            <input type="hidden" name="id_berkas" value="<?= $b['id'] ?>">
                                            <input type="text" name="catatan" class="form-control" placeholder="Beri catatan..." value="<?= htmlspecialchars($b['catatan_admin'] ?? '') ?>">
                                            <button class="btn btn-primary" type="submit" name="simpan_catatan">
                                                <i class="ti ti-check"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3" 
                                                onclick="previewFile('<?= htmlspecialchars($path_file) ?>', '<?= $ext ?>', '<?= htmlspecialchars(addslashes($b['tipe_berkas'] ?? $b['jenis_berkas'] ?? '')) ?>')">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; else: ?>
                                <tr><td colspan="4" class="text-center py-4 text-muted small">Belum ada berkas.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-body p-4 text-center">
                <h6 class="fw-bold text-muted mb-3">Status Verifikasi</h6>
                <?php 
                $status = $d['status_verifikasi'] ?? 'Proses';
                // Penyesuaian warna badge dengan label baru
                $badge_class = ($status == 'Terverifikasi') ? 'bg-success' : (($status == 'Tidak Valid') ? 'bg-danger' : 'bg-warning text-dark');
                ?>
                <span class="badge <?= $badge_class ?> py-2 px-4 rounded-pill fs-6 mb-4"><?= strtoupper($status) ?></span>
                
                <form method="POST" class="text-start mt-2">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Ubah Status Global:</label>
                        <select name="status_verifikasi" class="form-select">
                            <option value="Proses" <?= ($status == 'Proses') ? 'selected' : '' ?>>Proses</option>
                            <option value="Terverifikasi" <?= ($status == 'Terverifikasi') ? 'selected' : '' ?>>Terverifikasi</option>
                            <option value="Tidak Valid" <?= ($status == 'Tidak Valid') ? 'selected' : '' ?>>Tidak Valid</option>
                        </select>
                        <p class="text-muted extra-small mt-2" style="font-size: 10px;">* Mengubah status di sini akan mengubah status semua berkas lampiran secara otomatis.</p>
                    </div>
                    <button type="submit" name="update_status_berkas" class="btn btn-success w-100 fw-bold rounded-pill shadow-sm">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPreview" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="modalTitle">Preview Berkas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-0">
                <div id="previewContent" class="p-3"></div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function previewFile(url, ext, title) {
    const content = document.getElementById('previewContent');
    const modalTitle = document.getElementById('modalTitle');
    const modalElement = document.getElementById('modalPreview');
    const myModal = new bootstrap.Modal(modalElement);
    
    modalTitle.innerText = "Preview: " + title;
    content.innerHTML = ""; 

    if (['jpg', 'jpeg', 'png', 'gif'].includes(ext.toLowerCase())) {
        content.innerHTML = `<img src="${url}" class="img-fluid rounded shadow-sm" style="max-height: 500px;">`;
    } else if (ext.toLowerCase() === 'pdf') {
        content.innerHTML = `<iframe src="${url}" width="100%" height="500px" style="border: none;"></iframe>`;
    } else {
        content.innerHTML = `<div class="py-5"><p class="text-muted">Preview tidak tersedia untuk format ini.</p></div>`;
    }
    myModal.show();
}
</script>