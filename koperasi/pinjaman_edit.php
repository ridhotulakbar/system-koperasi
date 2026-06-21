<?php
// ridho_pinjaman_edit.php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['logged_in']) || ($_SESSION['role_name'] !== 'admin' && $_SESSION['role_name'] !== 'bendahara')) {
    header("Location: index.php");
    exit();
}

$pesan_gagal = "";

// 1. Ambil data lama pinjaman yang akan diedit
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $query_select = "SELECT * FROM pinjaman WHERE id = '$id'";
    $result = mysqli_query($conn, $query_select);

    if (mysqli_num_rows($result) === 1) {
        $data = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('Data pinjaman tidak ditemukan!'); window.location.href='ridho_index_pinjaman.php';</script>";
        exit();
    }
} else {
    header("Location: ridho_index_pinjaman.php");
    exit();
}

// 2. Proses update data saat form di-submit
if (isset($_POST['update_pinjaman'])) {
    $jumlah_pinjaman = mysqli_real_escape_string($conn, $_POST['jumlah_pinjaman']);
    $bunga           = mysqli_real_escape_string($conn, $_POST['bunga']);
    $lama_angsuran   = mysqli_real_escape_string($conn, $_POST['lama_angsuran']);
    $tanggal_pinjam  = mysqli_real_escape_string($conn, $_POST['tanggal_pinjam']);
    $status          = mysqli_real_escape_string($conn, $_POST['status']);

    $query_update = "UPDATE pinjaman SET 
                        jumlah_pinjaman = '$jumlah_pinjaman', 
                        bunga = '$bunga', 
                        lama_angsuran = '$lama_angsuran', 
                        tanggal_pinjam = '$tanggal_pinjam', 
                        status = '$status' 
                     WHERE id = '$id'";

    if (mysqli_query($conn, $query_update)) {
        echo "<script>
                alert('Data pinjaman berhasil diperbarui!');
                window.location.href = 'ridho_index_pinjaman.php';
              </script>";
        exit();
    } else {
        $pesan_gagal = "Gagal memperbarui data: " . mysqli_error($conn);
    }
}

include 'ridho_header.php';
?>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-danger text-white py-3">
                    <h5 class="mb-0 fw-bold">Form Ubah Data Pinjaman</h5>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (!empty($pesan_gagal)) : ?>
                        <div class="alert alert-danger mb-3"><?php echo $pesan_gagal; ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">No. Pinjaman</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['nomor_pinjaman']); ?>" readonly>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Anggota Peminjam</label>
                                <?php
                                $agt_id = $data['anggota_id'];
                                $res_agt = mysqli_query($conn, "SELECT nama_lengkap FROM anggota WHERE id = '$agt_id'");
                                $nama_agt = mysqli_fetch_assoc($res_agt)['nama_lengkap'] ?? '-';
                                ?>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($nama_agt); ?>" disabled>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Besar Pokok Pinjaman (Rp)</label>
                                <input type="number" name="jumlah_pinjaman" class="form-control" value="<?php echo $data['jumlah_pinjaman']; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Bunga Bulanan (%)</label>
                                <input type="number" name="bunga" class="form-control" step="0.1" value="<?php echo $data['bunga']; ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Lama Angsuran / Tenor</label>
                                <select name="lama_angsuran" class="form-select" required>
                                    <option value="6" <?php echo $data['lama_angsuran'] == 6 ? 'selected' : ''; ?>>6 Bulan</option>
                                    <option value="12" <?php echo $data['lama_angsuran'] == 12 ? 'selected' : ''; ?>>12 Bulan</option>
                                    <option value="18" <?php echo $data['lama_angsuran'] == 18 ? 'selected' : ''; ?>>18 Bulan</option>
                                    <option value="24" <?php echo $data['lama_angsuran'] == 24 ? 'selected' : ''; ?>>24 Bulan</option>
                                    <option value="36" <?php echo $data['lama_angsuran'] == 36 ? 'selected' : ''; ?>>36 Bulan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Tanggal Pinjam</label>
                                <input type="date" name="tanggal_pinjam" class="form-control" value="<?php echo $data['tanggal_pinjam']; ?>" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-secondary">Status Kontrak</label>
                                <select name="status" class="form-select" required>
                                    <option value="belum_lunas" <?php echo $data['status'] == 'belum_lunas' ? 'selected' : ''; ?>>Belum Lunas (Sedang Berjalan)</option>
                                    <option value="lunas" <?php echo $data['status'] == 'lunas' ? 'selected' : ''; ?>>Lunas</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" name="update_pinjaman" class="btn btn-danger py-2 fw-semibold">Simpan Perubahan</button>
                            <a href="index_pinjaman.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>