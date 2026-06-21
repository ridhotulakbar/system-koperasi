<?php
// ridho_simpanan_proses.php
include 'koneksi.php';

if (isset($_POST['proses_simpan'])) {
    // Ambil data dari form dan amankan nilainya
    $anggota_id        = mysqli_real_escape_string($conn, $_POST['anggota_id']);
    $jenis_simpanan    = mysqli_real_escape_string($conn, $_POST['jenis_simpanan']);
    $jumlah            = mysqli_real_escape_string($conn, $_POST['jumlah']);
    $tanggal_transaksi = mysqli_real_escape_string($conn, $_POST['tanggal_transaksi']);
    $keterangan        = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $created_by        = mysqli_real_escape_string($conn, $_POST['created_by']);

    // Query INSERT sesuai struktur tabel simpanan baru kamu
    $query_insert = "INSERT INTO simpanan (anggota_id, jenis_simpanan, jumlah, tanggal_transaksi, keterangan, created_by) 
                     VALUES ('$anggota_id', '$jenis_simpanan', '$jumlah', '$tanggal_transaksi', '$keterangan', '$created_by')";

    if (mysqli_query($conn, $query_insert)) {
        // Jika berhasil, alihkan halaman ke menu rekap/dashboard dengan notifikasi sukses
        echo "<script>
                alert('Data simpanan berhasil disimpan!');
                window.location.href = 'tambah_simpanan.php';
              </script>";
    } else {
        // Jika gagal, tampilkan pesan error database
        echo "<script>
                alert('Gagal menyimpan data: " . mysqli_error($conn) . "');
                window.location.href = 'tambah_simpanan.php';
              </script>";
    }
} else {
    // Jika file diakses langsung tanpa submit form, tendang balik ke form input
    header("Location: tambah_simpanan.php");
    exit();
}
?>