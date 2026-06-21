<?php
// produk_edit.php
session_start();
include 'koneksi.php';

// Proteksi Halaman
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

$username  = $_SESSION['username'];
$role_name = $_SESSION['role_name'];

// Ambil ID dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: produk_tampil.php");
    exit();
}
$id = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data produk berdasarkan ID
$query_data = mysqli_query($conn, "SELECT * FROM produk WHERE id = '$id'");
$data = mysqli_fetch_assoc($query_data);

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data produk tidak ditemukan!'); window.location='produk_tampil.php';</script>";
    exit();
}

// Proses Update Data saat Form di-Submit
if (isset($_POST['update'])) {
    $kode_produk = mysqli_real_escape_string($conn, $_POST['kode_produk']);
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $kategori    = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga_jual  = mysqli_real_escape_string($conn, $_POST['harga_jual']);
    $stok        = mysqli_real_escape_string($conn, $_POST['stok']);
    $keterangan  = mysqli_real_escape_string($conn, $_POST['keterangan']);

    // Query Update Data
    $update = mysqli_query($conn, "UPDATE produk SET 
        kode_produk = '$kode_produk',
        nama_produk = '$nama_produk',
        kategori = '$kategori',
        harga_jual = '$harga_jual',
        stok = '$stok',
        keterangan = '$keterangan'
        WHERE id = '$id'");

    if ($update) {
        echo "<script>alert('Data produk berhasil diperbarui!'); window.location='produk_tampil.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data: " . mysqli_error($conn) . "');</script>";
    }
}

include 'header.php';
?>

<style>
    body {
        background-color: #f8f9fa;
    }
    .card-form {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }
</style>

<div class="container mt-4" style="max-width: 800px;">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold text-dark mb-1">✏️ Edit Produk Koperasi</h2>
            <p class="text-muted mb-0">Ubah informasi berkas komoditas barang atau layanan koperasi.</p>
        </div>
    </div>

    <div class="card card-form bg-white p-4 p-md-5">
        <form action="" method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-secondary">Kode Produk</label>
                    <input type="text" name="kode_produk" class="form-control font-monospace fw-bold text-secondary" value="<?php echo htmlspecialchars($data['kode_produk']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-secondary">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="barang" <?php echo ($data['kategori'] == 'barang') ? 'selected' : ''; ?>>BARANG</option>
                        <option value="jasa" <?php echo ($data['kategori'] == 'jasa') ? 'selected' : ''; ?>>JASA</option>
                        <option value="paket" <?php echo ($data['kategori'] == 'paket') ? 'selected' : ''; ?>>PAKET KREDIT</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold text-secondary">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" value="<?php echo htmlspecialchars($data['nama_produk']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-secondary">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" class="form-control text-end fw-bold text-success" value="<?php echo htmlspecialchars($data['harga_jual']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-secondary">Stok Batas</label>
                    <input type="number" name="stok" class="form-control text-center" value="<?php echo htmlspecialchars($data['stok']); ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold text-secondary">Keterangan / Deskripsi</label>
                    <textarea name="keterangan" class="form-control" rows="3"><?php echo htmlspecialchars($data['keterangan']); ?></textarea>
                </div>
                
                <div class="col-12 mt-4 pt-2 border-top d-flex gap-2 justify-content-end">
                    <a href="produk_tampil.php" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                    <button type="submit" name="update" class="btn btn-danger rounded-pill px-4" style="background-color: #b81d24;">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php 
include 'footer.php'; 
?>