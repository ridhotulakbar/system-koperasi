<?php
// ridho_anggota_hapus.php
session_start();
include 'koneksi.php';

// Proteksi: Hanya Admin dan Bendahara yang bisa menghapus
if (!isset($_SESSION['logged_in']) || ($_SESSION['role_name'] !== 'admin' && $_SESSION['role_name'] !== 'bendahara')) {
    header("Location: index.php");
    exit();
}

// Pastikan ada parameter ID yang dilempar
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Eksekusi query hapus
    $query_delete = "DELETE FROM anggota WHERE id = '$id'";

    if (mysqli_query($conn, $query_delete)) {
        echo "<script>
                alert('Data anggota berhasil dihapus!');
                window.location.href = 'anggota_tampil.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data: " . mysqli_error($conn) . "');
                window.location.href = 'anggota_tampil.php';
              </script>";
    }
} else {
    header("Location: anggota_tampil.php");
    exit();
}
?>