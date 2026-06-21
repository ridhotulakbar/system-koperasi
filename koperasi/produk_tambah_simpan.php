<?php
// produk_tambah_simpan.php
session_start();
include 'koneksi.php';
include 'helper_log.php'; // Menyertakan modul log otomatis

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data form dan bersihkan (escape string)
    $kode_produk = mysqli_real_escape_string($conn, $_POST['kode_produk']);
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $kategori    = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga_jual  = mysqli_real_escape_string($conn, $_POST['harga_jual']);
    $stok        = mysqli_real_escape_string($conn, $_POST['stok']);
    $keterangan  = mysqli_real_escape_string($conn, $_POST['keterangan']);

    // Query simpan ke database produk
    $query_insert = "INSERT INTO produk (kode_produk, nama_produk, kategori, harga_jual, stok, keterangan) 
                     VALUES ('$kode_produk', '$nama_produk', '$kategori', '$harga_jual', '$stok', '$keterangan')";
    
    if (mysqli_query($conn, $query_insert)) {
        // Dapatkan ID produk yang baru saja masuk
        $new_id = mysqli_insert_id($conn);

        // Rekam aksi ini ke tabel audit_logs (Simpan dalam format JSON)
        $new_values = json_encode([
            'kode_produk' => $kode_produk,
            'nama_produk' => $nama_produk,
            'kategori'    => $kategori,
            'harga_jual'  => $harga_jual,
            'stok'        => $stok
        ]);
        
        // Panggil fungsi audit logs bawaanmu
        write_log($conn, 'INSERT', 'produk', $new_id, 'NULL', $new_values);

        echo "<script>alert('Produk baru berhasil ditambahkan!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan produk: " . mysqli_error($conn) . "'); window.history.back();</script>";
    }
} else {
    header("Location: produk_tambah.php");
    exit();
}
?>