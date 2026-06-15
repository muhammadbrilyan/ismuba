<?php
// =========================================================================
// 1. LOGIKA PHP (TETAP - TIDAK ADA PERUBAHAN)
// =========================================================================

// --- A. Logika Presensi & Set No Peserta Otomatis ---
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id_user = mysqli_real_escape_string($conn, $_GET['id']);
    $status = ($_GET['action'] == 'hadir') ? 'Hadir' : 'Tidak Hadir';
    
    $cek_ujian = mysqli_query($conn, "SELECT * FROM ujian WHERE user_id = '$id_user'");
    $data_u = mysqli_fetch_assoc($cek_ujian);

    if(mysqli_num_rows($cek_ujian) > 0){
        if(empty($data_u['no_peserta']) || $data_u['no_peserta'] == 'BELUM_SET'){
            $no_baru = "ISMB-" . date('Y') . "-" . str_pad($id_user, 3, '0', STR_PAD_LEFT);
            mysqli_query($conn, "UPDATE ujian SET status_kehadiran = '$status', no_peserta = '$no_baru' WHERE user_id = '$id_user'");
        } else {
            mysqli_query($conn, "UPDATE ujian SET status_kehadiran = '$status' WHERE user_id = '$id_user'");
        }
    } else {
        $no_baru = "ISMB-" . date('Y') . "-" . str_pad($id_user, 3, '0', STR_PAD_LEFT);
        mysqli_query($conn, "INSERT INTO ujian (user_id, no_peserta, status_kehadiran) VALUES ('$id_user', '$no_baru', '$status')");
    }
    echo "<script>window.location='index.php?page=seleksi';</script>";
}

// --- B. Logika Simpan Nilai Seleksi ---
if (isset($_POST['simpan_nilai'])) {
    $u_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $btq = $_POST['nilai_btq'];
    $literasi = $_POST['nilai_literasi'];
    $w_murid = $_POST['nilai_wawancara_murid'];
    $w_wali = $_POST['nilai_wawancara_wali'];
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan_seleksi']);

    $cek_seleksi = mysqli_query($conn, "SELECT * FROM ujian_seleksi WHERE user_id = '$u_id'");
    if (mysqli_num_rows($cek_seleksi) > 0) {
        $query = "UPDATE ujian_seleksi SET nilai_btq='$btq', nilai_literasi='$literasi', nilai_wawancara_murid='$w_murid', nilai_wawancara_wali='$w_wali', catatan_seleksi='$catatan' WHERE user_id='$u_id'";
    } else {
        $query = "INSERT INTO ujian_seleksi (user_id, nilai_btq, nilai_literasi, nilai_wawancara_murid, nilai_wawancara_wali, catatan_seleksi, status_lulus) VALUES ('$u_id', '$btq', '$literasi', '$w_murid', '$w_wali', '$catatan', 'Proses')";
    }
    mysqli_query($conn, $query);
    echo "<script>alert('Nilai berhasil disimpan!'); window.location='index.php?page=seleksi';</script>";
}

// --- C. LOGIKA STATISTIK HEADER ---
$q_set = mysqli_query($conn, "SELECT jadwal_ujian, lokasi_ujian FROM ujian WHERE jadwal_ujian IS NOT NULL ORDER BY id ASC LIMIT 1");
$d_set = mysqli_fetch_assoc($q_set);

if ($d_set && !empty($d_set['jadwal_ujian'])) {
    $jadwal_ts = strtotime($d_set['jadwal_ujian']);
    $info_jadwal = date('d M Y', $jadwal_ts);
    $jam_f = date('H:i', $jadwal_ts) . " WIB";
    $lokasi_f = $d_set['lokasi_ujian'] ?? "";
    $sub_info_jadwal = $jam_f . ($lokasi_f ? " - " . $lokasi_f : "");
} else {
    $info_jadwal = "Belum Diatur";
    $sub_info_jadwal = "Atur di Pengaturan > Lokasi & Ujian";
}

$q_p = mysqli_query($conn, "SELECT COUNT(*) as jml FROM pendaftar WHERE status_verifikasi = 'Terverifikasi'");
$total_peserta = (mysqli_fetch_assoc($q_p))['jml'] ?? 0;

$q_n = mysqli_query($conn, "SELECT COUNT(DISTINCT user_id) as jml FROM ujian_seleksi");
$nilai_input = (mysqli_fetch_assoc($q_n))['jml'] ?? 0;

// --- D. LOGIKA PENCARIAN & FILTER ---
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$filter_hadir = isset($_GET['filter_hadir']) ? mysqli_real_escape_string($conn, $_GET['filter_hadir']) : '';

$where_clause = "WHERE pendaftar.status_verifikasi = 'Terverifikasi'";

if ($search != '') {
    $where_clause .= " AND (pendaftar.nama_lengkap LIKE '%$search%' OR ujian.no_peserta LIKE '%$search%')";
}

if ($filter_hadir != '') {
    if ($filter_hadir == 'Menunggu') {
        $where_clause .= " AND (ujian.status_kehadiran IS NULL OR ujian.status_kehadiran = '')";
    } else {
        $where_clause .= " AND ujian.status_kehadiran = '$filter_hadir'";
    }
}

$query_data = "SELECT pendaftar.user_id, pendaftar.nama_lengkap, pendaftar.asal_sekolah, 
                       ujian.no_peserta, ujian.status_kehadiran
                FROM pendaftar 
                LEFT JOIN ujian ON pendaftar.user_id = ujian.user_id 
                $where_clause
                ORDER BY pendaftar.nama_lengkap ASC";
$result = mysqli_query($conn, $query_data);
?>

<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold text-success mb-0">Ujian Seleksi & Presensi</h4>
        <p class="text-muted small">Registrasi kehadiran dan input hasil tes calon pendaftar IsmuBa.</p>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px; min-height: 100px;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                            <i class="ti ti-calendar-event fs-7 text-primary"></i>
                        </div>
                        <div class="overflow-hidden">
                            <p class="text-muted mb-1 small fw-bold text-uppercase">Jadwal Ujian</p>
                            <h4 class="fw-bold mb-0 text-dark"><?= $info_jadwal ?></h4>
                            <p class="text-primary mb-0 small fw-bold text-truncate"><?= $sub_info_jadwal ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px; min-height: 100px;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                            <i class="ti ti-users fs-7 text-success"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-1 small fw-bold text-uppercase">Peserta Terdaftar</p>
                            <h4 class="fw-bold mb-0 text-dark"><?= $total_peserta ?> <small class="fs-6 fw-normal">Siswa</small></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px; min-height: 100px;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3">
                            <i class="ti ti-edit fs-7 text-info"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-1 small fw-bold text-uppercase">Nilai Sudah Diinput</p>
                            <h4 class="fw-bold mb-0 text-dark"><?= $nilai_input ?> <small class="fs-6 fw-normal">Siswa</small></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4 rounded-4">
        <div class="card-body p-3">
            <form action="" method="GET" id="formFilter" class="row g-3">
                <input type="hidden" name="page" value="seleksi">
                
                <div class="col-md-7">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="ti ti-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-0" 
                               placeholder="Cari Nama atau No. Peserta... (Tekan Enter)" 
                               value="<?= htmlspecialchars($search) ?>">
                    </div>
                </div>

                <div class="col-md-5">
                    <select name="filter_hadir" class="form-select bg-light border-0 fw-bold text-success" 
                            onchange="this.form.submit()">
                        <option value="">-- Semua Status Kehadiran --</option>
                        <option value="Hadir" <?= $filter_hadir == 'Hadir' ? 'selected' : '' ?>>Hadir</option>
                        <option value="Tidak Hadir" <?= $filter_hadir == 'Tidak Hadir' ? 'selected' : '' ?>>Tidak Hadir</option>
                        <option value="Menunggu" <?= $filter_hadir == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>No. Peserta</th>
                            <th>Nama Calon Murid</th>
                            <th>Status Hadir</th>
                            <th class="text-center">Aksi Presensi</th>
                            <th class="text-center">Penilaian</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0) : ?>
                            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                            <tr>
                                <td class="fw-bold text-success">
                                    <?= ($row['no_peserta']) ? $row['no_peserta'] : '<span class="text-muted small">BELUM_SET</span>' ?>
                                </td>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($row['nama_lengkap']) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($row['asal_sekolah']) ?></div>
                                </td>
                                <td>
                                    <?php 
                                    $sh = $row['status_kehadiran'];
                                    $badge = ($sh == 'Hadir') ? 'bg-success' : (($sh == 'Tidak Hadir') ? 'bg-danger' : 'bg-warning text-dark');
                                    ?>
                                    <span class="badge <?= $badge ?> rounded-pill px-3"><?= ($sh) ? $sh : 'Menunggu' ?></span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="index.php?page=seleksi&action=hadir&id=<?= $row['user_id'] ?>" class="btn btn-sm btn-outline-success" title="Set Hadir"><i class="ti ti-check"></i></a>
                                        <a href="index.php?page=seleksi&action=absen&id=<?= $row['user_id'] ?>" class="btn btn-sm btn-outline-danger" title="Set Absen"><i class="ti ti-x"></i></a>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-success rounded-pill px-3" 
                                            onclick="openModalNilai('<?= $row['user_id'] ?>', '<?= addslashes($row['nama_lengkap']) ?>')"
                                            <?= ($row['status_kehadiran'] != 'Hadir') ? 'disabled' : '' ?>>
                                        <i class="ti ti-edit"></i> Input Nilai
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <tr><td colspan="5" class="text-center p-4 text-muted">Data tidak ditemukan atau belum ada pendaftar terverifikasi.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalNilai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="" method="POST" class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <input type="hidden" name="user_id" id="modal_user_id">
            <div class="modal-header border-0 bg-success text-white p-4">
                <h5 class="modal-title fw-bold"><i class="ti ti-clipboard-check me-2"></i>Penilaian Seleksi: <span id="modal_nama"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">1. Baca Tulis Qur'an (BTQ)</label>
                        <input type="number" name="nilai_btq" class="form-control form-control-lg bg-light" placeholder="0-100" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">2. Literasi & Numerasi</label>
                        <input type="number" name="nilai_literasi" class="form-control form-control-lg bg-light" placeholder="0-100" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">3. Wawancara Calon Murid</label>
                        <input type="number" name="nilai_wawancara_murid" class="form-control form-control-lg bg-light" placeholder="0-100" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">4. Wawancara Calon Wali</label>
                        <input type="number" name="nilai_wawancara_wali" class="form-control form-control-lg bg-light" placeholder="0-100" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small text-muted text-uppercase">Catatan Observasi Penguji</label>
                        <textarea name="catatan_seleksi" class="form-control bg-light" rows="3" placeholder="Contoh: Bacaan tajwid bagus, orang tua sangat mendukung..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="simpan_nilai" class="btn btn-success rounded-pill px-5 shadow-sm fw-bold">Simpan Hasil Seleksi</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModalNilai(userId, nama) {
    document.getElementById('modal_user_id').value = userId;
    document.getElementById('modal_nama').innerText = nama;
    var myModal = new bootstrap.Modal(document.getElementById('modalNilai'));
    myModal.show();
}
</script>