<?php
// 1. Ambil data statistik dari database
$total_siswa    = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pendaftar"));
// Pastikan nama kolom 'status_verifikasi' sesuai dengan di database Anda (sebelumnya Anda menggunakan status_berkas)
$berkas_ok      = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pendaftar WHERE status_verifikasi = 'Terverifikasi'"));
$perlu_tindakan = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pendaftar WHERE status_verifikasi = 'Proses' OR status_verifikasi IS NULL OR status_verifikasi = ''"));
$tidak_valid    = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pendaftar WHERE status_verifikasi = 'Tidak Valid'"));

$q_uang = mysqli_query($conn, "SELECT SUM(nominal) as total FROM pembayaran WHERE status_bayar = 'Lunas'");
$row_uang = mysqli_fetch_assoc($q_uang);
$total_dana = $row_uang['total'] ?? 0;

// 2. LOGIKA PAGINATION & PENCARIAN
$jumlahDataPerHalaman = 10;
$halamanAktif = (isset($_GET['p'])) ? (int)$_GET['p'] : 1;
if ($halamanAktif < 1) $halamanAktif = 1; // Proteksi agar tidak minus
$awalData = ($jumlahDataPerHalaman * $halamanAktif) - $jumlahDataPerHalaman;

$where_clause = "";
$search_url = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $s = mysqli_real_escape_string($conn, $_GET['search']);
    $where_clause = " WHERE (nama_lengkap LIKE '%$s%' OR no_pendaftaran LIKE '%$s%' OR asal_sekolah LIKE '%$s%') ";
    $search_url = "&search=" . urlencode($s);
}

$queryTotal = mysqli_query($conn, "SELECT id FROM pendaftar $where_clause");
$totalDataHasil = mysqli_num_rows($queryTotal);
$jumlahHalaman = ceil($totalDataHasil / $jumlahDataPerHalaman);

// 3. DATA UNTUK GRAFIK TREN 7 HARI
$label_tren = [];
$data_tren = [];
for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $label_tren[] = date('d M', strtotime($tgl));
    // Menggunakan created_at sesuai asumsi Anda
    $sql_harian = "SELECT COUNT(id) as jml FROM pendaftar WHERE DATE(created_at) = '$tgl'";
    $res_harian = mysqli_query($conn, $sql_harian);
    $row_harian = mysqli_fetch_assoc($res_harian);
    $data_tren[] = (int)($row_harian['jml'] ?? 0);
}
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid py-4">
    <div class="mb-4">
        <h4 class="fw-bold text-dark">Dashboard Ringkasan</h4>
        <p class="text-muted small">Visualisasi data dan manajemen calon pendaftar.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 15px; border-left: 5px solid #0d6efd;">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3 text-primary"><i class="ti ti-users fs-2"></i></div>
                    <div><h6 class="text-muted small mb-1">Total Pendaftar</h6><h4 class="fw-bold mb-0"><?= $total_siswa ?></h4></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 15px; border-left: 5px solid #198754;">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 p-3 rounded-3 me-3 text-success"><i class="ti ti-file-check fs-2"></i></div>
                    <div><h6 class="text-muted small mb-1">Terverifikasi</h6><h4 class="fw-bold mb-0"><?= $berkas_ok ?></h4></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 15px; border-left: 5px solid #ffc107;">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-3 me-3 text-warning"><i class="ti ti-clock-pause fs-2"></i></div>
                    <div><h6 class="text-muted small mb-1">Proses</h6><h4 class="fw-bold mb-0"><?= $perlu_tindakan ?></h4></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 15px; border-left: 5px solid #dc3545;">
                <div class="d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 p-3 rounded-3 me-3 text-danger"><i class="ti ti-file-x fs-2"></i></div>
                    <div><h6 class="text-muted small mb-1">Tidak Valid</h6><h4 class="fw-bold mb-0"><?= $tidak_valid ?></h4></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 15px;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <h5 class="fw-bold mb-0">Data Calon Siswa</h5>
            <form action="" method="GET" class="d-flex gap-2">
                <input type="hidden" name="page" value="dashboard"> 
                <div class="input-group">
                    <input type="text" name="search" class="form-control form-control-sm border-success" placeholder="Cari..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search'] ?? '') : '' ?>" style="border-radius: 20px 0 0 20px;">
                    <button class="btn btn-sm btn-success px-3" type="submit" style="border-radius: 0 20px 20px 0;"><i class="ti ti-search"></i></button>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No.</th>
                        <th>No. Pendaftaran</th>
                        <th>Nama Lengkap</th>
                        <th>Asal Sekolah</th>
                        <th class="text-center">Status Berkas</th>
                        <th class="text-center">Aksi</th>   
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = $awalData + 1;
                    $q_recent = mysqli_query($conn, "SELECT * FROM pendaftar $where_clause ORDER BY id DESC LIMIT $awalData, $jumlahDataPerHalaman");
                    if(mysqli_num_rows($q_recent) > 0):
                        while($r = mysqli_fetch_assoc($q_recent)):
                    ?>
                    <tr>
                        <td class="text-muted"><?= $no++ ?>.</td>
                        <td><span class="badge bg-light text-dark border fw-normal">#<?= htmlspecialchars($r['no_pendaftaran'] ?? '-') ?></span></td>
                        <td><div class="fw-bold text-uppercase" style="font-size: 0.9rem;"><?= htmlspecialchars($r['nama_lengkap'] ?? '') ?></div></td>
                        <td><?= htmlspecialchars($r['asal_sekolah'] ?? '') ?></td>
                        <td class="text-center">
                            <?php 
                            $status = $r['status_verifikasi'] ?? '';
                            if ($status == 'Terverifikasi') : ?>
                                <span class="badge bg-success rounded-pill px-3">Terverifikasi</span>
                            <?php elseif ($status == 'Tidak Valid') : ?>
                                <span class="badge bg-danger rounded-pill px-3">Tidak Valid</span>
                            <?php else : ?>
                                <span class="badge bg-warning text-dark rounded-pill px-3">Proses</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="index.php?page=pendaftar_detail&id=<?= $r['id'] ?>" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm"><i class="ti ti-edit-circle me-1"></i> Periksa</a>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted">Data tidak ditemukan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($jumlahHalaman > 1): ?>
        <nav class="mt-4">
            <ul class="pagination pagination-sm justify-content-center">
                <li class="page-item <?= ($halamanAktif <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link shadow-sm px-3" href="index.php?page=dashboard&p=<?= max(1, $halamanAktif - 1) ?><?= $search_url ?>" style="border-radius: 20px 0 0 20px;">Prev</a>
                </li>
                <?php 
                // Limit range pagination agar tidak terlalu panjang jika data ribuan
                $start_number = max(1, $halamanAktif - 2);
                $end_number = min($jumlahHalaman, $halamanAktif + 2);
                for($i = $start_number; $i <= $end_number; $i++): 
                ?>
                    <li class="page-item <?= ($i == $halamanAktif) ? 'active' : '' ?>">
                        <a class="page-link shadow-sm" href="index.php?page=dashboard&p=<?= $i ?><?= $search_url ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?= ($halamanAktif >= $jumlahHalaman) ? 'disabled' : '' ?>">
                    <a class="page-link shadow-sm px-3" href="index.php?page=dashboard&p=<?= min($jumlahHalaman, $halamanAktif + 1) ?><?= $search_url ?>" style="border-radius: 0 20px 20px 0;">Next</a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                <h5 class="fw-bold mb-4"><i class="ti ti-chart-bar text-success me-2"></i>Persentase Status Berkas</h5>
                <canvas id="chartStatus" style="max-height: 300px;"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                <h5 class="fw-bold mb-4"><i class="ti ti-chart-line text-primary me-2"></i>Tren Pendaftaran (7 Hari)</h5>
                <canvas id="chartTren" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    // Grafik Status Berkas
    const ctxStatus = document.getElementById('chartStatus').getContext('2d');
    new Chart(ctxStatus, {
        type: 'bar',
        data: {
            labels: ['Terverifikasi', 'Proses', 'Tidak Valid'],
            datasets: [{
                label: 'Jumlah Murid',
                data: [<?= (int)$berkas_ok ?>, <?= (int)$perlu_tindakan ?>, <?= (int)$tidak_valid ?>],
                backgroundColor: ['#198754', '#ffc107', '#dc3545'],
                borderRadius: 8
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    // Grafik Tren Pendaftaran
    const ctxTren = document.getElementById('chartTren').getContext('2d');
    new Chart(ctxTren, {
        type: 'line',
        data: {
            labels: <?= json_encode($label_tren) ?>,
            datasets: [{
                label: 'Pendaftar Baru',
                data: <?= json_encode($data_tren) ?>,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
</script>