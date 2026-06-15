<?php
// 1. Ambil data statistik untuk kartu informasi
$status_tunggu = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pendaftar WHERE status_verifikasi = 'Proses' OR status_verifikasi IS NULL"));
$status_ok     = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pendaftar WHERE status_verifikasi = 'Terverifikasi'"));
$status_tolak  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pendaftar WHERE status_verifikasi = 'Tidak Valid'"));

// 2. Logika Pencarian & Filter
$where_clause = " WHERE 1=1 ";
$search_val   = "";
$filter_val   = "";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $s = mysqli_real_escape_string($conn, $_GET['search']);
    $search_val = htmlspecialchars($s);
    $where_clause .= " AND pendaftar.nama_lengkap LIKE '%$s%' ";
}

// 3. Query Data Pendaftar yang memiliki berkas (Satu baris per orang)
$sql = "SELECT pendaftar.id AS id_pendaftar, pendaftar.nama_lengkap, pendaftar.status_verifikasi AS status_pendaftar 
        FROM pendaftar 
        INNER JOIN berkas ON pendaftar.user_id = berkas.user_id 
        $where_clause 
        GROUP BY pendaftar.id 
        ORDER BY pendaftar.nama_lengkap ASC";
$q_pendaftar = mysqli_query($conn, $sql);
?>

<div class="container-fluid py-4">
    <div class="mb-4">
        <h4 class="fw-bold text-dark">Verifikasi Dokumen Calon Murid</h4>
        <p class="text-muted small">Tinjau berkas berdasarkan pendaftar yang masuk.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 15px; border-left: 5px solid #ffc107;">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-3 me-3 text-warning"><i class="ti ti-clock-pause fs-2"></i></div>
                    <div><h6 class="text-muted small mb-1">Menunggu</h6><h4 class="fw-bold mb-0"><?= $status_tunggu ?></h4></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 15px; border-left: 5px solid #198754;">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 p-3 rounded-3 me-3 text-success"><i class="ti ti-file-check fs-2"></i></div>
                    <div><h6 class="text-muted small mb-1">Terverifikasi</h6><h4 class="fw-bold mb-0"><?= $status_ok ?></h4></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 15px; border-left: 5px solid #dc3545;">
                <div class="d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 p-3 rounded-3 me-3 text-danger"><i class="ti ti-file-x fs-2"></i></div>
                    <div><h6 class="text-muted small mb-1">Ditolak</h6><h4 class="fw-bold mb-0"><?= $status_tolak ?></h4></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
        <form action="" method="GET" class="row g-3 mb-4 align-items-center">
            <input type="hidden" name="page" value="verifikasi">
            <div class="col-md-7"><h5 class="fw-bold mb-0">Daftar Pendaftar & Dokumen</h5></div>
            <div class="col-md-5">
                <div class="input-group shadow-sm" style="border-radius: 20px; overflow: hidden;">
                    <input type="text" name="search" class="form-control border-0" placeholder="Cari Nama Pendaftar..." value="<?= $search_val ?>">
                    <button class="btn btn-success px-4" type="submit"><i class="ti ti-search"></i></button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Pendaftar</th>
                        <th>Daftar Berkas Terunggah</th>
                        <th class="text-center">Status Akun</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if(mysqli_num_rows($q_pendaftar) > 0):
                        while($p = mysqli_fetch_assoc($q_pendaftar)):
                            $id_p = $p['id_pendaftar'];
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <div class="fw-bold text-uppercase"><?= htmlspecialchars($p['nama_lengkap']) ?></div>
                            <span class="text-muted small">ID: #<?= $id_p ?></span>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                <?php 
                                // Ambil semua berkas milik pendaftar ini
                                $q_berkas = mysqli_query($conn, "SELECT * FROM berkas WHERE user_id = (SELECT user_id FROM pendaftar WHERE id = '$id_p')");
                                while($b = mysqli_fetch_assoc($q_berkas)):
                                    $path = '../storage/berkas/' . $b['nama_file'];
                                    $ext = strtolower(pathinfo($b['nama_file'], PATHINFO_EXTENSION));
                                ?>
                                    <button type="button" class="btn btn-xs btn-light border text-dark py-1 px-2" style="font-size: 11px;"
                                            onclick="previewFile('<?= $path ?>', '<?= $ext ?>', '<?= htmlspecialchars(addslashes($b['tipe_berkas'] . " - " . $p['nama_lengkap'])) ?>')">
                                        <i class="ti ti-file-search me-1"></i> <?= htmlspecialchars($b['tipe_berkas']) ?>
                                    </button>
                                <?php endwhile; ?>
                            </div>
                        </td>
                        <td class="text-center">
                            <?php 
                                if($p['status_pendaftar'] == 'Terverifikasi') echo '<span class="badge bg-success rounded-pill px-3">Terverifikasi</span>';
                                elseif($p['status_pendaftar'] == 'Tidak Valid') echo '<span class="badge bg-danger rounded-pill px-3">Tidak Valid</span>';
                                else echo '<span class="badge bg-warning text-dark rounded-pill px-3">Proses</span>';
                            ?>
                        </td>
                        <td class="text-center">
                            <a href="index.php?page=pendaftar_detail&id=<?= $id_p ?>" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm">
                                <i class="ti ti-id me-1"></i> Periksa Detail
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada pendaftar yang mengunggah berkas.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPreview" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden;">
            <div class="modal-header bg-light border-0 py-3">
                <h5 class="modal-title fw-bold" id="modalTitle">Preview Dokumen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-0">
                <div id="previewContent" class="p-3" style="min-height: 300px; background-color: #f8f9fa;"></div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function previewFile(url, ext, title) {
    const content = document.getElementById('previewContent');
    const modalTitle = document.getElementById('modalTitle');
    const myModal = new bootstrap.Modal(document.getElementById('modalPreview'));
    modalTitle.innerText = "Preview: " + title;
    content.innerHTML = ""; 

    if (['jpg', 'jpeg', 'png', 'gif'].includes(ext.toLowerCase())) {
        content.innerHTML = `<img src="${url}" class="img-fluid rounded shadow-sm" style="max-height: 500px;">`;
    } else if (ext.toLowerCase() === 'pdf') {
        content.innerHTML = `<iframe src="${url}" width="100%" height="500px" style="border: none; border-radius: 10px;"></iframe>`;
    } else {
        content.innerHTML = `<div class="py-5 text-center"><i class="ti ti-file-unknown fs-1 text-muted"></i><p class="mt-2 text-muted">Format file .${ext} tidak mendukung preview.</p></div>`;
    }
    myModal.show();
}
</script>