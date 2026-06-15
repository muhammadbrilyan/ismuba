<?php
// 1. AMBIL DATA PENGATURAN (Sisi Admin & User)
$query_pengaturan = mysqli_query($conn, "SELECT * FROM pengaturan LIMIT 1");
$data_set = mysqli_fetch_assoc($query_pengaturan);

// 2. Logika Update Status & Catatan Pembayaran (Sisi Admin)
if (isset($_POST['update_bayar'])) {
    $id_bayar = mysqli_real_escape_string($conn, $_POST['id_bayar']);
    $status_baru = mysqli_real_escape_string($conn, $_POST['status_bayar']); 
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan_admin']); 

    $query_update = "UPDATE pembayaran SET status_bayar = '$status_baru', catatan_admin = '$catatan' WHERE id = '$id_bayar'";
    $update = mysqli_query($conn, $query_update);

    if ($update) {
        echo "<script>alert('Data Pembayaran Berhasil Diperbarui!'); window.location.href = 'index.php?page=pembayaran';</script>";
    }
}

// 3. Logika Hapus Pembayaran (Sisi Admin)
if (isset($_POST['hapus_bayar'])) {
    $id_hapus = mysqli_real_escape_string($conn, $_POST['id_bayar']);
    
    // Ambil nama file untuk menghapus fisik file di folder storage agar hemat ruang
    $q_file = mysqli_query($conn, "SELECT bukti_transfer FROM pembayaran WHERE id = '$id_hapus'");
    $d_file = mysqli_fetch_assoc($q_file);
    if ($d_file) {
        $target_file = "../storage/pembayaran/" . $d_file['bukti_transfer'];
        if (file_exists($target_file)) { unlink($target_file); }
    }

    $query_hapus = "DELETE FROM pembayaran WHERE id = '$id_hapus'";
    if (mysqli_query($conn, $query_hapus)) {
        echo "<script>alert('Data Pembayaran Berhasil Dihapus!'); window.location.href = 'index.php?page=pembayaran';</script>";
    }
}

// --- LOGIKA ROLE CHECK ---
$role = $_SESSION['role'] ?? 'user'; 

if ($role == 'admin') {
    $keyword = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";
    $filter_status = isset($_GET['status_bayar']) ? mysqli_real_escape_string($conn, $_GET['status_bayar']) : "";

    $conditions = [];
    if (!empty($keyword)) $conditions[] = "pendaftar.nama_lengkap LIKE '%$keyword%'";
    if (!empty($filter_status)) $conditions[] = "pembayaran.status_bayar = '$filter_status'";

    $where_clause = count($conditions) > 0 ? " WHERE " . implode(" AND ", $conditions) : "";

    $query_pembayaran = "SELECT pembayaran.*, pendaftar.nama_lengkap 
                         FROM pembayaran 
                         JOIN pendaftar ON pembayaran.user_id = pendaftar.user_id 
                         $where_clause ORDER BY pembayaran.id DESC";
    $res_bayar = mysqli_query($conn, $query_pembayaran);
} else {
    $user_id = $_SESSION['user_id'];
    $res_bayar_user = mysqli_query($conn, "SELECT * FROM pembayaran WHERE user_id = '$user_id' ORDER BY id DESC");
}
?>

<div class="container-fluid">
    <?php if ($role == 'admin') : ?>
        <div class="card shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                    <h5 class="fw-bold text-success mb-0"><i class="ti ti-credit-card me-1"></i> Konfirmasi Pembayaran Siswa</h5>
                    <form action="index.php" method="GET" class="d-flex gap-2">
                        <input type="hidden" name="page" value="pembayaran">
                        <div class="input-group input-group-sm">
                            <select name="status_bayar" class="form-select" onchange="this.form.submit()">
                                <option value="">Semua Status</option>
                                <option value="Proses" <?= ($filter_status == 'Proses') ? 'selected' : '' ?>>Proses</option>
                                <option value="Lunas" <?= ($filter_status == 'Lunas') ? 'selected' : '' ?>>Lunas</option>
                                <option value="Tolak" <?= ($filter_status == 'Tolak') ? 'selected' : '' ?>>Tolak</option>
                            </select>
                            <input type="text" name="search" class="form-control" placeholder="Cari nama..." value="<?= htmlspecialchars($keyword) ?>">
                            <button class="btn btn-success" type="submit"><i class="ti ti-search"></i></button>
                        </div>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Nama Lengkap</th>
                                <th>Nominal</th>
                                <th class="text-center">Bukti</th>
                                <th>Status</th>
                                <th>Catatan Admin</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($res_bayar)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                <td class="fw-bold text-success">Rp <?= number_format($row['nominal'], 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary" onclick="previewBukti('../storage/pembayaran/<?= $row['bukti_transfer'] ?>')">
                                        <i class="ti ti-eye"></i>
                                    </button>
                                </td>
                                <td>
                                    <?php 
                                        $badge_class = 'bg-warning text-dark';
                                        if($row['status_bayar'] == 'Lunas') $badge_class = 'bg-success';
                                        if($row['status_bayar'] == 'Tolak') $badge_class = 'bg-danger';
                                    ?>
                                    <span class="badge rounded-pill <?= $badge_class ?>">
                                        <?= $row['status_bayar'] ?>
                                    </span>
                                </td>
                                <form method="POST">
                                <td>
                                    <input type="text" name="catatan_admin" class="form-control form-control-sm" placeholder="Alasan/Catatan..." value="<?= htmlspecialchars($row['catatan_admin'] ?? '') ?>">
                                </td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-center">
                                            <input type="hidden" name="id_bayar" value="<?= $row['id'] ?>">
                                            <select name="status_bayar" class="form-select form-select-sm" style="width: 100px;">
                                                <option value="Lunas" <?= $row['status_bayar'] == 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                                                <option value="Proses" <?= $row['status_bayar'] == 'Proses' ? 'selected' : '' ?>>Proses</option>
                                                <option value="Tolak" <?= $row['status_bayar'] == 'Tolak' ? 'selected' : '' ?>>Tolak</option>
                                            </select>
                                            <button type="submit" name="update_bayar" class="btn btn-sm btn-success"><i class="ti ti-check"></i></button>
                                        </form>
                                        <form method="POST" onsubmit="return confirm('Hapus riwayat pembayaran ini?')">
                                            <input type="hidden" name="id_bayar" value="<?= $row['id'] ?>">
                                            <button type="submit" name="hapus_bayar" class="btn btn-sm btn-danger"><i class="ti ti-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <?php else : ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm" style="border-radius: 15px; background: linear-gradient(45deg, #ffffff, #f8f9fa);">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-dark mb-3">Informasi Pembayaran Biaya Pendaftaran</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-white h-100">
                                    <small class="text-muted d-block mb-1">Bank Tujuan (<?= htmlspecialchars($data_set['nama_bank']) ?>)</small>
                                    <h4 class="fw-bold text-success mb-1"><?= $data_set['no_rekening'] ?></h4>
                                    <small class="fw-bold">a.n. <?= htmlspecialchars($data_set['atas_nama_rekening']) ?></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-white h-100">
                                    <small class="text-muted d-block mb-1">Jumlah yang Harus Dibayar</small>
                                    <h4 class="fw-bold text-primary mb-1">Rp <?= number_format($data_set['biaya_pendaftaran'], 0, ',', '.') ?></h4>
                                    <small class="text-muted">Biaya pendaftaran SPMB 2025/2026</small>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-warning mt-3 border-0 small" style="border-radius: 10px;">
                            <i class="ti ti-info-circle me-1"></i> Harap transfer sesuai nominal dan lampirkan bukti transfer di bawah ini.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-5">
                <div class="card shadow-sm border-0" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3"><i class="ti ti-upload me-1 text-success"></i> Upload Bukti Pembayaran</h6>
                        <form action="proses_upload.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="small fw-bold">Nominal Transfer (Rp)</label>
                                <input type="number" name="nominal" class="form-control bg-light" value="<?= $data_set['biaya_pendaftaran'] ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold">Pilih File Bukti (JPG, JPEG, PNG, PDF)</label>
                                <input type="file" name="bukti_transfer" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100 rounded-pill fw-bold">Kirim Bukti Pembayaran</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-7">
                <div class="card shadow-sm border-0" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 text-primary"><i class="ti ti-history me-1"></i> Riwayat Pembayaran</h6>
                        <div class="table-responsive">
                            <table class="table small table-hover">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Nominal</th>
                                        <th>Status</th>
                                        <th>Catatan Admin</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($u = mysqli_fetch_assoc($res_bayar_user)): ?>
                                    <tr class="align-middle">
                                        <td><?= date('d/m/Y', strtotime($u['tgl_bayar'])) ?></td>
                                        <td class="fw-bold">Rp <?= number_format($u['nominal'], 0, ',', '.') ?></td>
                                        <td>
                                            <?php 
                                                $u_badge = 'bg-warning text-dark';
                                                if($u['status_bayar'] == 'Lunas') $u_badge = 'bg-success';
                                                if($u['status_bayar'] == 'Tolak') $u_badge = 'bg-danger';
                                            ?>
                                            <span class="badge rounded-pill <?= $u_badge ?>">
                                                <?= $u['status_bayar'] ?>
                                            </span>
                                        </td>
                                        <td><small class="text-muted"><?= htmlspecialchars($u['catatan_admin'] ?? '-') ?></small></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="previewBukti('../storage/pembayaran/<?= $u['bukti_transfer'] ?>')">
                                                <i class="ti ti-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="modalBuktiTransfer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Bukti Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-4">
                <div id="previewContainer">
                    </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function previewBukti(path) {
    const container = document.getElementById('previewContainer');
    const ext = path.split('.').pop().toLowerCase();
    
    if (ext === 'pdf') {
        container.innerHTML = `<iframe src="${path}" width="100%" height="500px"></iframe>`;
    } else {
        container.innerHTML = `<img src="${path}" class="img-fluid rounded shadow-sm" style="max-height: 70vh; object-fit: contain;">`;
    }
    
    var myModal = new bootstrap.Modal(document.getElementById('modalBuktiTransfer'));
    myModal.show();
}
</script>