<?php
// logout.php

// 1. Memulai atau mengaktifkan session yang sedang berjalan
session_start();

// 2. Mengosongkan semua data yang tersimpan di dalam array $_SESSION
$_SESSION = array();

// 3. Menghancurkan session secara total di sisi server jika session aktif
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Menghancurkan data session
session_destroy();

// 5. Mengarahkan pengguna kembali ke halaman utama (index.php) setelah sukses logout
header("Location: index.php");
exit();
?>