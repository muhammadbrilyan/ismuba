<?php
// Pastikan user_id diambil dari session yang valid
$user_id = $_SESSION['user_id'] ?? 0; 

// ==========================================
// FITUR BARU: LOGIKA PROSES HAPUS BERKAS
// ==========================================
if (isset($_GET['hapus_id'])) {
    $id_hapus = mysqli_real_escape_string($conn, $_GET['hapus_id']);
    
    // Pastikan berkas benar-benar milik user yang sedang login & statusnya bukan Terverifikasi
    $cek_berkas = mysqli_query($conn, "SELECT nama_file, status_verifikasi FROM berkas WHERE id = '$id_hapus' AND user_id = '$user_id' LIMIT 1");
    
    if (mysqli_num_rows($cek_berkas) > 0) {
        $data_hapus = mysqli_fetch_assoc($cek_berkas);
        
        if (strtolower($data_hapus['status_verifikasi']) !== 'terverifikasi') {
            $nama_file_fisik = $data_hapus['nama_file'];
            $path_hapus = "../storage/berkas/" . $nama_file_fisik;
            
            // 1. Hapus file fisik dari direktori jika file tersebut ada
            if (file_exists($path_hapus)) {
                unlink($path_hapus);
            }
            
            // 2. Hapus record data dari database
            $query_hapus = mysqli_query($conn, "DELETE FROM berkas WHERE id = '$id_hapus' AND user_id = '$user_id'");
            
            if ($query_hapus) {
                echo "<script>alert('Berkas berhasil dihapus!'); window.location.href='index.php?page=berkas';</script>";
                exit;
            } else {
                echo "<script>alert('Gagal menghapus data berkas di database.'); window.location.href='index.php?page=berkas';</script>";
                exit;
            }
        } else {
            echo "<script>alert('Berkas yang sudah Terverifikasi tidak dapat dihapus!'); window.location.href='index.php?page=berkas';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Berkas tidak ditemukan atau Anda tidak memiliki akses.'); window.location.href='index.php?page=berkas';</script>";
        exit;
    }
}

// 1. Ambil data status global dari tabel pendaftar untuk sinkronisasi
$q_global = mysqli_query($conn, "SELECT status_verifikasi FROM pendaftar WHERE user_id = '$user_id'");
$d_global = mysqli_fetch_assoc($q_global);
$status_global = strtolower($d_global['status_verifikasi'] ?? '');

// 2. Ambil data berkas milik user ini
$q_berkas = mysqli_query($conn, "SELECT * FROM berkas WHERE user_id = '$user_id' ORDER BY id DESC");
?>

<style>
    /* Styling tambahan agar persis dengan Gambar 3 */
    .guide-card { border-radius: 15px; border: 1px solid #e9ecef; background-color: #f8f9fa; }
    .guide-title { font-size: 14px; font-weight: 700; color: #333; margin-bottom: 15px; text-transform: uppercase; letter-spacing: 0.5px; }
    .guide-list { padding-left: 0; list-style: none; }
    .guide-item { display: flex; align-items: flex-start; margin-bottom: 12px; }
    .guide-item i { color: #28a745; margin-right: 12px; font-size: 16px; margin-top: 2px; }
    .guide-text p { margin-bottom: 2px; font-size: 12px; font-weight: 600; color: #495057; }
    .guide-text style-sub { display: block; font-size: 11px; color: #6c757d; font-weight: 400; }
</style>

<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold"><i class="ti ti-folders me-2 text-success"></i>Dokumen & Berkas Pendukung</h4>
        <p class="text-muted small mb-0">Silakan unggah dokumen persyaratan pendaftaran di bawah ini secara lengkap.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card guide-card shadow-sm p-4 mb-4">
                <div class="guide-title"><i class="ti ti-info-circle me-1 text-success"></i> Alur Pengunggahan Berkas</div>
                <ul class="guide-list mb-0">
                    <li class="guide-item">
                        <i class="ti ti-circle-number-1"></i>
                        <div class="guide-text">
                            <p>Pilih Tipe Berkas</p>
                            <style-sub>Tentukan jenis berkas yang ingin diunggah pada form pilihan berkas.</style-sub>
                        </div>
                    </li>
                    <li class="guide-item">
                        <i class="ti ti-circle-number-2"></i>
                        <div class="guide-text">
                            <p>Unggah File Dokumen</p>
                            <style-sub>Pastikan file berformat <b>PDF/JPG/PNG</b> dengan ukuran maksimal <b>2MB</b>.</style-sub>
                        </div>
                    </li>
                    <li class="guide-item">
                        <i class="ti ti-circle-number-3"></i>
                        <div class="guide-text">
                            <p>Pantau Status Verifikasi</p>
                            <style-sub>Berkas diproses oleh Admin. Status akan berubah menjadi <b class="text-success">Terverifikasi</b> jika disetujui.</style-sub>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                <h6 class="fw-bold mb-3"><i class="ti ti-cloud-upload text-success me-1"></i> Unggah Berkas Baru</h6>
                <form action="proses_upload_berkas.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="refer_page" value="berkas">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Tipe Berkas / Dokumen</label>
                        <select name="tipe" class="form-select text-dark" required style="border-radius: 8px;">
                            <option value="" disabled selected>-- Pilih Tipe Berkas --</option>
                            <option value="Kartu Keluarga">Kartu Keluarga (KK)</option>
                            <option value="Ijazah / SKL">Ijazah / Surat Keterangan Lulus (SKL)</option>
                            <option value="Pas Foto">Pas Foto 3x4 Resmi</option>
                            <option value="Akte Kelahiran">Akte Kelahiran</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Pilih File Berkas</label>
                        <input type="file" name="file_berkas" class="form-control" required style="border-radius: 8px;" accept=".jpg,.jpeg,.png,.pdf">
                        <div class="form-text text-muted" style="font-size: 10px;">Format: .jpg, .jpeg, .png, .pdf (Maks. 2MB)</div>
                    </div>

                    <button type="submit" name="submit_berkas" class="btn btn-success w-100 rounded-pill fw-bold py-2 mt-2">
                        <i class="ti ti-upload me-1"></i> Mulai Unggah Berkas
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 15px;">
                <h6 class="fw-bold mb-3 text-primary"><i class="ti ti-list-check me-1"></i> Status Dokumen </h6>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>Tipe Berkas</th>
                                <th class="text-center">Status</th>
                                <th>Catatan Admin</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($q_berkas) === 0): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        <i class="ti ti-folder-off fs-2 mb-2 d-block text-light"></i>
                                        Belum ada dokumen yang diunggah. Silakan gunakan form unggah berkas di sebelah kiri.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php while ($b = mysqli_fetch_assoc($q_berkas)): ?>
                                    <tr>
                                        <td class="fw-bold text-dark"><?= htmlspecialchars($b['tipe_berkas']) ?></td>
                                        <td class="text-center">
                                            <?php 
                                                $st = $b['status_verifikasi'] ?? 'Proses';
                                                if (strtolower($st) == 'terverifikasi') {
                                                    echo '<span class="badge bg-success-subtle text-success rounded-pill px-3">Terverifikasi</span>';
                                                } elseif (strtolower($st) == 'tidak valid' || strtolower($st) == 'ditolak') {
                                                    echo '<span class="badge bg-danger-subtle text-danger rounded-pill px-3">Ditolak</span>';
                                                } else {
                                                    echo '<span class="badge bg-warning-subtle text-warning text-dark rounded-pill px-3">Diproses</span>';
                                                }
                                            ?>
                                        </td>
                                        <td class="text-muted" style="font-size: 11px;">
                                            <?= !empty($b['catatan_admin']) ? htmlspecialchars($b['catatan_admin']) : '-' ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <button type="button" class="btn btn-sm btn-outline-primary" 
                                                        style="border-radius: 6px;" 
                                                        onclick="lihatBerkas('<?= $b['nama_file'] ?>')">
                                                    <i class="ti ti-eye"></i> 
                                                </button>
                                                
                                                <?php if (strtolower($b['status_verifikasi']) !== 'terverifikasi'): ?>
                                                    <a href="index.php?page=berkas&hapus_id=<?= $b['id'] ?>" 
                                                       class="btn btn-sm btn-outline-danger" 
                                                       style="border-radius: 6px;"
                                                       onclick="return confirm('Apakah Anda yakin ingin menghapus berkas <?= htmlspecialchars($b['tipe_berkas']) ?> ini?')">
                                                        <i class="ti ti-trash"></i> 
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($status_global == 'tidak valid'): ?>
                    <div class="alert alert-danger border-0 mt-4 mb-0 d-flex p-3" style="border-radius: 10px;">
                        <i class="ti ti-alert-circle fs-4 me-2"></i>
                        <div class="small">
                            <strong>Perhatian Panitia:</strong> Salah satu atau seluruh berkas pendaftaran Anda dinyatakan <b>Tidak Valid</b>. Mohon periksa kembali catatan admin di samping berkas lalu unggah dokumen perbaikan yang sah.
                        </div>
                    </div>
                <?php elseif ($status_global == 'terverifikasi'): ?>
                    <div class="alert alert-success border-0 mt-4 mb-0 d-flex p-3" style="border-radius: 10px;">
                        <i class="ti ti-circle-check fs-4 me-2"></i>
                        <div class="small">
                            <strong>Selamat!</strong> Berkas administrasi Anda telah sepenuhnya <b>Terverifikasi</b> oleh panitia penerimaan siswa baru. Silakan lanjut ke langkah pembayaran jika belum dilakukan.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalLihat" tabindex="-1" aria-labelledby="modalLihatTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 15px; overflow: hidden;">
            <div class="modal-header bg-light border-0">
                <h6 class="modal-title fw-bold text-dark" id="modalLihatTitle">Pratinjau Dokumen</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4 bg-white">
                <div id="loadingPreview" class="py-4" style="display: none;">
                    <div class="spinner-border text-success" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted small mt-2">Sedang memuat berkas dokumen...</p>
                </div>
                
                <img id="imgPreview" src="" class="img-fluid rounded shadow-sm mb-2" style="max-height: 500px; object-fit: contain; display: none;">
                
                <iframe id="pdfPreview" src="" width="100%" height="500px" style="border: none; display: none; border-radius: 8px;"></iframe>
                
                <div id="msgError" class="alert alert-warning border-0 small my-3" style="display: none;">
                    <i class="ti ti-alert-triangle me-1"></i> Gagal memuat file fisik atau format tidak didukung.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function lihatBerkas(namaFile) {
    const imgPreview      = document.getElementById('imgPreview');
    const pdfPreview      = document.getElementById('pdfPreview');
    const msgError        = document.getElementById('msgError');
    const loadingPreview  = document.getElementById('loadingPreview');
    const modalTitle      = document.getElementById('modalLihatTitle');
    const modalElement    = document.getElementById('modalLihat');
    
    let modal = bootstrap.Modal.getOrCreateInstance(modalElement);

    imgPreview.style.display     = "none";
    pdfPreview.style.display     = "none";
    msgError.style.display       = "none";
    imgPreview.src               = "";
    pdfPreview.src               = "";
    
    loadingPreview.style.display = "block";

    const pathBerkas = "../storage/berkas/" + namaFile;
    const ekstensi   = namaFile.split('.').pop().toLowerCase();
    modalTitle.textContent = "Pratinjau: " + namaFile;
    
    modal.show();

    if (ekstensi === 'pdf') {
        loadingPreview.style.display = "none";
        pdfPreview.src = pathBerkas;
        pdfPreview.style.display = "block";
    } else if (ekstensi === 'jpg' || ekstensi === 'jpeg' || ekstensi === 'png') {
        const imgTester = new Image();
        imgTester.onload = () => {
            loadingPreview.style.display = "none";
            imgPreview.src = pathBerkas;
            imgPreview.style.display = "inline-block";
        };
        imgTester.onerror = () => {
            loadingPreview.style.display = "none";
            msgError.style.display = "block";
        };
        imgTester.src = pathBerkas;
    } else {
        loadingPreview.style.display = "none";
        msgError.style.display = "block";
    }
}
</script>