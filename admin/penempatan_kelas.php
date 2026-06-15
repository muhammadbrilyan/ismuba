<?php
// 1. LOGIKA UPDATE PENEMPATAN KELAS (Tetap sama)
if (isset($_POST['set_kelas'])) {
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $kelas_baru = mysqli_real_escape_string($conn, $_POST['nama_kelas']);

    $ambil_nama = mysqli_query($conn, "SELECT nama_lengkap FROM pendaftar WHERE user_id = '$user_id'");
    $data_p = mysqli_fetch_assoc($ambil_nama);
    $nama_lengkap = mysqli_real_escape_string($conn, $data_p['nama_lengkap']);

    $sql = "INSERT INTO penempatan_kelas (user_id, nama_lengkap, nama_kelas) 
            VALUES ('$user_id', '$nama_lengkap', '$kelas_baru') 
            ON DUPLICATE KEY UPDATE nama_kelas = '$kelas_baru', nama_lengkap = '$nama_lengkap'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Siswa $nama_lengkap berhasil ditempatkan di kelas $kelas_baru'); window.location='index.php?page=penempatan_kelas';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan: " . mysqli_error($conn) . "');</script>";
    }
}

// 2. AMBIL DAFTAR KELAS & STATISTIK (Tetap sama)
$query_kelas = mysqli_query($conn, "SELECT k.*, 
    (SELECT COUNT(*) FROM penempatan_kelas pk 
     JOIN ujian_seleksi s ON pk.user_id = s.user_id 
     WHERE pk.nama_kelas = k.nama_kelas AND s.status_lulus = 'Lulus') as terisi 
    FROM kelas k");

$daftar_kelas = [];
while($k = mysqli_fetch_assoc($query_kelas)) { $daftar_kelas[] = $k; }

// 3. AMBIL DATA SISWA UNTUK TABEL
$query_siswa = mysqli_query($conn, "SELECT p.nama_lengkap, u.user_id, u.no_peserta, pk.nama_kelas,
                  ((COALESCE(s.nilai_btq,0) + COALESCE(s.nilai_literasi,0) + COALESCE(s.nilai_wawancara_murid,0) + COALESCE(s.nilai_wawancara_wali,0)) / 4) as rata_rata
          FROM pendaftar p
          JOIN ujian u ON p.user_id = u.user_id
          JOIN ujian_seleksi s ON p.user_id = s.user_id
          LEFT JOIN penempatan_kelas pk ON p.user_id = pk.user_id
          WHERE s.status_lulus = 'Lulus' 
          ORDER BY rata_rata DESC");

$data_siswa_all = [];
if ($query_siswa) {
    while($row = mysqli_fetch_assoc($query_siswa)) {
        $data_siswa_all[] = $row;
    }
}
?>

<div class="row mb-4">
    <div class="col-12 mb-3">
        <h4 class="fw-bold text-success">Manajemen Penempatan Kelas</h4>
        <p class="text-muted small">Kelola pembagian kelas berdasarkan hasil seleksi siswa.</p>
    </div>

    <?php if (empty($daftar_kelas)) : ?>
        <div class="col-12">
            <div class="alert alert-warning border-0 shadow-sm rounded-4">
                <p class="mb-0 small">Data kelas masih kosong di tabel <code>kelas</code>.</p>
            </div>
        </div>
    <?php else : ?>
        <?php foreach($daftar_kelas as $kls) : 
            $kuota = $kls['kuota'] > 0 ? $kls['kuota'] : 1; 
            $persen = ($kls['terisi'] / $kuota) * 100;
            $warna = ($persen >= 100) ? 'danger' : (($persen > 85) ? 'warning' : 'success');
        ?>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0">Kelas <?= $kls['nama_kelas'] ?></h6>
                        <span class="badge bg-<?= $warna ?>-subtle text-<?= $warna ?>" style="font-size: 11px;"><?= $kls['terisi'] ?>/<?= $kls['kuota'] ?></span>
                    </div>
                    <div class="progress" style="height: 6px; background-color: #f0f0f0;">
                        <div class="progress-bar bg-<?= $warna ?>" style="width: <?= $persen ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body">
        <div class="input-group">
            <span class="input-group-text bg-light border-0"><i class="ti ti-search text-muted"></i></span>
            <input type="text" id="searchInput" class="form-control bg-light border-0" placeholder="Cari Nama atau No. Peserta di semua kelas...">
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-white border-0 pt-3 pb-0">
        <ul class="nav nav-tabs border-0" id="classTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold border-0 text-muted" id="all-tab" data-bs-toggle="tab" data-bs-target="#tab-all" type="button" role="tab">Semua Siswa</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold border-0 text-danger" id="unplaced-tab" data-bs-toggle="tab" data-bs-target="#tab-unplaced" type="button" role="tab">Belum Diplot</button>
            </li>
            <?php foreach($daftar_kelas as $kls) : ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold border-0 text-primary" id="tab-<?= $kls['nama_kelas'] ?>-nav" data-bs-toggle="tab" data-bs-target="#tab-<?= str_replace('.', '', $kls['nama_kelas']) ?>" type="button" role="tab">Kelas <?= $kls['nama_kelas'] ?></button>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    
    <div class="tab-content" id="classTabContent">
        <?php 
        function renderTable($siswa_list, $filter_type, $filter_val, $daftar_kelas) {
            ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4" style="font-size: 11px;">NAMA SISWA</th>
                            <th class="text-center" style="font-size: 11px;">RATA-RATA</th>
                            <th class="text-center" style="font-size: 11px; width: 280px;">AKSI PENEMPATAN</th>
                        </tr>
                    </thead>
                    <tbody class="siswa-body">
                        <?php 
                        $count = 0;
                        foreach($siswa_list as $s) : 
                            $is_match = false;
                            if($filter_type == 'all') $is_match = true;
                            elseif($filter_type == 'unplaced' && empty($s['nama_kelas'])) $is_match = true;
                            elseif($filter_type == 'kelas' && $s['nama_kelas'] == $filter_val) $is_match = true;

                            if($is_match) :
                                $count++;
                                $search_data = strtolower($s['nama_lengkap'] . ' ' . $s['no_peserta']);
                        ?>
                        <tr class="siswa-row" data-search="<?= $search_data ?>">
                            <td class="ps-4">
                                <div class="fw-bold text-dark text-uppercase" style="font-size: 13px;"><?= htmlspecialchars($s['nama_lengkap']) ?></div>
                                <div class="text-muted" style="font-size: 11px;">
                                    No: <?= $s['no_peserta'] ?> | 
                                    <span class="<?= empty($s['nama_kelas']) ? 'text-danger fw-bold' : 'text-primary' ?>">
                                        <?= empty($s['nama_kelas']) ? 'Belum Diplot' : 'Kelas '.$s['nama_kelas'] ?>
                                    </span>
                                </div>
                            </td>
                            <td class="text-center fw-bold text-success"><?= number_format($s['rata_rata'], 2) ?></td>
                            <td class="pe-4">
                                <form method="POST" class="d-flex gap-1 justify-content-center">
                                    <input type="hidden" name="user_id" value="<?= $s['user_id'] ?>">
                                    <select name="nama_kelas" class="form-select form-select-sm rounded-3" required style="width: 130px; font-size: 12px;">
                                        <option value="">-- Pilih --</option>
                                        <?php foreach($daftar_kelas as $opt) : ?>
                                            <option value="<?= $opt['nama_kelas'] ?>" <?= ($s['nama_kelas'] == $opt['nama_kelas']) ? 'selected' : '' ?>>
                                                Kelas <?= $opt['nama_kelas'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" name="set_kelas" class="btn btn-sm btn-primary rounded-3 px-3 shadow-sm">
                                        <i class="ti ti-device-floppy"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endif; endforeach; ?>
                        
                        <?php if($count == 0) : ?>
                            <tr><td colspan="3" class="text-center py-5 text-muted small">Tidak ada data siswa di kategori ini.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php
        }
        ?>

        <div class="tab-pane fade show active" id="tab-all" role="tabpanel">
            <?php renderTable($data_siswa_all, 'all', null, $daftar_kelas); ?>
        </div>

        <div class="tab-pane fade" id="tab-unplaced" role="tabpanel">
            <?php renderTable($data_siswa_all, 'unplaced', null, $daftar_kelas); ?>
        </div>

        <?php foreach($daftar_kelas as $kls) : ?>
        <div class="tab-pane fade" id="tab-<?= str_replace('.', '', $kls['nama_kelas']) ?>" role="tabpanel">
            <?php renderTable($data_siswa_all, 'kelas', $kls['nama_kelas'], $daftar_kelas); ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
    .nav-tabs .nav-link { border-bottom: 3px solid transparent; margin-bottom: -1px; transition: 0.3s; padding: 12px 20px; font-size: 13px; }
    .nav-tabs .nav-link.active { border-bottom: 3px solid currentColor !important; background: transparent; }
    .bg-success-subtle { background-color: rgba(25, 135, 84, 0.1); }
    .bg-warning-subtle { background-color: rgba(255, 193, 7, 0.1); }
    .bg-danger-subtle { background-color: rgba(220, 53, 69, 0.1); }
    .table thead th { letter-spacing: 0.5px; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const rows = document.querySelectorAll('.siswa-row');

    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        
        rows.forEach(row => {
            const text = row.getAttribute('data-search');
            if (text.includes(query)) {
                row.style.setProperty("display", "", "important");
            } else {
                row.style.setProperty("display", "none", "important");
            }
        });
    });
});
</script>