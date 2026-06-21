<?php
// angsuran_edit.php
session_start();
include 'koneksi.php';

// Proteksi halaman: Hanya Admin dan Bendahara
if (!isset($_SESSION['logged_in']) || ($_SESSION['role_name'] !== 'admin' && $_SESSION['role_name'] !== 'bendahara')) {
    header("Location: index.php");
    exit();
}

// Ambil ID dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: angsuran_tampil.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Query ambil data angsuran lama beserta informasi anggota
$query = "SELECT ang.*, p.no_pinjaman, a.nama_lengkap 
          FROM angsuran ang
          JOIN pinjaman p ON ang.pinjaman_id = p.id
          JOIN anggota a ON p.anggota_id = a.id
          WHERE ang.id = '$id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Data angsuran tidak ditemukan!'); window.location.href='angsuran_tampil.php';</script>";
    exit();
}

$data = mysqli_fetch_assoc($result);
include 'header.php';
?>

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow border-0 rounded-3 bg-white p-4">
        <div class="card-body">
            <h3 class="fw-bold text-dark mb-1">✏️ Edit Angsuran</h3>
            <p class="text-muted small mb-4">Mengubah data pembayaran cicilan angsuran anggota.</p>
            
            <form action="angsuran_edit_proses.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Nama Anggota / No. Pinjaman</label>
                    <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($data['nama_lengkap'] . ' (' . $data['no_pinjaman'] . ')'); ?>" readonly>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Angsuran Ke</label>
                        <input type="number" name="angsuran_ke" class="form-control font-monospace" value="<?php echo htmlspecialchars($data['angsuran_ke']); ?>" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-bold text-secondary">Jumlah Bayar (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-secondary fw-bold">Rp</span>
                            <input type="number" name="jumlah_bayar" class="form-control fw-bold text-success" value="<?php echo htmlspecialchars($data['jumlah_bayar']); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Tanggal Pembayaran</label>
                    <input type="date" name="tanggal_bayar" class="form-control" value="<?php echo htmlspecialchars($data['tanggal_bayar']); ?>" required>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="angsuran_tampil.php" class="btn btn-light px-4 rounded-3">Batal</a>
                    <button type="submit" class="btn btn-danger px-4 rounded-3" style="background-color: #b81d24;">💾 Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>