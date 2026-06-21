<?php
// index_simpanan.php
session_start();
include 'koneksi.php';

// Proteksi halaman: Hanya Admin dan Bendahara yang boleh mengakses
if (!isset($_SESSION['logged_in']) || ($_SESSION['role_name'] !== 'admin' && $_SESSION['role_name'] !== 'bendahara')) {
    header("Location: index.php");
    exit();
}

// 1. Hitung Statistik Simpanan Berdasarkan Jenis untuk Card Ringkasan
$query_pokok    = mysqli_query($conn, "SELECT SUM(jumlah) AS total FROM simpanan WHERE jenis_simpanan = 'pokok'");
$query_wajib    = mysqli_query($conn, "SELECT SUM(jumlah) AS total FROM simpanan WHERE jenis_simpanan = 'wajib'");
$query_sukarela = mysqli_query($conn, "SELECT SUM(jumlah) AS total FROM simpanan WHERE jenis_simpanan = 'sukarela'");

$total_pokok    = mysqli_fetch_assoc($query_pokok)['total'] ?? 0;
$total_wajib    = mysqli_fetch_assoc($query_wajib)['total'] ?? 0;
$total_sukarela = mysqli_fetch_assoc($query_sukarela)['total'] ?? 0;

include 'header.php'; // Memanggil Bootstrap CSS offline
?>

<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Panel Transaksi Simpanan</h3>
            <p class="text-muted small mb-0">Pantau tabungan masuk, iuran wajib bulanan, dan akumulasi saldo simpanan anggota.</p>
        </div>
        <a href="tambah_simpanan.php" class="btn btn-danger fw-semibold px-4 shadow-sm">+ Input Simpanan Baru</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-white rounded-3">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase text-xs fw-bold text-muted">Total Pokok</span>
                        <span class="fs-4">🏦</span>
                    </div>
                    <h4 class="fw-bold text-primary mb-1">Rp <?php echo number_format($total_pokok, 0, ',', '.'); ?></h4>
                    <small class="text-muted small">Uang registrasi awal anggota</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-white rounded-3">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase text-xs fw-bold text-muted">Total Wajib</span>
                        <span class="fs-4">🗓️</span>
                    </div>
                    <h4 class="fw-bold text-warning mb-1">Rp <?php echo number_format($total_wajib, 0, ',', '.'); ?></h4>
                    <small class="text-muted small">Akumulasi iuran bulanan tetap</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-white rounded-3">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase text-xs fw-bold text-muted">Total Sukarela</span>
                        <span class="fs-4">💰</span>
                    </div>
                    <h4 class="fw-bold text-success mb-1">Rp <?php echo number_format($total_sukarela, 0, ',', '.'); ?></h4>
                    <small class="text-muted small">Tabungan bebas ditarik kapan saja</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold">Riwayat Arus Masuk Tabungan Anggota</h6>
            <span class="badge bg-danger text-uppercase">Buku Kas</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 5%;">No</th>
                            <th style="width: 25%;">Identitas Anggota</th>
                            <th style="width: 20%;">Tanggal Transaksi</th>
                            <th style="width: 20%;">Jenis Simpanan</th>
                            <th style="width: 18%;">Jumlah Setoran</th>
                            <th class="text-center" style="width: 12%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Mengambil relasi data transaksi simpanan dengan data anggota
                        $query_tampil = "SELECT s.*, a.nama_lengkap, a.no_anggota 
                                         FROM simpanan s 
                                         JOIN anggota a ON s.anggota_id = a.id 
                                         ORDER BY s.id DESC";
                        $result_tampil = mysqli_query($conn, $query_tampil);
                        $no = 1;

                        if ($result_tampil && mysqli_num_rows($result_tampil) > 0) {
                            while ($row = mysqli_fetch_assoc($result_tampil)) {
                                $jenis = $row['jenis_simpanan'];
                                
                                // Pewarnaan Badge Jenis Simpanan
                                if ($jenis == 'pokok') {
                                    $badge_class = 'bg-primary';
                                } elseif ($jenis == 'wajib') {
                                    $badge_class = 'bg-warning text-dark';
                                } else {
                                    $badge_class = 'bg-success';
                                }
                                ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-secondary"><?php echo $no++; ?></td>
                                    <td>
                                        <span class="fw-bold text-dark"><?php echo htmlspecialchars($row['nama_lengkap']); ?></span>
                                        <br><small class="text-muted">No. Agt: <?php echo htmlspecialchars($row['no_anggota']); ?></small>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-dark">📅 <?php echo date('d-m-Y', strtotime($row['tanggal_transaksi'])); ?></span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $badge_class; ?> text-uppercase px-2 py-1" style="font-size: 0.75rem;">
                                            Simpanan <?php echo $jenis; ?>
                                        </span>
                                    </td>
                                    <td class="fw-bold text-dark">Rp <?php echo number_format($row['jumlah'], 0, ',', '.'); ?></td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="simpanan_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning py-1 px-2" title="Edit Transaksi">
                                                ✏️ Edit
                                            </a>
                                            <a href="simpanan_hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="return confirm('Apakah Anda yakin ingin membatalkan/menghapus transaksi setoran milik <?php echo htmlspecialchars($row['nama_lengkap']); ?>?')" title="Hapus Transaksi">
                                                🗑️ Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center text-muted py-4'>Belum ada data setoran simpanan masuk.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="dashboard.php" class="btn btn-secondary fw-bold">← Kembali ke Dashboard Utama</a>
    </div>
</div>

<?php 
include 'footer.php'; // Memanggil Bootstrap JS offline
?>