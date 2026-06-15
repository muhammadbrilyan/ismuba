<?php
// 1. Ambil data statistik khusus pendaftar
$total_pendaftar = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pendaftar"));
$total_laki      = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pendaftar WHERE jenis_kelamin = 'Laki-Laki'"));
$total_perempuan = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pendaftar WHERE jenis_kelamin = 'Perempuan'"));

// 2. LOGIKA PAGINATION & PENCARIAN
$jumlahDataPerHalaman = 10; // Menampilkan 10 baris per halaman
$halamanAktif = (isset($_GET['p'])) ? (int)$_GET['p'] : 1;
$awalData = ($jumlahDataPerHalaman * $halamanAktif) - $jumlahDataPerHalaman;

$where_clause = "";
$search_url = "";
$search_val = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $s = mysqli_real_escape_string($conn, $_GET['search']);
    $search_val = htmlspecialchars($s);
    $where_clause = " WHERE (nama_lengkap LIKE '%$s%' OR nisn LIKE '%$s%' OR no_pendaftaran LIKE '%$s%') ";
    $search_url = "&search=" . urlencode($s);
}

// Hitung total data untuk menentukan jumlah halaman
$queryTotal = mysqli_query($conn, "SELECT id FROM pendaftar $where_clause");
$totalDataHasil = mysqli_num_rows($queryTotal);
$jumlahHalaman = ceil($totalDataHasil / $jumlahDataPerHalaman);

// 3. Query Utama Data Pendaftar dengan LIMIT untuk Pagination
$sql = "SELECT * FROM pendaftar $where_clause ORDER BY id DESC LIMIT $awalData, $jumlahDataPerHalaman";
$q_pendaftar = mysqli_query($conn, $sql);
?>

<div class="container-fluid py-4">
    <div class="mb-4">
        <h4 class="fw-bold text-dark">Data Pendaftar</h4>
        <p class="text-muted small">Kelola data seluruh calon siswa secara menyeluruh.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 15px; border-left: 5px solid #0d6efd;">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3 text-primary"><i class="ti ti-users fs-2"></i></div>
                    <div><h6 class="text-muted small mb-1">Total Pendaftar</h6><h4 class="fw-bold mb-0"><?= $total_pendaftar ?></h4></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 15px; border-left: 5px solid #0dcaf0;">
                <div class="d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 p-3 rounded-3 me-3 text-info"><i class="ti ti-man fs-2"></i></div>
                    <div><h6 class="text-muted small mb-1">Laki-Laki</h6><h4 class="fw-bold mb-0"><?= $total_laki ?></h4></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 15px; border-left: 5px solid #f06292;">
                <div class="d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 p-3 rounded-3 me-3 text-danger" style="background-color: rgba(240,98,146,0.1)!important; color:#f06292!important;"><i class="ti ti-woman fs-2"></i></div>
                    <div><h6 class="text-muted small mb-1">Perempuan</h6><h4 class="fw-bold mb-0"><?= $total_perempuan ?></h4></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 15px;">
        <div class="row g-3 align-items-center mb-4">
            <div class="col-md-6">
                <h5 class="fw-bold mb-0">Data Seluruh Pendaftar</h5>
            </div>
            <div class="col-md-6 text-end">
                <form action="" method="GET" class="d-inline-block w-100" style="max-width: 400px;">
                    <input type="hidden" name="page" value="pendaftar">
                    <div class="input-group shadow-sm" style="border-radius: 20px; overflow: hidden;">
                        <input type="text" name="search" class="form-control border-0" placeholder="Cari Nama, NISN, No. Reg..." value="<?= $search_val ?>">
                        <button class="btn btn-success px-4" type="submit"><i class="ti ti-search"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle" style="font-size: 0.85rem;">
                <thead class="table-light text-secondary">
                    <tr>
                        <th>No</th>
                        <th>No Pendaftaran</th>
                        <th>Nama Lengkap</th>
                        <th>NISN</th>
                        <th>Asal Sekolah</th>
                        <th>JK</th>
                        <th>Tgl Daftar</th>
                        <th class="text-center">Status Berkas</th>
                        <th class="text-center">Pembayaran</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = $awalData + 1;
                    if($q_pendaftar && mysqli_num_rows($q_pendaftar) > 0):
                        while($row = mysqli_fetch_assoc($q_pendaftar)): 
                            $pendaftar_id = $row['id'];
                            $user_id = $row['user_id'] ?? ''; // Ambil token user_id asli pendaftar
                            
                            // PERBAIKAN UTAMA: Mencari data pembayaran yang benar menggunakan kolom user_id
                            $q_bayar = mysqli_query($conn, "SELECT status_bayar FROM pembayaran WHERE user_id = '$user_id'");
                            
                            // Nilai default jika pendaftar sama sekali belum menyetor bukti bayar
                            $status_bayar = 'Belum'; 
                            
                            if($q_bayar && mysqli_num_rows($q_bayar) > 0){
                                $data_bayar = mysqli_fetch_assoc($q_bayar);
                                $status_bayar = $data_bayar['status_bayar']; // Berisi 'Lunas', 'Proses', atau 'Tolak'
                            }

                            // Sinkronkan status data terbaru ke tabel pendaftar agar database konsisten
                            $status_bayar_clean = mysqli_real_escape_string($conn, $status_bayar);
                            mysqli_query($conn, "UPDATE pendaftar SET status_bayar = '$status_bayar_clean' WHERE id = '$pendaftar_id'");
                    ?>
                    <tr>
                        <td><?= $no++ ?>.</td>
                        <td><span class="badge bg-light text-dark border fw-normal">#<?= $row['no_pendaftaran'] ?? '-' ?></span></td>
                        <td><div class="fw-bold text-uppercase"><?= htmlspecialchars($row['nama_lengkap']) ?></div></td>
                        <td><?= htmlspecialchars($row['nisn'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($row['asal_sekolah'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($row['jenis_kelamin'] ?? '-') ?></td>
                        <td><?= isset($row['created_at']) ? date('d/m/y', strtotime($row['created_at'])) : '-' ?></td>
                        
                        <td class="text-center">
                            <?php 
                            $st = $row['status_verifikasi'] ?? '';
                            if ($st == 'Terverifikasi') echo '<span class="badge bg-success rounded-pill px-2">Verified</span>';
                            elseif ($st == 'Tidak Valid') echo '<span class="badge bg-danger rounded-pill px-2">Invalid</span>';
                            else echo '<span class="badge bg-warning text-dark rounded-pill px-2">Proses</span>';
                            ?>
                        </td>
                        
                        <td class="text-center">
                            <?php 
                            if ($status_bayar == 'Lunas') {
                                echo '<span class="badge bg-success rounded-pill px-2">Lunas</span>';
                            } elseif ($status_bayar == 'Tolak') {
                                echo '<span class="badge bg-danger rounded-pill px-2">Tolak</span>';
                            } elseif ($status_bayar == 'Proses') {
                                echo '<span class="badge bg-warning text-dark rounded-pill px-2">Proses</span>';
                            } else {
                                echo '<span class="badge bg-secondary rounded-pill px-2">Belum</span>';
                            }
                            ?>
                        </td>
                        
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="index.php?page=pendaftar_detail&id=<?= $row['id'] ?>" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm">Periksa</a>
                                <a href="pendaftar_hapus.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Yakin ingin menghapus pendaftar ini?')"><i class="ti ti-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="10" class="text-center py-5 text-muted">Data pendaftar tidak ditemukan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($jumlahHalaman > 1): ?>
        <nav class="mt-4">
            <ul class="pagination pagination-sm justify-content-center">
                <li class="page-item <?= ($halamanAktif <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link shadow-sm px-3" href="index.php?page=pendaftar&p=<?= $halamanAktif - 1 ?><?= $search_url ?>" style="border-radius: 20px 0 0 20px;">
                        <i class="ti ti-chevron-left"></i> Prev
                    </a>
                </li>

                <?php 
                $start_number = ($halamanAktif > 3) ? $halamanAktif - 2 : 1;
                $end_number = ($halamanAktif < $jumlahHalaman - 3) ? $halamanAktif + 2 : $jumlahHalaman;
                
                for($i = $start_number; $i <= $end_number; $i++): ?>
                    <li class="page-item <?= ($i == $halamanAktif) ? 'active' : '' ?>">
                        <a class="page-link shadow-sm" href="index.php?page=pendaftar&p=<?= $i ?><?= $search_url ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= ($halamanAktif >= $jumlahHalaman) ? 'disabled' : '' ?>">
                    <a class="page-link shadow-sm px-3" href="index.php?page=pendaftar&p=<?= $halamanAktif + 1 ?><?= $search_url ?>" style="border-radius: 0 20px 20px 0;">
                        Next <i class="ti ti-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <p class="text-center small text-muted">Menampilkan halaman <?= $halamanAktif ?> dari <?= $jumlahHalaman ?> (Total: <?= $totalDataHasil ?> Pendaftar)</p>
        <?php endif; ?>
    </div>
</div>