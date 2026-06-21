<?php
// produk_tampil.php
session_start();
include 'koneksi.php';

// Proteksi Halaman
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

$username  = $_SESSION['username'];
$role_name = $_SESSION['role_name'];

include 'header.php';
// include 'navbar.php'; (Panggil navbar Bootstrap 5 yang sudah rapi kemarin)
?>

<style>
    body {
        background-color: #f8f9fa;
    }
    .card-table {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }
    .table-responsive {
        border-radius: 8px;
        overflow: hidden;
    }
</style>

<div class="container-fluid px-lg-5 mt-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold text-dark mb-1">📦 Daftar Produk Koperasi</h2>
            <p class="text-muted mb-0">Kelola data komoditas barang toko, aset, atau paket kredit Koperasi Merah Putih.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="produk_tambah.php" class="btn btn-danger rounded-pill px-4" style="background-color: #b81d24;">➕ Tambah Produk Baru</a>
        </div>
    </div>

    <div class="card card-table bg-white p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.95rem;">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 text-center" style="width: 5%;">No</th>
                        <th class="py-3" style="width: 12%;">Kode</th>
                        <th class="py-3" style="width: 25%;">Nama Produk</th>
                        <th class="py-3" style="width: 15%;">Kategori</th>
                        <th class="py-3 text-end" style="width: 15%;">Harga Jual</th>
                        <th class="py-3 text-center" style="width: 10%;">Stok</th>
                        <th class="py-3 text-center" style="width: 18%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Ambil data dari tabel produk milikmu
                    $query = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
                    
                    if (mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='7' class='text-center py-4 text-muted'>Belum ada data produk yang terdaftar.</td></tr>";
                    } else {
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($query)) {
                            
                            // Pewarnaan badge kategori secara dinamis
                            $badge_kategori = 'bg-secondary';
                            if ($row['kategori'] === 'barang') $badge_kategori = 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25';
                            if ($row['kategori'] === 'jasa') $badge_kategori = 'bg-info bg-opacity-10 text-info border border-info border-opacity-25';
                            if ($row['kategori'] === 'paket') $badge_kategori = 'bg-warning bg-opacity-10 text-warning text-dark border border-warning border-opacity-25';
                            
                            // Indikator warna stok jika menipis
                            $stok_style = ($row['stok'] <= 5) ? 'text-danger fw-bold' : 'text-dark';
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?php echo $no++; ?></td>
                                <td class="font-monospace fw-bold text-secondary"><?php echo htmlspecialchars($row['kode_produk']); ?></td>
                                <td>
                                    <span class="d-block fw-bold text-dark"><?php echo htmlspecialchars($row['nama_produk']); ?></span>
                                    <small class="text-muted text-truncate d-block" style="max-width: 250px;"><?php echo htmlspecialchars($row['keterangan'] ?: '-'); ?></small>
                                </td>
                                <td>
                                    <span class="badge text-uppercase px-2 py-1 <?php echo $badge_kategori; ?>" style="font-size: 0.72rem;">
                                        <?php echo htmlspecialchars($row['kategori']); ?>
                                    </span>
                                </td>
                                <td class="text-end fw-bold text-dark">
                                    Rp <?php echo number_format($row['harga_jual'], 0, ',', '.'); ?>
                                </td>
                                <td class="text-center <?php echo $stok_style; ?>">
                                    <?php echo number_format($row['stok'], 0, ',', '.'); ?>
                                </td>
                                <td class="text-center">
                                    <a href="produk_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning px-2 py-1 me-1" title="Ubah Data">✏️ Edit</a>
                                    <a href="produk_hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger px-2 py-1" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')" title="Hapus Data">🗑️ Hapus</a>
                                </td>
                            </tr>
                            <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary">← Kembali ke Dashboard Utama</a>
    </div>
</div>

<?php 
include 'footer.php'; 
?>