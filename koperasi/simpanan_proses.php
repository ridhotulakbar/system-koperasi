<?php
// simpanan_proses.php
session_start();
include 'koneksi.php';

if (isset($_POST['proses_simpan'])) {
    
    // 1. Ambil data dari form dan bersihkan (anti SQL Injection)
    $anggota_id        = mysqli_real_escape_string($conn, $_POST['anggota_id']);
    $jenis_simpanan    = mysqli_real_escape_string($conn, $_POST['jenis_simpanan']);
    $jumlah            = mysqli_real_escape_string($conn, $_POST['jumlah']);
    $tanggal_transaksi = mysqli_real_escape_string($conn, $_POST['tanggal_transaksi']);
    $keterangan        = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $created_by        = mysqli_real_escape_string($conn, $_POST['created_by']);

    // 2. Query INSERT yang sudah DISESUAIKAN 100% dengan struktur tabel kamu
    $query_insert = "INSERT INTO simpanan (anggota_id, jenis_simpanan, jumlah, tanggal_transaksi, keterangan, created_by) 
                     VALUES ('$anggota_id', '$jenis_simpanan', '$jumlah', '$tanggal_transaksi', '$keterangan', '$created_by')";

    // 3. Jalankan query ke database
    if (mysqli_query($conn, $query_insert)) {
        echo "<script>
                alert('Berhasil! Transaksi simpanan telah tercatat.');
                window.location.href = 'index_simpanan.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Gagal menyimpan data: " . mysqli_error($conn) . "');
                window.location.href = 'tambah_simpanan.php';
              </script>";
        exit();
    }

} else {
    header("Location: tambah_simpanan.php");
    exit();
}
?>