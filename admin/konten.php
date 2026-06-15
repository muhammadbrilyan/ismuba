<?php
// 1. PROSES UPDATE (TEKS & FOTO)
if (isset($_POST['update_konten'])) {
    $target_nama = $_POST['target_nama']; // Isinya: berita_1, berita_2, banner-utama, dst.
    
    // Update Teks (Jika input judul & isi ada)
    if (isset($_POST['judul']) && isset($_POST['isi'])) {
        $judul = mysqli_real_escape_string($conn, $_POST['judul']);
        $isi = mysqli_real_escape_string($conn, $_POST['isi']);
        
        // Update Judul (berita_1_judul)
        mysqli_query($conn, "UPDATE konten SET key_value = '$judul' WHERE key_name = '{$target_nama}_judul'");
        // Update Isi (berita_1_isi)
        mysqli_query($conn, "UPDATE konten SET key_value = '$isi' WHERE key_name = '{$target_nama}_isi'");
    }

    // Update Foto (Jika ada file yang diupload)
    if (!empty($_FILES['foto']['name'])) {
        $file_tmp = $_FILES['foto']['tmp_name'];
        // PERBAIKAN: Simpan ke folder yang benar dengan nama yang sesuai dipanggil landing page
        $tujuan = "../assets/img/" . $target_nama . ".jpg";
        move_uploaded_file($file_tmp, $tujuan);
    }
    
    echo "<script>alert('Konten berhasil diperbarui!'); window.location='index.php?page=konten';</script>";
}

// 2. FUNGSI AMBIL DATA DARI DATABASE
function getSetting($conn, $key) {
    $key = mysqli_real_escape_string($conn, $key);
    $q = mysqli_query($conn, "SELECT key_value FROM konten WHERE key_name = '$key'");
    if ($q && mysqli_num_rows($q) > 0) {
        $d = mysqli_fetch_assoc($q);
        return $d['key_value'];
    }
    return '';
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Konten Landing Page</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-success text-white">
            <h6 class="m-0 font-weight-bold">Berita & Kegiatan (Maksimal 3)</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <?php for($i=1; $i<=3; $i++): 
                    $judul = getSetting($conn, "berita_{$i}_judul");
                    $isi = getSetting($conn, "berita_{$i}_isi");
                ?>
                <div class="col-lg-4 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="target_nama" value="berita_<?= $i ?>">
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Judul Berita <?= $i ?></label>
                                    <input type="text" name="judul" class="form-control" value="<?= $judul ?>" placeholder="Masukkan judul...">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Isi/Deskripsi</label>
                                    <textarea name="isi" class="form-control" rows="3" placeholder="Masukkan deskripsi singkat..."><?= $isi ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Ganti Foto</label>
                                    <input type="file" name="foto" class="form-control">
                                    <small class="text-danger">*Format .jpg</small>
                                </div>

                                <button type="submit" name="update_konten" class="btn btn-success btn-sm w-100">
                                    <i class="ti ti-device-floppy"></i> Simpan Berita <?= $i ?>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">Banner Utama (Hero Section)</h6>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" class="d-flex gap-2">
                        <input type="hidden" name="target_nama" value="banner-utama">
                        <input type="file" name="foto" class="form-control" required>
                        <button type="submit" name="update_konten" class="btn btn-primary">Upload</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">Foto Kepala Sekolah</h6>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" class="d-flex gap-2">
                        <input type="hidden" name="target_nama" value="kepala-sekolah">
                        <input type="file" name="foto" class="form-control" required>
                        <button type="submit" name="update_konten" class="btn btn-primary">Upload</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>