<?php
// index_pinjaman.php
session_start();
include 'koneksi.php';

// Proteksi halaman: Hanya Admin dan Bendahara yang boleh mengakses
if (!isset($_SESSION['logged_in']) || ($_SESSION['role_name'] !== 'admin' && $_SESSION['role_name'] !== 'bendahara')) {
    header("Location: index.php");
    exit();
}

// 1. Hitung Statistik Pinjaman untuk Ringkasan Card (SUDAH DIPERBAIKI)
$query_total_pinjam = mysqli_query($conn, "SELECT SUM(jumlah_pinjaman) AS total FROM pinjaman WHERE status = 'belum_lunas'");
$query_peminjam_aktif = mysqli_query($conn, "SELECT COUNT(DISTINCT anggota_id) AS total_orang FROM pinjaman WHERE status = 'belum_lunas'");
$query_total_lunas   = mysqli_query($conn, "SELECT COUNT(id) AS total_kasus FROM pinjaman WHERE status = 'lunas'");

$total_outstanding  = mysqli_fetch_assoc($query_total_pinjam)['total'] ?? 0;
$total_peminjam      = mysqli_fetch_assoc($query_peminjam_aktif)['total_orang'] ?? 0;
$total_lunas         = mysqli_fetch_assoc($query_total_lunas)['total_kasus'] ?? 0;

include 'header.php'; // Memanggil Bootstrap CSS offline
?>

<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Panel Utama Pinjaman</h3>
            <p class="text-muted small mb-0">Kelola pengajuan, sirkulasi dana, dan status kelancaran kredit anggota.</p>
        </div>
        <a href="pinjaman_tambah.php" class="btn btn-danger fw-semibold px-4 shadow-sm">+ Tambah Pinjaman Baru</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-white rounded-3">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase text-xs fw-bold text-muted">Total Dana Keluar</span>
                        <span class="fs-4">💸</span>
                    </div>
                    <h4 class="fw-bold text-danger mb-1">Rp <?php echo number_format($total_outstanding, 0, ',', '.'); ?></h4>
                    <small class="text-muted small">Pinjaman yang belum lunas</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-white rounded-3">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase text-xs fw-bold text-muted">Peminjam Aktif</span>
                        <span class="fs-4">👥</span>
                    </div>
                    <h4 class="fw-bold text-dark mb-1"><?php echo $total_peminjam; ?> Anggota</h4>
                    <small class="text-muted small">Sedang memiliki cicilan berjalan</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-white rounded-3">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase text-xs fw-bold text-muted">Kontrak Selesai</span>
                        <span class="fs-4">✅</span>
                    </div>
                    <h4 class="fw-bold text-success mb-1"><?php echo $total_lunas; ?> Transaksi</h4>
                    <small class="text-muted small">Pinjaman yang sudah lunas</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold">Daftar Kontrak Kredit Pembiayaan</h6>
            <span class="badge bg-danger text-uppercase">Data Terbaru</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 5%;">No</th>
                            <th style="width: 15%;">No. Pinjaman</th>
                            <th style="width: 25%;">Nama Anggota</th>
                            <th style="width: 15%;">Jumlah Pinjaman</th>
                            <th style="width: 10%;">Bunga</th>
                            <th style="width: 10%;">Tenor</th>
                            <th style="width: 10%;">Status</th>
                            <th class="text-center" style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Mengambil relasi data dari tabel pinjaman dan anggota sesuai struktur database kamu
                        $query_tampil = "SELECT p.*, a.nama_lengkap, a.no_anggota 
                                         FROM pinjaman p 
                                         JOIN anggota a ON p.anggota_id = a.id 
                                         ORDER BY p.id DESC";
                        $result_tampil = mysqli_query($conn, $query_tampil);
                        $no = 1;

                        if ($result_tampil && mysqli_num_rows($result_tampil) > 0) {
                            while ($row = mysqli_fetch_assoc($result_tampil)) {
                                $status = $row['status'];
                                $badge_color = ($status == 'lunas') ? 'bg-success' : 'bg-danger';
                                $status_text = ($status == 'lunas') ? 'LUNAS' : 'BELUM LUNAS';
                                ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-secondary"><?php echo $no++; ?></td>
                                    <td>
                                        <span class="fw-bold text-dark"><?php echo htmlspecialchars($row['no_pinjaman']); ?></span>
                                        <br><small class="text-muted">📅 <?php echo date('d-m-Y', strtotime($row['tanggal_pengajuan'])); ?></small>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-danger"><?php echo htmlspecialchars($row['nama_lengkap']); ?></span>
                                        <br><small class="text-muted">No. Agt: <?php echo $row['no_anggota']; ?></small>
                                    </td>
                                    <td class="fw-bold text-dark">Rp <?php echo number_format($row['jumlah_pinjaman'], 0, ',', '.'); ?></td>
                                    <td><?php echo $row['bunga_persen']; ?>% <small class="text-muted">/bln</small></td>
                                    <td><span class="badge bg-secondary"><?php echo $row['durasi_bulan']; ?> Bln</span></td>
                                    <td>
                                        <span class="badge <?php echo $badge_color; ?> px-2 py-1" style="font-size: 0.75rem;">
                                            <?php echo $status_text; ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="angsuran_tambah.php?pinjaman_id=<?php echo $row['id']; ?>" class="btn btn-outline-success fw-semibold">Bayar</a>
                                            <a href="pinjaman_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-secondary">Edit</a>
                                            <a href="pinjaman_hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus kontrak pinjaman <?php echo htmlspecialchars($row['no_pinjaman']); ?> milik <?php echo htmlspecialchars($row['nama_lengkap']); ?>?')">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center text-muted py-4'>Belum ada data transaksi pinjaman.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary">← Kembali ke Dashboard Utama</a>
    </div>
</div>

<?php 
include 'footer.php'; // Memanggil Bootstrap JS offline
?>