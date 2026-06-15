<?php
// 1. Mulai session agar sistem tahu session mana yang akan dihapus
session_start();

// 2. Hapus semua variabel session (role, user_id, email, dll)
$_SESSION = array();

// 3. Hancurkan session di sisi server
session_destroy();

// 4. Hapus cookie session jika ada (opsional tapi disarankan untuk keamanan ekstra)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 5. Alihkan ke halaman login di luar folder admin
echo "<script>
    alert('Anda telah berhasil keluar.');
    window.location.href = '../login.php';
</script>";
exit();
?>