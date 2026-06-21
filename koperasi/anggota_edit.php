<?php
// ridho_anggota_edit.php
session_start();
include 'koneksi.php'; // Memakai file koneksi database kamu

if (!isset($_SESSION['logged_in']) || ($_SESSION['role_name'] !== 'admin' && $_SESSION['role_name'] !== 'bendahara')) {
    header("Location: index.php");
    exit();
}

$pesan_gagal = "";

// 1. Ambil data lama anggota yang mau diedit
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $query_select = "SELECT * FROM anggota WHERE id = '$id'";
    $result = mysqli_query($conn, $query_select);

    if (mysqli_num_rows($result) === 1) {
        $data = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('Data anggota tidak ditemukan!'); window.location.href='anggota_tampil.php';</script>";
        exit();
    }
} else {
    header("Location: anggota_tampil.php");
    exit();
}

// 2. Proses update data saat form di-submit
if (isset($_POST['update_anggota'])) {
    $no_anggota         = mysqli_real_escape_string($conn, $_POST['no_anggota']);
    $nik                = mysqli_real_escape_string($conn, $_POST['nik']);
    $nama_lengkap       = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $tempat_lahir       = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tanggal_lahir      = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $jenis_kelamin      = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $alamat             = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_hp              = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $tanggal_bergabung  = mysqli_real_escape_string($conn, $_POST['tanggal_bergabung']);
    $status_keanggotaan = mysqli_real_escape_string($conn, $_POST['status_keanggotaan']);

    $query_update = "UPDATE anggota SET 
                        no_anggota = '$no_anggota', 
                        nik = '$nik', 
                        nama_lengkap = '$nama_lengkap', 
                        tempat_lahir = '$tempat_lahir', 
                        tanggal_lahir = '$tanggal_lahir', 
                        jenis_kelamin = '$jenis_kelamin', 
                        alamat = '$alamat', 
                        no_hp = '$no_hp', 
                        tanggal_bergabung = '$tanggal_bergabung', 
                        status_keanggotaan = '$status_keanggotaan' 
                     WHERE id = '$id'";

    if (mysqli_query($conn, $query_update)) {
        echo "<script>
                alert('Data anggota berhasil diperbarui!');
                window.location.href = 'anggota_tampil.php';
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
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-danger text-white py-3">
                    <h5 class="mb-0 fw-bold">Form Ubah Data Anggota</h5>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (!empty($pesan_gagal)) : ?>
                        <div class="alert alert-danger mb-3"><?php echo $pesan_gagal; ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">No. Anggota</label>
                                <input type="text" name="no_anggota" class="form-control" value="<?php echo htmlspecialchars($data['no_anggota']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">NIK</label>
                                <input type="text" name="nik" class="form-control" maxlength="16" value="<?php echo htmlspecialchars($data['nik']); ?>" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" value="<?php echo htmlspecialchars($data['nama_lengkap']); ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" value="<?php echo htmlspecialchars($data['tempat_lahir']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" value="<?php echo $data['tanggal_lahir']; ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="L" <?php echo $data['jenis_kelamin'] == 'L' ? 'selected' : ''; ?>>Laki-Laki</option>
                                    <option value="P" <?php echo $data['jenis_kelamin'] == 'P' ? 'selected' : ''; ?>>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Nomor HP</label>
                                <input type="text" name="no_hp" class="form-control" value="<?php echo htmlspecialchars($data['no_hp']); ?>">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-secondary">Alamat Rumah</label>
                                <textarea name="alamat" class="form-control" rows="2"><?php echo htmlspecialchars($data['alamat']); ?></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Tanggal Bergabung</label>
                                <input type="date" name="tanggal_bergabung" class="form-control" value="<?php echo $data['tanggal_bergabung']; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Status Keanggotaan</label>
                                <select name="status_keanggotaan" class="form-select" required>
                                    <option value="aktif" <?php echo $data['status_keanggotaan'] == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                                    <option value="pasif" <?php echo $data['status_keanggotaan'] == 'pasif' ? 'selected' : ''; ?>>Pasif</option>
                                    <option value="keluar" <?php echo $data['status_keanggotaan'] == 'keluar' ? 'selected' : ''; ?>>Keluar</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" name="update_anggota" class="btn btn-danger py-2 fw-semibold">Simpan Perubahan</button>
                            <a href="ridho_anggota_tampil.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php 
include 'footer.php'; 
?>