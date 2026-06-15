<?php
// 1. QUERY UTAMA
$query_laporan = "SELECT p.no_pendaftaran, p.nama_lengkap, 
                  p.jenis_kelamin, p.asal_sekolah,
                  p.status_verifikasi as status_bayar
                  FROM pendaftar p
                  ORDER BY p.no_pendaftaran ASC";
$result_laporan = mysqli_query($conn, $query_laporan);

// 2. STATISTIK JENIS KELAMIN
$query_jk = mysqli_query($conn, "SELECT jenis_kelamin, COUNT(*) as jumlah FROM pendaftar GROUP BY jenis_kelamin");
$data_jk = []; $labels_jk = [];
if ($query_jk) {
    while($r = mysqli_fetch_assoc($query_jk)) {
        $labels_jk[] = $r['jenis_kelamin'];
        $data_jk[] = $r['jumlah'];
    }
}

// 3. STATISTIK HARIAN (MENIRU LOGIKA DASHBOARD.PHP)
$labels_harian = [];
$data_harian = [];
for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $labels_harian[] = date('d M', strtotime($tgl));
    
    // Query hitung berdasarkan tanggal pendaftaran
    $sql_harian = "SELECT COUNT(id) as jml FROM pendaftar WHERE DATE(created_at) = '$tgl'";
    $res_harian = mysqli_query($conn, $sql_harian);
    $row_harian = mysqli_fetch_assoc($res_harian);
    $data_harian[] = (int)($row_harian['jml'] ?? 0);
}

// 4. TOP ASAL SEKOLAH
$query_sekolah = mysqli_query($conn, "SELECT asal_sekolah, COUNT(*) as jumlah FROM pendaftar WHERE asal_sekolah != '' AND asal_sekolah != '-' GROUP BY asal_sekolah ORDER BY jumlah DESC LIMIT 5");
$data_sekolah = []; $labels_sekolah = [];
if ($query_sekolah) {
    while($r = mysqli_fetch_assoc($query_sekolah)) {
        $labels_sekolah[] = $r['asal_sekolah'];
        $data_sekolah[] = $r['jumlah'];
    }
}
?>

<div class="row mb-4 d-print-none">
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100" style="border-radius: 15px;">
            <div class="card-body">
                <h6 class="fw-bold mb-3 text-primary"><i class="ti ti-chart-pie"></i> Jenis Kelamin</h6>
                <div style="height: 250px;">
                    <canvas id="chartJK"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8 mb-3">
        <div class="card shadow-sm border-0 h-100" style="border-radius: 15px;">
            <div class="card-body">
                <h6 class="fw-bold mb-3 text-primary"><i class="ti ti-chart-line"></i> Tren Pendaftaran (7 Hari Terakhir)</h6>
                <div style="height: 250px;">
                    <canvas id="chartHarian"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4 d-print-none">
    <div class="col-md-12">
        <div class="card shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-body">
                <h6 class="fw-bold mb-3 text-primary"><i class="ti ti-school"></i> Persentase Asal Sekolah</h6>
                <div style="height: 250px;">
                    <canvas id="chartSekolah"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0" style="border-radius: 15px;">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Laporan Rekapitulasi SPMB</h5>
            <button onclick="window.print()" class="btn btn-primary btn-sm rounded-pill px-3">Cetak Laporan</button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover" id="tabelLaporan">
                <thead class="bg-light">
                    <tr>
                        <th>No. Daftar</th>
                        <th>Nama Lengkap</th>
                        <th>Asal Sekolah</th>
                        <th class="text-center">Status Akun</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result_laporan)): ?>
                    <tr>
                        <td><?= $row['no_pendaftaran'] ?></td>
                        <td class="fw-bold"><?= $row['nama_lengkap'] ?></td>
                        <td><?= $row['asal_sekolah'] ?: '-' ?></td>
                        <td class="text-center">
                            <span class="badge <?= ($row['status_bayar'] == 'Terverifikasi') ? 'bg-success' : 'bg-warning text-dark' ?>">
                                <?= $row['status_bayar'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<script>
Chart.register(ChartDataLabels);

// Grafik JK (Doughnut)
new Chart(document.getElementById('chartJK'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($labels_jk) ?>,
        datasets: [{
            data: <?= json_encode($data_jk) ?>,
            backgroundColor: ['#4e73df', '#1cc88a', '#f6c23e']
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: {
            datalabels: {
                color: '#fff',
                font: { weight: 'bold' },
                formatter: (value, ctx) => {
                    let sum = ctx.dataset.data.reduce((a, b) => a + b, 0);
                    return (value * 100 / sum).toFixed(1) + "%";
                }
            }
        }
    }
});

// Grafik Tren Harian (Line - Meniru Dashboard)
new Chart(document.getElementById('chartHarian'), {
    type: 'line',
    data: {
        labels: <?= json_encode($labels_harian) ?>,
        datasets: [{
            label: 'Pendaftar Baru',
            data: <?= json_encode($data_harian) ?>,
            borderColor: '#0d6efd',
            backgroundColor: 'rgba(13, 110, 253, 0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: { 
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            datalabels: { display: false } // Sembunyikan label angka di line chart agar bersih
        },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 } }
        }
    }
});

// Grafik Sekolah (Bar)
new Chart(document.getElementById('chartSekolah'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels_sekolah) ?>,
        datasets: [{
            label: 'Jumlah Pendaftar',
            data: <?= json_encode($data_sekolah) ?>,
            backgroundColor: '#1cc88a'
        }]
    },
    options: {
        indexAxis: 'y',
        maintainAspectRatio: false,
        plugins: {
            datalabels: {
                anchor: 'end',
                align: 'right',
                formatter: (value, ctx) => {
                    let sum = ctx.dataset.data.reduce((a, b) => a + b, 0);
                    return value + " (" + (value * 100 / sum).toFixed(1) + "%)";
                }
            }
        }
    }
});
</script>