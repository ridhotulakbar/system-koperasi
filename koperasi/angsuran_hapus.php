<?php
// angsuran_hapus.php
session_start();
include 'koneksi.php';
include 'helper_log.php'; // Panggil fungsi write_log() milikmu

// Proteksi halaman: Hanya Admin dan Bendahara
if (!isset($_SESSION['logged_in']) || ($_SESSION['role_name'] !== 'admin' && $_SESSION['role_name'] !== 'bendahara')) {
    header("Location: index.php");
    exit();
}

// Ambil ID dari URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. Ambil data terakhir sebelum dihapus untuk disimpan di Audit Log
    $check_query = mysqli_query($conn, "SELECT * FROM angsuran WHERE id = '$id'");
    $data_lama   = mysqli_fetch_assoc($check_query);

    if ($data_lama) {
        // 2. Jalankan Query Delete
        $query_delete = "DELETE FROM angsuran WHERE id = '$id'";
        
        if (mysqli_query($conn, $query_delete)) {
            // Encode data yang dihapus ke format JSON
            $old_values = json_encode([
                'pinjaman_id'  => $data_lama['pinjaman_id'],
                'angsuran_ke'  => $data_lama['angsuran_ke'],
                'jumlah_bayar' => $data_lama['jumlah_bayar'],
                'tanggal_bayar'=> $data_lama['tanggal_bayar'],
                'keterangan'   => $data_lama['keterangan']
            ]);

            // Catat ke audit_logs dengan aksi 'DELETE'. Nilai baru diisi 'NULL' karena data sudah hilang fisik.
            write_log($conn, 'DELETE', 'angsuran', $id, $old_values, 'NULL');

            echo "<script>alert('Data angsuran berhasil dihapus dari sistem!'); window.location.href='angsuran_tampil.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus data: " . mysqli_error($conn) . "'); window.location.href='angsuran_tampil.php';</script>";
        }
    } else {
        echo "<script>alert('Data angsuran sudah tidak ada atau telah dihapus sebelumnya.'); window.location.href='angsuran_tampil.php';</script>";
    }
} else {
    header("Location: angsuran_tampil.php");
    exit();
}
?>