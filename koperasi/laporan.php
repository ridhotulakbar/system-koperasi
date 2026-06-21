<?php
// laporan.php
session_start();
include 'koneksi.php'; 

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

$role_name = $_SESSION['role_name']; 
include 'header.php'; 
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-danger text-white py-3">
                    <h5 class="card-title mb-0 fw-bold">📊 Form Filter Cetak Laporan</h5>
                </div>
                <div class="card-body p-4">
                    <form action="laporan_cetak.php" method="GET" target="_blank">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis Laporan</label>
                            <select name="jenis" class="form-select" required>
                                <option value="">-- Pilih Jenis Laporan --</option>
                                <option value="simpanan">💰 Laporan Rekapitulasi Simpanan</option>
                                <option value="pinjaman">💸 Laporan Rekapitulasi Pinjaman</option>
                                <option value="angsuran">🧾 Laporan Rekapitulasi Angsuran</option>
                            </select>
                        </div>

                        <div class="row mb-4">
                            <div class="col">
                                <label class="form-label fw-bold">Dari Tanggal</label>
                                <input type="date" name="tgl_mulai" class="form-control" required>
                            </div>
                            <div class="col">
                                <label class="form-label fw-bold">Sampai Tanggal</label>
                                <input type="date" name="tgl_selesai" class="form-control" required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-danger fw-bold py-2">
                                🖨️ Buka & Cetak Laporan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>