<?php
// anggota_tambah.php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['logged_in']) || ($_SESSION['role_name'] !== 'admin' && $_SESSION['role_name'] !== 'bendahara')) {
    header("Location: index.php");
    exit();
}

$pesan_sukses = "";
$pesan_gagal  = "";

if (isset($_POST['simpan_anggota'])) {
    // Tangkap data form dan amankan
    $no_anggota        = mysqli_real_escape_string($conn, $_POST['no_anggota']);
    $nik               = mysqli_real_escape_string($conn, $_POST['nik']);
    $nama_lengkap      = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $tempat_lahir      = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tanggal_lahir     = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $jenis_kelamin     = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $alamat            = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_hp             = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $tanggal_bergabung = mysqli_real_escape_string($conn, $_POST['tanggal_bergabung']);
    $status_keanggotaan= mysqli_real_escape_string($conn, $_POST['status_keanggotaan']);

    // Query simpan ke tabel anggota (user_id dibiarkan NULL di awal)
    $query_insert = "INSERT INTO anggota (no_anggota, nik, nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, no_hp, tanggal_bergabung, status_keanggotaan) 
                     VALUES ('$no_anggota', '$nik', '$nama_lengkap', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$alamat', '$no_hp', '$tanggal_bergabung', '$status_keanggotaan')";

    if (mysqli_query($conn, $query_insert)) {
        echo "<script>
                alert('Anggota baru berhasil ditambahkan!');
                window.location.href = 'anggota_tampil.php';
              </script>";
        exit();
    } else {
        $pesan_gagal = "Gagal menyimpan data: " . mysqli_error($conn);
    }
}

include 'header.php';
?>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-danger text-white py-3">
                    <h5 class="mb-0 fw-bold">Form Pendaftaran Anggota Baru</h5>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (!empty($pesan_gagal)) : ?>
                        <div class="alert alert-danger mb-3"><?php echo $pesan_gagal; ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">No. Anggota</label>
                                <input type="text" name="no_anggota" class="form-control" placeholder="Contoh: NO123" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Nomor Induk Kependudukan (NIK)</label>
                                <input type="text" name="nik" class="form-control" maxlength="16" placeholder="16 Digit NIK" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama sesuai KTP" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" placeholder="Kota Lahir">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="" selected disabled>-- Pilih --</option>
                                    <option value="L">Laki-Laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Nomor HP</label>
                                <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 0812xxxx">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-secondary">Alamat Rumah</label>
                                <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap "></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Tanggal Bergabung</label>
                                <input type="date" name="tanggal_bergabung" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Status Awal</label>
                                <select name="status_keanggotaan" class="form-select" required>
                                    <option value="aktif" selected>Aktif</option>
                                    <option value="pasif">Pasif</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" name="simpan_anggota" class="btn btn-danger py-2 fw-semibold">Daftarkan Anggota Baru</button>
                            <a href="anggota_tampil.php" class="btn btn-outline-secondary">Batal</a>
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