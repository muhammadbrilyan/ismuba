<?php
// =========================================================================
// 1. LOGIKA UPDATE KELULUSAN (Tetap Sama)
// =========================================================================
if (isset($_POST['update_status_lulus'])) {
    $id_user = mysqli_real_escape_string($conn, $_POST['id_user']);
    $status_baru = mysqli_real_escape_string($conn, $_POST['status_lulus']);
    
    $update = mysqli_query($conn, "UPDATE ujian_seleksi SET status_lulus = '$status_baru' WHERE user_id = '$id_user'");
    
    if ($update) {
        echo "<script>alert('Status berhasil diperbarui!'); window.location='index.php?page=kelulusan';</script>";
    }
}

// =========================================================================
// 2. QUERY AMBIL DATA & STATISTIK
// =========================================================================
$query = "SELECT p.user_id, p.nama_lengkap, u.no_peserta, 
                 s.status_lulus, s.nilai_btq, s.nilai_literasi, 
                 s.nilai_wawancara_murid, s.nilai_wawancara_wali
          FROM pendaftar p
          JOIN ujian u ON p.user_id = u.user_id
          LEFT JOIN ujian_seleksi s ON p.user_id = s.user_id
          WHERE p.status_verifikasi = 'Terverifikasi' AND u.status_kehadiran = 'Hadir'
          ORDER BY p.nama_lengkap ASC";
$result = mysqli_query($conn, $query);

$lulus = 0; $proses = 0; $gagal = 0;
$data_array = [];
if ($result) {
    while($row = mysqli_fetch_assoc($result)) {
        $status_item = $row['status_lulus'] ?? 'Proses';
        if($status_item == 'Lulus') $lulus++;
        elseif($status_item == 'Tidak Lulus') $gagal++;
        else $proses++;
        
        $data_array[] = $row;
    }
}
?>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-success text-white">
            <div class="card-body p-3 d-flex align-items-center">
                <div class="rounded-circle bg-white bg-opacity-25 p-3 me-3"><i class="ti ti-user-check fs-4"></i></div>
                <div>
                    <h6 class="mb-0 opacity-75 small">TOTAL LULUS</h6>
                    <h3 class="fw-bold mb-0"><?= $lulus ?></h3>
                </div>
            </div>
        </div>
    </div>
    </div>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="ti ti-search text-muted"></i></span>
                    <input type="text" id="searchInput" class="form-control bg-light border-0" placeholder="Cari Nama atau No. Peserta...">
                </div>
            </div>
            <div class="col-md-4">
                <select id="filterStatus" class="form-select bg-light border-0">
                    <option value="all">Semua Status</option>
                    <option value="Lulus">Lulus</option>
                    <option value="Proses">Proses</option>
                    <option value="Tidak Lulus">Tidak Lulus</option>
                </select>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 py-3 mt-2">
        <h6 class="fw-bold mb-0">Daftar Hasil Seleksi</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tableKelulusan">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">No. Peserta</th>
                        <th>Nama Calon Murid</th>
                        <th class="text-center">Rata-rata</th>
                        <th class="text-center">Status</th>
                        <th class="text-center pe-4" style="width: 200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php if (count($data_array) > 0) : ?>
                        <?php foreach ($data_array as $row) : 
                            $nilai_total = ($row['nilai_btq'] ?? 0) + ($row['nilai_literasi'] ?? 0) + ($row['nilai_wawancara_murid'] ?? 0) + ($row['nilai_wawancara_wali'] ?? 0);
                            $rata2 = $nilai_total / 4;
                            $status_skrg = $row['status_lulus'] ?? 'Proses';
                            
                            $badge = "bg-warning-subtle text-warning border border-warning"; 
                            if($status_skrg == 'Lulus') $badge = "bg-success-subtle text-success border border-success";
                            if($status_skrg == 'Tidak Lulus') $badge = "bg-danger-subtle text-danger border border-danger";
                        ?>
                        <tr class="data-row" 
                            data-search="<?= strtolower($row['nama_lengkap'] . ' ' . $row['no_peserta']) ?>" 
                            data-status="<?= $status_skrg ?>">
                            
                            <td class="ps-4 fw-bold text-success"><?= $row['no_peserta'] ?></td>
                            <td class="nama-siswa">
                                <div class="fw-bold"><?= htmlspecialchars($row['nama_lengkap']) ?></div>
                                <small class="text-muted">ID: #<?= $row['user_id'] ?></small>
                            </td>
                            <td class="text-center fw-bold text-primary"><?= number_format($rata2, 2) ?></td>
                            <td class="text-center">
                                <span class="badge rounded-pill <?= $badge ?> px-3">
                                    <?= $status_skrg ?>
                                </span>
                            </td>
                            <td class="text-center pe-4">
                                <form method="POST" class="d-flex gap-1 justify-content-center">
                                    <input type="hidden" name="id_user" value="<?= $row['user_id'] ?>">
                                    <select name="status_lulus" class="form-select form-select-sm" style="width: 120px;">
                                        <option value="Lulus" <?= $status_skrg == 'Lulus' ? 'selected' : '' ?>>Lulus</option>
                                        <option value="Proses" <?= $status_skrg == 'Proses' ? 'selected' : '' ?>>Proses</option>
                                        <option value="Tidak Lulus" <?= $status_skrg == 'Tidak Lulus' ? 'selected' : '' ?>>Tidak Lulus</option>
                                    </select>
                                    <button type="submit" name="update_status_lulus" class="btn btn-sm btn-success shadow-sm">
                                        <i class="ti ti-check"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr id="noData"><td colspan="5" class="text-center p-5 text-muted">Data tidak ditemukan.</td></tr>
                    <?php endif; ?>
                    <tr id="emptySearch" style="display:none;"><td colspan="5" class="text-center p-5 text-muted">Pencarian tidak ditemukan.</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const filterStatus = document.getElementById('filterStatus');
    const tableRows = document.querySelectorAll('.data-row');
    const emptySearch = document.getElementById('emptySearch');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusTerm = filterStatus.value;
        let hasVisibleRow = false;

        tableRows.forEach(row => {
            const rowSearchData = row.getAttribute('data-search');
            const rowStatusData = row.getAttribute('data-status');

            const matchesSearch = rowSearchData.includes(searchTerm);
            const matchesStatus = (statusTerm === 'all' || rowStatusData === statusTerm);

            if (matchesSearch && matchesStatus) {
                row.style.display = '';
                hasVisibleRow = true;
            } else {
                row.style.display = 'none';
            }
        });

        // Tampilkan pesan jika tidak ada hasil
        emptySearch.style.display = hasVisibleRow ? 'none' : '';
    }

    searchInput.addEventListener('input', filterTable);
    filterStatus.addEventListener('change', filterTable);
});
</script>