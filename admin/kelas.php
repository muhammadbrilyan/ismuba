<?php
// Ambil data siswa yang statusnya Lulus
$query_lulus = mysqli_query($conn, "SELECT pendaftar.user_id, pendaftar.nama_lengkap FROM pendaftar 
                                    JOIN ujian ON pendaftar.user_id = ujian.user_id 
                                    WHERE ujian.status_lulus = 'Lulus'");

// Logika Simpan Penempatan Kelas
if(isset($_POST['set_kelas'])) {
    $user_id = $_POST['user_id'];
    $nama_kelas = $_POST['nama_kelas'];
    
    // Update atau Insert ke tabel hasil_seleksi (yang menampung ID Kelas)
    $sql = "UPDATE hasil_seleksi SET id_kelas = (SELECT id FROM kelas WHERE nama_kelas = '$nama_kelas' LIMIT 1) WHERE user_id = '$user_id'";
    // Catatan: Pastikan Anda sudah mengisi data di tabel 'kelas' terlebih dahulu di phpMyAdmin
    mysqli_query($conn, $sql);
    echo "<script>alert('Siswa berhasil ditempatkan!'); window.location='index.php?page=penempatan-kelas';</script>";
}
?>

<div class="card card-stat">
    <div class="card-body">
        <h5 class="fw-bold mb-4"><i class="ti ti-door-enter"></i> Penempatan Kelas Siswa Baru</h5>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nama Siswa</th>
                    <th>Pilih Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($query_lulus)): ?>
                <tr>
                    <td><?= $row['nama_lengkap'] ?></td>
                    <form method="POST">
                        <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
                        <td>
                            <select name="nama_kelas" class="form-select form-select-sm">
                                <option value="7-A">Kelas 7-1</option>
                                <option value="7-B">Kelas 7-2</option>
                                <option value="7-C">Kelas 7-3</option>
                                <option value="7-C">Kelas 7-4</option>
                                
                            </select>
                        </td>
                        <td>
                            <button type="submit" name="set_kelas" class="btn btn-sm btn-success">Simpan</button>
                        </td>
                    </form>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>