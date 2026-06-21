<?php
// produk_tambah.php
session_start();
include 'koneksi.php';

// Proteksi Halaman
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

include 'header.php';
// include 'navbar.php'; (Panggil navbar Bootstrap 5 yang sudah rapi kemarin)
?>

<div class="container mt-5" style="max-width: 700px;">
    <div class="card shadow border-0 rounded-3 bg-white p-4">
        <div class="card-body">
            <h3 class="fw-bold text-dark mb-1">📦 Tambah Produk Koperasi</h3>
            <p class="text-muted small mb-4">Masukkan data komoditas, barang, atau jasa baru milik unit usaha koperasi.</p>
            
            <form action="produk_tambah_simpan.php" method="POST">
                
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Kode Produk</label>
                        <input type="text" name="kode_produk" class="form-control font-monospace" placeholder="PRD-001" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-bold text-secondary">Nama Lengkap Produk</label>
                        <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Beras Premium 5kg" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Kategori Usaha</label>
                        <select name="kategori" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            <option value="barang">🛒 Barang Pokok / Toko</option>
                            <option value="jasa">🛠️ Jasa / Layanan</option>
                            <option value="paket">📦 Paket Kredit Elektronik/Motor</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Stok Awal</label>
                        <input type="number" name="stok" class="form-control" min="0" value="0" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Harga Jual (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-secondary fw-bold">Rp</span>
                        <input type="number" name="harga_jual" class="form-control" placeholder="0" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Keterangan / Spesifikasi</label>
                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Detail tambahan mengenai produk..."></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="dashboard.php" class="btn btn-light px-4 rounded-3">Batal</a>
                    <button type="submit" class="btn btn-danger px-4 rounded-3" style="background-color: #b81d24;">💾 Simpan Produk</button>
                </div>

            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>