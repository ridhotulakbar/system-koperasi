<?php
// simpanan_edit.php
session_start();
include 'koneksi.php';

// Proteksi halaman: Hanya Admin dan Bendahara
if (!isset($_SESSION['logged_in']) || ($_SESSION['role_name'] !== 'admin' && $_SESSION['role_name'] !== 'bendahara')) {
    header("Location: index.php");
    exit();
}

$pesan_gagal = "";

// 1. Ambil data transaksi lama yang akan diedit
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Ambil data simpanan sekaligus nama anggotanya untuk ditampilkan di form
    $query_select = "SELECT s.*, a.nama_lengkap, a.no_anggota 
                     FROM simpanan s 
                     JOIN anggota a ON s.anggota_id = a.id 
                     WHERE s.id = '$id'";
    $result = mysqli_query($conn, $query_select);

    if (mysqli_num_rows($result) === 1) {
        $data = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('Data transaksi simpanan tidak ditemukan!'); window.location.href='index_simpanan.php';</script>";
        exit();
    }
} else {
    header("Location: index_simpanan.php");
    exit();
}

// 2. Proses update data saat form di-submit
if (isset($_POST['update_simpanan'])) {
    $jenis_simpanan = mysqli_real_escape_string($conn, $_POST['jenis_simpanan']);
    $jumlah         = mysqli_real_escape_string($conn, $_POST['jumlah']);
    $tanggal        = mysqli_real_escape_string($conn, $_POST['tanggal']);

    $query_update = "UPDATE simpanan SET 
                        jenis_simpanan = '$jenis_simpanan', 
                        jumlah = '$jumlah', 
                        tanggal = '$tanggal' 
                     WHERE id = '$id'";

    if (mysqli_query($conn, $query_update)) {
        echo "<script>
                alert('Data transaksi simpanan berhasil diperbarui!');
                window.location.href = 'index_simpanan.php';
              </script>";
        exit();
    } else {
        $pesan_gagal = "Gagal memperbarui data: " . mysqli_error($conn);
    }
}

include 'header.php';
?>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-danger text-white py-3">
                    <h5 class="mb-0 fw-bold">Form Koreksi Transaksi Simpanan</h5>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (!empty($pesan_gagal)) : ?>
                        <div class="alert alert-danger mb-3"><?php echo $pesan_gagal; ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Identitas Anggota</label>
                            <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($data['nama_lengkap']); ?> (No. Agt: <?php echo $data['no_anggota']; ?>)" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Tanggal Transaksi</label>
                            <input type="date" name="tanggal" class="form-control" value="<?php echo $data['tanggal']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Jenis Simpanan</label>
                            <select name="jenis_simpanan" class="form-select" required>
                                <option value="pokok" <?php echo $data['jenis_simpanan'] == 'pokok' ? 'selected' : ''; ?>>Simpanan Pokok</option>
                                <option value="wajib" <?php echo $data['jenis_simpanan'] == 'wajib' ? 'selected' : ''; ?>>Simpanan Wajib</option>
                                <option value="sukarela" <?php echo $data['jenis_simpanan'] == 'sukarela' ? 'selected' : ''; ?>>Simpanan Sukarela</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Jumlah Setoran (Rp)</label>
                            <input type="number" name="jumlah" class="form-control" value="<?php echo $data['jumlah']; ?>" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="update_simpanan" class="btn btn-danger py-2 fw-semibold">Simpan Perubahan</button>
                            <a href="index_simpanan.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>