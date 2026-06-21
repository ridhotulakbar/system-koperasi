<?php
// simpanan_hapus.php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['logged_in']) || ($_SESSION['role_name'] !== 'admin' && $_SESSION['role_name'] !== 'bendahara')) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Query hapus data transaksi simpanan
    $query_delete = "DELETE FROM simpanan WHERE id = '$id'";

    if (mysqli_query($conn, $query_delete)) {
        echo "<script>
                alert('Transaksi simpanan berhasil dibatalkan!');
                window.location.href = 'index_simpanan.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Gagal membatalkan transaksi: " . mysqli_error($conn) . "');
                window.location.href = 'index_simpanan.php';
              </script>";
        exit();
    }
} else {
    header("Location: index_simpanan.php");
    exit();
}
?>