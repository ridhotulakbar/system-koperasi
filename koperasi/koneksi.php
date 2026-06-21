<?php
// ridho_koneksi.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "koperasi_merah_putih"; // Sesuaikan dengan nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Set charset ke utf8mb4 agar sesuai dengan skema tabel
mysqli_set_charset($conn, "utf8mb4");
?>