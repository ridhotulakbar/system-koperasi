<?php
// produk_hapus.php
session_start();
include 'koneksi.php';

// Proteksi Halaman
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

// Ambil ID dari URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Jalankan Query Hapus Data
    $hapus = mysqli_query($conn, "DELETE FROM produk WHERE id = '$id'");

    if ($hapus) {
        echo "<script>alert('Produk berhasil dihapus!'); window.location='produk_tampil.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus produk: " . mysqli_error($conn) . "'); window.location='produk_tampil.php';</script>";
    }
} else {
    // Jika tidak ada parameter ID langsung balikkan ke halaman utama produk
    header("Location: produk_tampil.php");
    exit();
}
?>