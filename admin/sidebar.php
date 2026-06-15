<div class="bg-white shadow-sm" id="sidebar-wrapper" style="min-height: 100vh; width: 260px;">
    <div class="sidebar-heading p-4 text-center">
        <h4 class="fw-bold text-success mb-0">ISMUBA</h4>
        <small class="text-muted text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 1px;">Admin Dashboard</small>
    </div>
    
    <?php $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard'; ?>
     <div class="text-muted small fw-bold text-uppercase mt-3 mb-2 px-3" style="font-size: 10px;">Calon Peserta Didik</div>
    <div class="list-group list-group-flush px-3">
        <a href="index.php?page=dashboard" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?= ($page == 'dashboard') ? 'active bg-success text-white' : '' ?>">
            <i class="ti ti-layout-dashboard me-2"></i> Dashboard
        </a>
        <a href="index.php?page=pendaftar" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?= ($page == 'pendaftar') ? 'active bg-success text-white' : '' ?>">
            <i class="ti ti-users me-2"></i> Data Pendaftar
        </a>
        <a href="index.php?page=verifikasi" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?= ($page == 'verifikasi') ? 'active bg-success text-white' : '' ?>">
            <i class="ti ti-file-check me-2"></i> Verifikasi Berkas
        </a>
        <a href="index.php?page=pembayaran" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?= ($page == 'pembayaran') ? 'active bg-success text-white' : '' ?>">
            <i class="ti ti-credit-card me-2"></i> Pembayaran
        </a>

        <div class="text-muted small fw-bold text-uppercase mt-3 mb-2 px-3" style="font-size: 10px;">Akademik & Seleksi</div>
        
        <a href="index.php?page=seleksi" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?= ($page == 'seleksi') ? 'active bg-success text-white' : '' ?>">
            <i class="ti ti-edit me-2"></i> Ujian Seleksi
        </a>
        <a href="index.php?page=kelulusan" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?= ($page == 'kelulusan') ? 'active bg-success text-white' : '' ?>">
            <i class="ti ti-award me-2"></i> Hasil & Kelulusan
        </a>
         <a href="index.php?page=penempatan_kelas" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?= ($page == 'penempatan_kelas') ? 'active bg-success text-white' : '' ?>">
            <i class="ti ti-door-enter me-2"></i> Penempatan Kelas
        </a>
       
      <a href="index.php?page=pengumuman" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?= ($page == 'pengumuman') ? 'active bg-success text-white' : '' ?>">
    <i class="ti ti-megaphone me-2 <?= ($page == 'pengumuman') ? 'text-white' : 'text-secondary' ?>"></i> pengumuman
    </a>



        </a><a href="index.php?page=laporan" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?= ($page == 'Laporan') ? 'active bg-success text-white' : '' ?>">
            <i class="ti ti-report-analytics me-2"></i> Laporan
        </a>


        <div class="text-muted small fw-bold text-uppercase mt-4 mb-2 px-3" style="font-size: 10px;">Lainnya</div>

       <a href="index.php?page=konten" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?= ($page == 'konten') ? 'active bg-success text-white' : '' ?>">
            <i class="ti ti-settings me-2"></i> Edit Landingpage

        </a>
        
        <a href="index.php?page=pengaturan" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?= ($page == 'pengaturan') ? 'active bg-success text-white' : '' ?>">
            <i class="ti ti-settings me-2"></i> Pengaturan
        </a>
        <a href="../logout.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 text-danger">
            <i class="ti ti-logout me-2"></i> Keluar
        </a>
    </div>
</div>