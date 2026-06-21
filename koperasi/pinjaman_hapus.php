<?php
// ridho_pinjaman_hapus.php
session_start();
include 'koneksi.php';

// Proteksi: Hanya Admin dan Bendahara
if (!isset($_SESSION['logged_in']) || ($_SESSION['role_name'] !== 'admin' && $_SESSION['role_name'] !== 'bendahara')) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Eksekusi query hapus dari tabel pinjaman
    $query_delete = "DELETE FROM pinjaman WHERE id = '$id'";

    if (mysqli_query($conn, $query_delete)) {
        echo "<script>
                alert('Data pinjaman berhasil dihapus!');
                window.location.href = 'ridho_index_pinjaman.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Gagal menghapus data: " . mysqli_error($conn) . "');
                window.location.href = 'index_pinjaman.php';
              </script>";
        exit();
    }
} else {
    header("Location: index_pinjaman.php");
    exit();
}
?>