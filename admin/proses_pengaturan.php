<?php
include('../config/database.php');

// ============================================================
// FITUR BACKUP DATABASE (via GET ?aksi=backup)
// ============================================================
if (isset($_GET['aksi']) && $_GET['aksi'] === 'backup') {
    $db_name = mysqli_query($conn, "SELECT DATABASE()");
    $db_row  = mysqli_fetch_row($db_name);
    $dbname  = $db_row[0];

    $backup_file = 'backup_ismuba_' . date('Ymd_His') . '.sql';
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $backup_file . '"');

    echo "-- IsmuBa Database Backup\n";
    echo "-- Tanggal: " . date('d-m-Y H:i:s') . "\n";
    echo "-- Database: $dbname\n\n";
    echo "SET FOREIGN_KEY_CHECKS=0;\n\n";

    $tables = mysqli_query($conn, "SHOW TABLES");
    while ($tbl = mysqli_fetch_row($tables)) {
        $table = $tbl[0];
        $create = mysqli_query($conn, "SHOW CREATE TABLE `$table`");
        $create_row = mysqli_fetch_row($create);
        echo "DROP TABLE IF EXISTS `$table`;\n";
        echo $create_row[1] . ";\n\n";
        $rows = mysqli_query($conn, "SELECT * FROM `$table`");
        while ($row = mysqli_fetch_assoc($rows)) {
            $vals = array_map(function($v) use ($conn) {
                return is_null($v) ? 'NULL' : "'" . mysqli_real_escape_string($conn, $v) . "'";
            }, array_values($row));
            echo "INSERT INTO `$table` VALUES (" . implode(', ', $vals) . ");\n";
        }
        echo "\n";
    }
    echo "SET FOREIGN_KEY_CHECKS=1;\n";
    exit;
}

// ============================================================
// 1. SIMPAN JADWAL UJIAN (GLOBAL) - PINDAH KE LUAR AGAR TIDAK BLANK
// ============================================================
if (isset($_POST['simpan_jadwal'])) {
    $j_ujian = mysqli_real_escape_string($conn, $_POST['jadwal_ujian']);
    $l_ujian = mysqli_real_escape_string($conn, $_POST['lokasi_ujian']);

    $cek_u = mysqli_query($conn, "SELECT id FROM ujian LIMIT 1");
    if (mysqli_num_rows($cek_u) > 0) {
        $q_ujian = "UPDATE ujian SET jadwal_ujian = '$j_ujian', lokasi_ujian = '$l_ujian'";
    } else {
        $q_ujian = "INSERT INTO ujian (jadwal_ujian, lokasi_ujian) VALUES ('$j_ujian', '$l_ujian')";
    }

    if(mysqli_query($conn, $q_ujian)){
        header("Location: index.php?page=pengaturan&status=sukses#ujian");
        exit;
    } else {
        die("Gagal update jadwal: " . mysqli_error($conn));
    }
}

// ============================================================
// 2. SIMPAN SEMUA PENGATURAN UMUM & BIAYA
// ============================================================
if (isset($_POST['simpan_pengaturan']) || isset($_POST['update_biaya'])) {

    // A. DATA PROFIL SEKOLAH
    if (isset($_POST['nama_sekolah'])) {
        $nama    = mysqli_real_escape_string($conn, $_POST['nama_sekolah']);
        $npsn    = mysqli_real_escape_string($conn, $_POST['npsn']);
        $alamat  = mysqli_real_escape_string($conn, $_POST['alamat']);
        $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
        $email   = mysqli_real_escape_string($conn, $_POST['email']);
        
        $logo_field = '';
        if (!empty($_FILES['logo']['name'])) {
            $ext_logo   = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            $nama_logo  = 'logo_sekolah.' . $ext_logo;
            $path_logo  = '../assets/img/' . $nama_logo;
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $path_logo)) {
                $logo_field = ", logo='$nama_logo'";
            }
        }
        mysqli_query($conn, "UPDATE profil_sekolah SET nama_sekolah='$nama', npsn='$npsn', alamat='$alamat', telepon='$telepon', email='$email' $logo_field WHERE id=1");
    }

    // B. DATA PENGATURAN & BIAYA
    $status = mysqli_real_escape_string($conn, $_POST['status_pendaftaran'] ?? '');
    $tahun  = mysqli_real_escape_string($conn, $_POST['tahun_ajaran'] ?? '');
    $kuota  = (int)($_POST['kuota_siswa'] ?? 0);
    $buka   = mysqli_real_escape_string($conn, $_POST['tgl_buka'] ?? '');
    $tutup  = mysqli_real_escape_string($conn, $_POST['tgl_tutup'] ?? '');
    $biaya  = (int)($_POST['biaya_pendaftaran'] ?? 0);
    $bank   = mysqli_real_escape_string($conn, $_POST['nama_bank'] ?? '');
    $no_rek = mysqli_real_escape_string($conn, $_POST['no_rekening'] ?? '');
    $an_rek = mysqli_real_escape_string($conn, $_POST['atas_nama_rekening'] ?? '');

    $query_set = "UPDATE pengaturan SET 
        status_pendaftaran='$status', tahun_ajaran='$tahun', kuota_siswa='$kuota', 
        tgl_buka='$buka', tgl_tutup='$tutup', biaya_pendaftaran='$biaya',
        nama_bank='$bank', no_rekening='$no_rek', atas_nama_rekening='$an_rek'
        WHERE id=1";

    if(mysqli_query($conn, $query_set)){
        header("Location: index.php?page=pengaturan&status=sukses");
        exit;
    } else {
        die("Gagal update pengaturan: " . mysqli_error($conn));
    }
}

// ============================================================
// 3. SIMPAN / TAMBAH ADMIN
// ============================================================
if (isset($_POST['simpan_admin']) && !empty($_POST['admin_username'])) {
    $adm_user = mysqli_real_escape_string($conn, $_POST['admin_username']);
    $adm_nama = mysqli_real_escape_string($conn, $_POST['admin_nama']);
    $adm_pass = trim($_POST['admin_password']);

    $cek = mysqli_query($conn, "SELECT id FROM users WHERE username='$adm_user' LIMIT 1");
    if ($cek && mysqli_num_rows($cek) > 0) {
        if (!empty($adm_pass)) {
            $hash = password_hash($adm_pass, PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE users SET nama_lengkap='$adm_nama', password='$hash' WHERE username='$adm_user'");
        } else {
            mysqli_query($conn, "UPDATE users SET nama_lengkap='$adm_nama' WHERE username='$adm_user'");
        }
    } else {
        if (!empty($adm_pass)) {
            $hash = password_hash($adm_pass, PASSWORD_DEFAULT);
            mysqli_query($conn, "INSERT INTO users (username, nama_lengkap, password, role) VALUES ('$adm_user', '$adm_nama', '$hash', 'admin')");
        }
    }
    header("Location: index.php?page=pengaturan&status=sukses#admin");
    exit;
}
?>