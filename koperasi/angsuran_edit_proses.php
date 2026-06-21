<?php
// angsuran_edit_proses.php
session_start();
include 'koneksi.php';
include 'helper_log.php'; // Panggil fungsi write_log() milikmu

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id           = mysqli_real_escape_string($conn, $_POST['id']);
    $angsuran_ke  = mysqli_real_escape_string($conn, $_POST['angsuran_ke']);
    $jumlah_bayar = mysqli_real_escape_string($conn, $_POST['jumlah_bayar']);
    $tanggal_bayar= mysqli_real_escape_string($conn, $_POST['tanggal_bayar']);
    $keterangan   = mysqli_real_escape_string($conn, $_POST['keterangan']);

    // 1. Ambil data lama terlebih dahulu untuk dicatat di audit log
    $old_query = mysqli_query($conn, "SELECT * FROM angsuran WHERE id = '$id'");
    $old_data  = mysqli_fetch_assoc($old_query);

    if (!$old_data) {
        echo "<script>alert('Data tidak ditemukan!'); window.location.href='angsuran_tampil.php';</script>";
        exit();
    }

    // 2. Jalankan Query Update
    $query_update = "UPDATE angsuran SET 
                        angsuran_ke = '$angsuran_ke', 
                        jumlah_bayar = '$jumlah_bayar', 
                        tanggal_bayar = '$tanggal_bayar', 
                        keterangan = '$keterangan' 
                     WHERE id = '$id'";

    if (mysqli_query($conn, $query_update)) {
        // 3. Siapkan format JSON data lama vs data baru untuk Audit Logs
        $old_values = json_encode([
            'angsuran_ke'  => $old_data['angsuran_ke'],
            'jumlah_bayar' => $old_data['jumlah_bayar'],
            'tanggal_bayar'=> $old_data['tanggal_bayar'],
            'keterangan'   => $old_data['keterangan']
        ]);

        $new_values = json_encode([
            'angsuran_ke'  => $angsuran_ke,
            'jumlah_bayar' => $jumlah_bayar,
            'tanggal_bayar'=> $tanggal_bayar,
            'keterangan'   => $keterangan
        ]);

        // Catat ke audit_logs dengan aksi 'UPDATE'
        write_log($conn, 'UPDATE', 'angsuran', $id, $old_values, $new_values);

        echo "<script>alert('Data angsuran berhasil diperbarui!'); window.location.href='angsuran_tampil.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data: " . mysqli_error($conn) . "'); window.history.back();</script>";
    }
} else {
    header("Location: angsuran_tampil.php");
    exit();
}
?>