<?php
// 1. AMBIL DATA PENGATURAN (Sinkronisasi dengan Sisi Admin)
$query_pengaturan = mysqli_query($conn, "SELECT * FROM pengaturan LIMIT 1");
$data_set = mysqli_fetch_assoc($query_pengaturan);

$biaya_pendaftaran = $data_set['biaya_pendaftaran'] ?? 0;
$nama_bank         = $data_set['nama_bank'] ?? 'Bank Belum Diatur';
$no_rekening       = $data_set['no_rekening'] ?? '-';
$atas_nama         = $data_set['atas_nama_rekening'] ?? '-';

// Bagian Logika Update di pembayaran.php
if (isset($_POST['update_bayar'])) {
    $id_bayar = mysqli_real_escape_string($conn, $_POST['id_bayar']);
    $status_baru = mysqli_real_escape_string($conn, $_POST['status_bayar']); 
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan_admin']); 

    // Pastikan 'status_bayar' and 'catatan_admin' sesuai dengan nama kolom di tabel pembayaran
    $query_update = "UPDATE pembayaran SET status_bayar = '$status_baru', catatan_admin = '$catatan' WHERE id = '$id_bayar'";
    if (mysqli_query($conn, $query_update)) {
        echo "<script>alert('Data Pembayaran Berhasil Diperbarui!'); window.location.href = 'index.php?page=pembayaran';</script>";
    }
}

// Logika Hapus Pembayaran
if (isset($_GET['hapus_id'])) {
    $id_hapus = mysqli_real_escape_string($conn, $_GET['hapus_id']);
    $u_id = $_SESSION['user_id'];
    
    $cek_dulu = mysqli_query($conn, "SELECT bukti_transfer, status_bayar FROM pembayaran WHERE id = '$id_hapus' AND user_id = '$u_id'");
    if (mysqli_num_rows($cek_dulu) > 0) {
        $row = mysqli_fetch_assoc($cek_dulu);
        
        if (strtolower($row['status_bayar']) !== 'lunas') {
            $file_bukti = $row['bukti_transfer'];
            if (file_exists("../storage/pembayaran/" . $file_bukti)) {
                unlink("../storage/pembayaran/" . $file_bukti);
            }
            
            mysqli_query($conn, "DELETE FROM pembayaran WHERE id = '$id_hapus' AND user_id = '$u_id'");
            echo "<script>alert('Data pembayaran berhasil dihapus!'); window.location.href = 'index.php?page=pembayaran';</script>";
        } else {
            echo "<script>alert('Data yang sudah Lunas tidak dapat dihapus!'); window.location.href = 'index.php?page=pembayaran';</script>";
        }
    }
    exit;
}

// Cek status kepemilikan pembayaran untuk user saat ini
$user_id = $_SESSION['user_id'] ?? 0;
$query_cek_bayar = mysqli_query($conn, "SELECT * FROM pembayaran WHERE user_id = '$user_id' ORDER BY id DESC LIMIT 1");
$data_pembayaran = mysqli_fetch_assoc($query_cek_bayar);
$status_bayar = $data_pembayaran['status_bayar'] ?? 'Belum Bayar';

// Ambil semua riwayat untuk tabel di bawah
$query_riwayat = mysqli_query($conn, "SELECT * FROM pembayaran WHERE user_id = '$user_id' ORDER BY id DESC");
?>

<div class="container-fluid mt-3">
    <div class="mb-4">
        <h4 class="fw-bold"><i class="ti ti-credit-card me-2 text-success"></i>Biaya Pendaftaran & Pembayaran</h4>
        <p class="text-muted small mb-0">Selesaikan administrasi pembayaran Anda untuk mengaktifkan kartu ujian seleksi masuk.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-4 text-white" style="border-radius: 20px; background: linear-gradient(135deg, #28a745, #1e7e34);">
                <small class="text-white-50 uppercase fw-bold d-block mb-1" style="font-size: 10px; letter-spacing: 1px;">TOTAL TAGIHAN</small>
                <h2 class="fw-black text-white mb-4">Rp <?= number_format($biaya_pendaftaran, 0, ',', '.') ?></h2>
                
                <div class="border-top border-white-10 pt-3 small">
                    <p class="mb-2"><i class="ti ti-building-bank me-2"></i> Bank Tujuan: <strong><?= htmlspecialchars($nama_bank) ?></strong></p>
                    <p class="mb-2"><i class="ti ti-credit-card me-2"></i> No. Rekening: <strong class="fs-4"><?= htmlspecialchars($no_rekening) ?></strong></p>
                    <p class="mb-0"><i class="ti ti-user me-2"></i> Atas Nama: <strong><?= htmlspecialchars($atas_nama) ?></strong></p>
                </div>
            </div>

            <?php if (strtolower($status_bayar) == 'proses'): ?>
                <div class="alert alert-warning border-0 shadow-sm p-3 mt-3 d-flex align-items-center" style="border-radius: 15px;">
                    <i class="ti ti-refresh fs-2 me-3 animate-spin"></i>
                    <div class="small">
                        <strong>Bukti Sedang Diperiksa!</strong><br>
                        Dokumen transfer Anda sedang diverifikasi admin. Mohon ditunggu dalam beberapa saat.
                    </div>
                </div>
            <?php elseif (strtolower($status_bayar) == 'lunas'): ?>
                <div class="alert alert-success border-0 shadow-sm p-3 mt-3 d-flex align-items-center" style="border-radius: 15px;">
                    <i class="ti ti-circle-check fs-2 me-3 text-success"></i>
                    <div class="small">
                        <strong>Pembayaran Selesai!</strong><br>
                        Sistem mendeteksi administrasi Anda sudah lunas terverifikasi. Terima kasih.
                    </div>
                </div>
            <?php else: ?>
                <form action="proses_upload_pembayaran.php" method="POST" enctype="multipart/form-data">
                    <div class="card border-0 shadow-sm p-4 mt-3" style="border-radius: 15px;">
                        <h6 class="fw-bold mb-3"><i class="ti ti-cloud-upload text-success me-1"></i> Konfirmasi Pembayaran</h6>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Nominal Transfer</label>
                            <input type="number" name="nominal" class="form-control" value="<?= $biaya_pendaftaran ?>" required style="border-radius: 8px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">File Bukti Transfer</label>
                            <input type="file" name="bukti_transfer" class="form-control" required style="border-radius: 8px;" accept=".jpg,.jpeg,.png,.pdf">
                            <div class="form-text text-muted" style="font-size: 10px;">Format: JPG, PNG, PDF (Maks. 2MB)</div>
                        </div>
                        <button type="submit" name="proses_upload_pembayaran" class="btn btn-success w-100 rounded-pill fw-bold py-2 mt-2">
                            <i class="ti ti-send me-1"></i> Kirim Bukti 
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 15px;">
                <h6 class="fw-bold mb-3 text-dark"><i class="ti ti-history me-1 text-success"></i> Riwayat </h6>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>Tanggal</th>
                                <th>Nominal</th>
                                <th class="text-center">Status</th>
                                <th>Catatan Admin</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($query_riwayat) > 0): ?>
                                <?php while ($r = mysqli_fetch_assoc($query_riwayat)): ?>
                                    <tr>
                                        <td><?= date('d/m/Y H:i', strtotime($r['tgl_bayar'])) ?></td>
                                        <td class="fw-bold">Rp <?= number_format($r['nominal'], 0, ',', '.') ?></td>
                                        <td class="text-center">
                                            <?php 
                                                $st = strtolower($r['status_bayar']);
                                                if ($st == 'lunas') echo '<span class="badge bg-success-subtle text-success rounded-pill px-3">Lunas</span>';
                                                elseif ($st == 'proses') echo '<span class="badge bg-warning-subtle text-warning text-dark rounded-pill px-3">Proses</span>';
                                                else echo '<span class="badge bg-danger-subtle text-danger rounded-pill px-3">Ditolak</span>';
                                            ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($r['catatan_admin'])): ?>
                                                <span class="text-dark fw-medium d-block" style="font-size: 11px; max-width: 180px; word-wrap: break-word;">
                                                    <i class="ti ti-info-circle text-muted me-1"></i> <?= htmlspecialchars($r['catatan_admin']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted italic" style="font-size: 11px;">Tidak ada catatan</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <button type="button" class="btn btn-sm btn-light" onclick="previewBukti('../storage/pembayaran/<?= $r['bukti_transfer'] ?>')">
                                                    <i class="ti ti-eye"></i>
                                                </button>
                                                <?php if (strtolower($r['status_bayar']) !== 'lunas'): ?>
                                                    <a href="index.php?page=pembayaran&hapus_id=<?= $r['id'] ?>" class="btn btn-sm btn-light text-danger" onclick="return confirm('Hapus riwayat pembayaran ini?')">
                                                        <i class="ti ti-trash"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (strtolower($status_bayar) == 'lunas'): ?>
                    <div class="alert alert-success border-0 shadow-sm p-3 mt-4 mb-0 d-flex align-items-center justify-content-between" style="border-radius: 12px; background-color: #e8f5e9;">
                        <div class="d-flex align-items-center">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="ti ti-circle-check fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-success mb-1" style="font-size: 13px;">Pembayaran Terverifikasi!</h6>
                                <p class="text-muted small mb-0" style="font-size: 11px;">Administrasi Anda telah lunas. Silahkan unduh atau cetak kartu ujian Anda.</p>
                            </div>
                        </div>
                        <a href="index.php?page=kartu_ujian" class="btn btn-success btn-sm rounded-pill px-3 fw-bold shadow-sm small">
                            <i class="ti ti-id me-1"></i> Lihat Kartu Ujian
                        </a>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBuktiTransfer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Bukti Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <div id="previewContainer"></div>
                <button type="button" class="btn btn-light mt-3 rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function previewBukti(path) {
    const container = document.getElementById('previewContainer');
    const ext = path.split('.').pop().toLowerCase();
    
    const modalEl = document.getElementById('modalBuktiTransfer');
    const modalInst = bootstrap.Modal.getOrCreateInstance(modalEl);
    
    container.innerHTML = (ext === 'pdf') ? `<iframe src="${path}" width="100%" height="400px" style="border:none; border-radius:10px;"></iframe>` : `<img src="${path}" class="img-fluid rounded shadow-sm">`;
    modalInst.show();
}
</script>