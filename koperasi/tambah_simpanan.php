<?php
// tambah_simpanan.php
session_start();
include 'koneksi.php';

// Proteksi halaman: Hanya Admin dan Bendahara yang boleh menginput simpanan
if (!isset($_SESSION['logged_in']) || ($_SESSION['role_name'] !== 'admin' && $_SESSION['role_name'] !== 'bendahara')) {
    header("Location: index.php");
    exit();
}

// Mengambil ID User Petugas yang sedang login dari session asli
$session_user_id = $_SESSION['user_id'] ?? 1; 

include 'header.php'; // Memanggil Bootstrap CSS offline
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-danger text-white py-3">
                    <h5 class="mb-0 fw-bold">Koperasi Merah Putih - Input Simpanan</h5>
                </div>
                <div class="card-body p-4">
                    <form action="simpanan_proses.php" method="POST">
                        
                        <input type="hidden" name="created_by" value="<?php echo $session_user_id; ?>">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pilih Anggota</label>
                            <select name="anggota_id" class="form-select" required>
                                <option value="" selected disabled>-- Pilih Anggota Koperasi --</option>
                                <?php
                                // Mengambil data anggota yang statusnya aktif
                                $query_anggota = "SELECT id, no_anggota, nama_lengkap FROM anggota WHERE status_keanggotaan = 'aktif' ORDER BY nama_lengkap ASC";
                                $tampil_anggota = mysqli_query($conn, $query_anggota);
                                while($row = mysqli_fetch_assoc($tampil_anggota)) {
                                    echo "<option value='".$row['id']."'>".$row['no_anggota']." - ".$row['nama_lengkap']."</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Simpanan</label>
                            <select name="jenis_simpanan" class="form-select" required>
                                <option value="" selected disabled>-- Pilih Jenis Simpanan --</option>
                                <option value="pokok">Simpanan Pokok</option>
                                <option value="wajib">Simpanan Wajib</option>
                                <option value="sukarela">Simpanan Sukarela</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jumlah Setoran (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="jumlah" class="form-control" min="1" placeholder="Masukkan nominal" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Transaksi</label>
                            <input type="date" name="tanggal_transaksi" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Keterangan (Opsional)</label>
                            <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan tambahan..."></textarea>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" name="proses_simpan" class="btn btn-danger py-2 fw-semibold">Simpan Transaksi</button>
                            <a href="index_simpanan.php" class="btn btn-outline-secondary py-2">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
include 'footer.php'; // Memanggil Bootstrap JS offline standar
?>