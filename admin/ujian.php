<?php
// Logika Input Nilai & Jadwal
if(isset($_POST['set_ujian'])) {
    $id_user = $_POST['user_id'];
    $jadwal = $_POST['jadwal'];
    $lokasi = $_POST['lokasi'];
    $nilai  = $_POST['nilai'];

    // Cek apakah sudah ada data ujian untuk user ini
    $cek = mysqli_query($conn, "SELECT id FROM ujian WHERE user_id = '$id_user'");
    if(mysqli_num_rows($cek) > 0) {
        $sql = "UPDATE ujian SET jadwal_ujian='$jadwal', lokasi_ujian='$lokasi', nilai_score='$nilai' WHERE user_id='$id_user'";
    } else {
        $sql = "INSERT INTO ujian (user_id, jadwal_ujian, lokasi_ujian, nilai_score) VALUES ('$id_user', '$jadwal', '$lokasi', '$nilai')";
    }
    mysqli_query($conn, $sql);
    echo "<script>alert('Data Ujian Berhasil Disimpan!'); window.location='index.php?page=ujian';</script>";
}

// Ambil data siswa yang sudah bayar lunas (karena syarat ujian biasanya harus lunas)
$query_ujian = "SELECT pendaftar.user_id, pendaftar.nama_lengkap, ujian.jadwal_ujian, ujian.nilai_score 
                FROM pendaftar 
                LEFT JOIN ujian ON pendaftar.user_id = ujian.user_id 
                JOIN pembayaran ON pendaftar.user_id = pembayaran.user_id";
$res_ujian = mysqli_query($conn, $query_ujian);
?>

<div class="card card-stat">
    <div class="card-body">
        <h5 class="fw-bold mb-4"><i class="ti ti-edit"></i> Manajemen Ujian & Nilai</h5>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Nama Siswa</th>
                    <th>Jadwal Ujian</th>
                    <th>Nilai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($u = mysqli_fetch_assoc($res_ujian)): ?>
                <tr>
                    <td><?= $u['nama_lengkap'] ?></td>
                    <td><?= $u['jadwal_ujian'] ?? '<span class="text-muted italic">Belum diatur</span>' ?></td>
                    <td><span class="badge bg-info"><?= $u['nilai_score'] ?></span></td>
                    <td>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalUjian<?= $u['user_id'] ?>">Atur Ujian & Nilai</button>
                    </td>
                </tr>

                <div class="modal fade" id="modalUjian<?= $u['user_id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <form method="POST" class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Atur Ujian: <?= $u['nama_lengkap'] ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="user_id" value="<?= $u['user_id'] ?>">
                                <div class="mb-3">
                                    <label>Jadwal Ujian</label>
                                    <input type="datetime-local" name="jadwal" class="form-control" value="<?= str_replace(' ', 'T', $u['jadwal_ujian']) ?>">
                                </div>
                                <div class="mb-3">
                                    <label>Lokasi/Ruang</label>
                                    <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Ruang Lab Komputer">
                                </div>
                                <div class="mb-3">
                                    <label>Nilai Score</label>
                                    <input type="number" name="nilai" class="form-control" value="<?= $u['nilai_score'] ?>">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" name="set_ujian" class="btn btn-success">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>