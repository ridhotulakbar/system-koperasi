<?php
// angsuran_tambah.php
session_start();
include 'koneksi.php';

// Proteksi halaman: Hanya Admin dan Bendahara
if (!isset($_SESSION['logged_in']) || ($_SESSION['role_name'] !== 'admin' && $_SESSION['role_name'] !== 'bendahara')) {
    header("Location: index.php");
    exit();
}

// AMBIL ID USER YANG VALID DARI DATABASE UNTUK PENERIMA_ID
// Mencari ID pertama yang ada di tabel users agar foreign key tidak crash
$query_user_backup = mysqli_query($conn, "SELECT id FROM users LIMIT 1");
$data_user_backup  = mysqli_fetch_assoc($query_user_backup);

// Alur: Gunakan ID Session, jika kosong gunakan ID pertama di DB, jika DB kosong set 1
$session_penerima_id = $_SESSION['user_id'] ?? ($data_user_backup['id'] ?? 1); 

$pesan_gagal = "";

if (isset($_POST['simpan_angsuran'])) {
    $pinjaman_id  = mysqli_real_escape_string($conn, $_POST['pinjaman_id']);
    $angsuran_ke  = mysqli_real_escape_string($conn, $_POST['angsuran_ke']);
    $jumlah_bayar = mysqli_real_escape_string($conn, $_POST['jumlah_bayar']);
    $tanggal_bayar= mysqli_real_escape_string($conn, $_POST['tanggal_bayar']);
    
    // Solusi Undefined Key: Berikan nilai default menggunakan isset / null coalescing
    $denda        = mysqli_real_escape_string($conn, $_POST['denda'] ?? 0); 
    $penerima_id  = mysqli_real_escape_string($conn, $_POST['penerima_id'] ?? $session_penerima_id);

    // Jika input denda dikosongkan oleh user, paksa jadi 0
    if ($denda == "") { $denda = 0; }

    // Generate otomatis Nomor Angsuran
    $no_angsuran  = "AGS-" . date('YmdHis');

    // Query INSERT
    $query_insert = "INSERT INTO angsuran (pinjaman_id, no_angsuran, angsuran_ke, jumlah_bayar, tanggal_bayar, denda, penerima_id) 
                     VALUES ('$pinjaman_id', '$no_angsuran', '$angsuran_ke', '$jumlah_bayar', '$tanggal_bayar', '$denda', '$penerima_id')";

    if (mysqli_query($conn, $query_insert)) {
        echo "<script>
                alert('Transaksi angsuran berhasil dicatat!');
                window.location.href = 'angsuran_tampil.php';
              </script>";
        exit();
    } else {
        $pesan_gagal = "Gagal mencatat angsuran: " . mysqli_error($conn);
    }
}

include 'header.php';
?>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-danger text-white py-3">
                    <h5 class="mb-0 fw-bold">Form Input Pembayaran Angsuran</h5>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (!empty($pesan_gagal)) : ?>
                        <div class="alert alert-danger"><?php echo $pesan_gagal; ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <input type="hidden" name="penerima_id" value="<?php echo $session_penerima_id; ?>">

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Pilih Pinjaman Anggota</label>
                            <select name="pinjaman_id" class="form-select" required>
                                <option value="" selected disabled>-- Pilih Kode Pinjaman - Nama Anggota --</option>
                                <?php
                                $query_pinjaman = "SELECT p.id, p.no_pinjaman, a.nama_lengkap 
                                                   FROM pinjaman p 
                                                   JOIN anggota a ON p.anggota_id = a.id 
                                                   ORDER BY p.id DESC";
                                $res_pinjaman = mysqli_query($conn, $query_pinjaman);
                                while ($pinjam = mysqli_fetch_assoc($res_pinjaman)) {
                                    echo "<option value='".$pinjam['id']."'>".$pinjam['no_pinjaman']." - ".$pinjam['nama_lengkap']."</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Angsuran Ke-</label>
                                <input type="number" name="angsuran_ke" class="form-control" min="1" placeholder="Contoh: 1" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Tanggal Pembayaran</label>
                                <input type="date" name="tanggal_bayar" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Jumlah Bayar (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="jumlah_bayar" class="form-control" placeholder="Contoh: 500000" min="1" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Denda (Rp) - <span class="text-muted">Opsional</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="denda" class="form-control" placeholder="0" min="0" value="0">
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" name="simpan_angsuran" class="btn btn-danger py-2 fw-semibold">Simpan Transaksi Angsuran</button>
                            <a href="angsuran_tampil.php" class="btn btn-outline-secondary py-2">Batal</a>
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