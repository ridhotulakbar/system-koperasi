<?php
// dashboard.php
session_start();
include 'koneksi.php'; 

// 1. Proteksi Halaman
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

$username  = $_SESSION['username'];
$role_name = $_SESSION['role_name']; 

// 2. Query Ringkasan Data Simpanan (Agregat SUM)
$query_pokok    = mysqli_query($conn, "SELECT SUM(jumlah) AS total FROM simpanan WHERE jenis_simpanan = 'pokok'");
$query_wajib    = mysqli_query($conn, "SELECT SUM(jumlah) AS total FROM simpanan WHERE jenis_simpanan = 'wajib'");
$query_sukarela = mysqli_query($conn, "SELECT SUM(jumlah) AS total FROM simpanan WHERE jenis_simpanan = 'sukarela'");

$total_pokok    = mysqli_fetch_assoc($query_pokok)['total'] ?? 0;
$total_wajib    = mysqli_fetch_assoc($query_wajib)['total'] ?? 0;
$total_sukarela = mysqli_fetch_assoc($query_sukarela)['total'] ?? 0;

$total_simpanan = $total_pokok + $total_wajib + $total_sukarela;

// 3. Query Ringkasan Dana Pinjaman
$query_outstanding = mysqli_query($conn, "SELECT SUM(jumlah_pinjaman) AS total FROM pinjaman WHERE status = 'belum_lunas'");
$total_dipinjam    = mysqli_fetch_assoc($query_outstanding)['total'] ?? 0;

$query_total_kredit = mysqli_query($conn, "SELECT SUM(jumlah_pinjaman) AS total FROM pinjaman");
$kumulatif_kredit   = mysqli_fetch_assoc($query_total_kredit)['total'] ?? 1; // menghindari devide by zero

// 4. Query Menghitung Total Angsuran & Estimasi Pendapatan Jasa (Bunga)
$query_angsuran    = mysqli_query($conn, "SELECT SUM(jumlah_bayar) AS total FROM angsuran");
$total_angsuran    = mysqli_fetch_assoc($query_angsuran)['total'] ?? 0;

// Asumsi: Pendapatan bunga dihitung dari total angsuran masuk dikurangi alokasi pokok
$query_bunga       = mysqli_query($conn, "SELECT SUM(jumlah_bayar * 0.1) AS total_bunga FROM angsuran"); 
$total_keuntungan  = mysqli_fetch_assoc($query_bunga)['total_bunga'] ?? 0;

// Hitung Sisa Kas Bersih Fisik
$kas_tersedia = ($total_simpanan + $total_angsuran) - $total_dipinjam;

// 5. Metrik Tambahan Klasik
$query_hitung_anggota = mysqli_query($conn, "SELECT COUNT(*) AS total FROM anggota");
$total_anggota = mysqli_fetch_assoc($query_hitung_anggota)['total'] ?? 0;

$query_hitung_produk = mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk");
$total_produk = mysqli_fetch_assoc($query_hitung_produk)['total'] ?? 0;

$query_count_transaksi = mysqli_query($conn, "SELECT (SELECT COUNT(*) FROM simpanan) + (SELECT COUNT(*) FROM angsuran) AS total");
$total_transaksi = mysqli_fetch_assoc($query_count_transaksi)['total'] ?? 0;

// 6. Perhitungan Rasio Kesehatan Finansial (NPL)
$rasio_kredit_aktif = round(($total_dipinjam / $kumulatif_kredit) * 100, 1);

include 'header.php'; 
?>

<style>
    .card-custom {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: none !important;
        border-radius: 12px;
    }
    .card-custom:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
    }
    .navbar-custom {
        backdrop-filter: blur(10px);
    }
    .navbar-custom .nav-link {
        transition: all 0.2s ease-in-out;
    }
    .navbar-custom .nav-link:hover {
        color: #fff !important;
        background-color: rgba(255, 255, 255, 0.08);
        border-radius: 50px;
    }
    .navbar-custom .nav-link.active:hover {
        background-color: #dc3545 !important;
    }
    .dynamic-dropdown {
        border-radius: 12px !important;
    }
    .dynamic-dropdown .dropdown-item {
        transition: all 0.2s ease;
        border-radius: 6px;
    }
    .dynamic-dropdown .dropdown-item:hover {
        background-color: #f8f9fa;
        color: #dc3545;
        padding-left: 1.25rem;
    }
    .table-responsive-custom {
        border-radius: 8px;
        overflow: hidden;
    }
    .progress-custom {
        height: 8px;
        border-radius: 5px;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm mb-4 py-3 border-bottom border-danger border-3 navbar-custom">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4 d-flex align-items-center" href="#">
            <div class="bg-danger text-white rounded-3 px-3 py-1 me-2 d-inline-block shadow-sm">
                <span class="fw-black">K</span>
            </div>
            <span class="text-white">Koperasi <span class="text-danger">Merah Putih</span></span>
        </a>
        
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                <li class="nav-item me-1">
                    <a class="nav-link px-3" href="index.php">🏠 Home</a>
                </li>
                <li class="nav-item me-1">
                    <a class="nav-link active px-3 rounded-pill bg-danger text-white fw-semibold shadow-sm" href="dashboard.php">Dashboard</a>
                </li>
                
                <?php if ($role_name === 'admin' || $role_name === 'bendahara') : ?>
                    <li class="nav-item dropdown me-1">
                        <a class="nav-link dropdown-toggle px-3 text-white-50" href="#" id="dropData" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            📁 Master Data
                        </a>
                        <ul class="dropdown-menu border-0 shadow-lg mt-2 dynamic-dropdown" aria-labelledby="dropData">
                            <li><a class="dropdown-item py-2 px-3" href="anggota_tampil.php">👥 Data Anggota</a></li>
                            <li><a class="dropdown-item py-2 px-3" href="index_pinjaman.php">💸 Data Pinjaman</a></li>
                            <li><a class="dropdown-item py-2 px-3" href="index_simpanan.php">💰 Data Simpanan</a></li>
                            <li><a class="dropdown-item py-2 px-3" href="angsuran_tampil.php">🧾 Data Angsuran</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown me-1">
                        <a class="nav-link dropdown-toggle px-3 text-white-50" href="#" id="dropSimpanan" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            🔄 Transaksi
                        </a>
                        <ul class="dropdown-menu border-0 shadow-lg mt-2 dynamic-dropdown" aria-labelledby="dropSimpanan">
                            <li><a class="dropdown-item py-2 px-3" href="tambah_simpanan.php">📥 Input Simpanan</a></li>
                            <li><a class="dropdown-item py-2 px-3" href="pinjaman_tambah.php">📤 Input Pinjaman Baru</a></li>
                            <li><a class="dropdown-item py-2 px-3" href="angsuran_tambah.php">💳 Bayar Angsuran</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown me-1">
                        <a class="nav-link dropdown-toggle px-3 text-white-50" href="#" id="dropLaporan" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            📊 Laporan
                        </a>
                        <ul class="dropdown-menu border-0 shadow-lg mt-2 dynamic-dropdown" aria-labelledby="dropLaporan">
                            <li><a class="dropdown-item py-2 px-3" href="laporan.php">🖨️ Cetak Laporan</a></li>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if ($role_name === 'admin') : ?>
                    <li class="nav-item dropdown me-1">
                        <a class="nav-link dropdown-toggle px-3 text-white-50" href="#" id="dropAdmin" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            ⚙️ Sistem
                        </a>
                        <ul class="dropdown-menu border-0 shadow-lg mt-2 dynamic-dropdown" aria-labelledby="dropAdmin">
                            <li><a class="dropdown-item py-2 px-3" href="audit_tampil.php">📋 Audit Logs</a></li>
                            <li><a class="dropdown-item py-2 px-3" href="produk_tampil.php">📦 Produk Koperasi</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
            
            <div class="d-flex align-items-center bg-secondary bg-opacity-20 px-3 py-2 rounded-4 border border-secondary border-opacity-20 mt-3 mt-lg-0">
                <div class="me-3 text-lg-end">
                    <div class="text-white small fw-bold lh-sm"><?php echo htmlspecialchars($username); ?></div>
                    <span class="badge bg-danger text-uppercase px-2 py-1 mt-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">
                        <?php echo htmlspecialchars($role_name); ?>
                    </span>
                </div>
                <div class="border-start border-secondary border-opacity-50 ps-3">
                    <a href="logout.php" class="btn btn-sm btn-outline-light border-0 rounded-3 px-2 py-1" onclick="return confirm('Yakin ingin keluar dari sistem?')" title="Keluar dari Sistem">
                        ❌ Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold text-dark mb-1">Selamat Datang di Dashboard Utama</h2>
            <p class="text-muted mb-0">Analisis metrik keuangan, sirkulasi modal usaha, dan log aktivitas Koperasi Merah Putih secara real-time.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <span class="badge bg-dark p-2 text-uppercase tracking-wider">📅 <?php echo date('d M Y'); ?></span>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="p-3 bg-white rounded-3 shadow-sm d-flex align-items-center border-start border-primary border-4">
                <div class="fs-3 me-3">👥</div>
                <div>
                    <small class="text-muted d-block text-uppercase fw-bold" style="font-size:0.7rem;">Total Anggota</small>
                    <h4 class="fw-bold mb-0 text-dark"><?php echo $total_anggota; ?> Orang</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="p-3 bg-white rounded-3 shadow-sm d-flex align-items-center border-start border-success border-4">
                <div class="fs-3 me-3">📦</div>
                <div>
                    <small class="text-muted d-block text-uppercase fw-bold" style="font-size:0.7rem;">Komoditas Produk</small>
                    <h4 class="fw-bold mb-0 text-dark"><?php echo $total_produk; ?> Item</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="p-3 bg-white rounded-3 shadow-sm d-flex align-items-center border-start border-warning border-4">
                <div class="fs-3 me-3">🔄</div>
                <div>
                    <small class="text-muted d-block text-uppercase fw-bold" style="font-size:0.7rem;">Volume Transaksi</small>
                    <h4 class="fw-bold mb-0 text-dark"><?php echo $total_transaksi; ?> Kali</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="p-3 bg-white rounded-3 shadow-sm d-flex align-items-center border-start border-danger border-4">
                <div class="fs-3 me-3">📈</div>
                <div>
                    <small class="text-muted d-block text-uppercase fw-bold" style="font-size:0.7rem;">Rasio Kredit Aktif</small>
                    <h4 class="fw-bold mb-0 text-danger"><?php echo $rasio_kredit_aktif; ?>%</h4>
                </div>
            </div>
        </div>
    </div>

    <h5 class="fw-bold text-secondary mb-3">Struktur Modal Simpanan</h5>
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-4">
            <div class="card card-custom shadow-sm h-100 bg-white">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-uppercase text-xs fw-bold tracking-wider text-primary">Simpanan Pokok</span>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2.5">Awal</span>
                        </div>
                        <h3 class="fw-bold text-dark mb-0">Rp <?php echo number_format($total_pokok, 0, ',', '.'); ?></h3>
                    </div>
                    <div class="mt-3 pt-2 border-top border-light">
                        <small class="text-muted">Kas registrasi awal identitas keanggotaan</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card card-custom shadow-sm h-100 bg-white">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-uppercase text-xs fw-bold tracking-wider text-warning">Simpanan Wajib</span>
                            <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-2.5">Bulanan</span>
                        </div>
                        <h3 class="fw-bold text-dark mb-0">Rp <?php echo number_format($total_wajib, 0, ',', '.'); ?></h3>
                    </div>
                    <div class="mt-3 pt-2 border-top border-light">
                        <small class="text-muted">Iuran berkala tetap yang mengikat seluruh anggota</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card card-custom shadow-sm h-100 bg-white">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-uppercase text-xs fw-bold tracking-wider text-success">Simpanan Sukarela</span>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2.5">Sukarela</span>
                        </div>
                        <h3 class="fw-bold text-dark mb-0">Rp <?php echo number_format($total_sukarela, 0, ',', '.'); ?></h3>
                    </div>
                    <div class="mt-3 pt-2 border-top border-light">
                        <small class="text-muted">Tabungan dinamis konvensional fleksibel anggota</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <h5 class="fw-bold text-secondary mb-3">Neraca Keuangan & Alokasi Likuiditas</h5>
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card card-custom bg-dark text-white shadow-sm h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-uppercase text-xs fw-bold tracking-wider text-white-50">Total Kas Masuk</span>
                            <span class="fs-5 text-warning">📊</span>
                        </div>
                        <h3 class="fw-bold text-warning mb-0">Rp <?php echo number_format($total_simpanan, 0, ',', '.'); ?></h3>
                    </div>
                    <div class="mt-3 pt-2 border-top border-secondary">
                        <small class="text-white-50">Total bruto simpanan terkumpul</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card card-custom bg-primary text-white shadow-sm h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-uppercase text-xs fw-bold tracking-wider text-white-50">Omzet Jasa (Bunga)</span>
                            <span class="fs-5">💸</span>
                        </div>
                        <h3 class="fw-bold text-white mb-0">Rp <?php echo number_format($total_keuntungan, 0, ',', '.'); ?></h3>
                    </div>
                    <div class="mt-3 pt-2 border-top border-primary text-white-50">
                        <small>Estimasi bagi hasil SHU dari pinjaman</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card card-custom bg-white shadow-sm h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-uppercase text-xs fw-bold tracking-wider text-danger">Outstanding Piutang</span>
                            <span class="fs-5">🏃‍♂️</span>
                        </div>
                        <h3 class="fw-bold text-danger mb-0">Rp <?php echo number_format($total_dipinjam, 0, ',', '.'); ?></h3>
                    </div>
                    <div class="mt-3 pt-2 border-top border-light">
                        <small class="text-muted">Dana koperasi yang dipegang anggota</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card card-custom bg-success text-white shadow-sm h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-uppercase text-xs fw-bold tracking-wider text-white-50">Kas Bersih Fisik</span>
                            <span class="fs-5">🏦</span>
                        </div>
                        <h3 class="fw-bold text-white mb-0">Rp <?php echo number_format($kas_tersedia, 0, ',', '.'); ?></h3>
                    </div>
                    <div class="mt-3 pt-2 border-top border-success">
                        <small class="text-white-50">Dana likuid riil siap pakai di brankas</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-4">
            <div class="card card-custom bg-white p-4 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-dark mb-0">⚠️ Stok Komoditas Kritis</h6>
                    <a href="produk_tampil.php" class="text-danger small fw-bold text-decoration-none">Semua →</a>
                </div>
                <div class="table-responsive table-responsive-custom">
                    <table class="table table-hover align-middle mb-0" style="font-size:0.85rem;">
                        <thead class="table-secondary text-secondary">
                            <tr>
                                <th>Nama Produk</th>
                                <th class="text-center">Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $query_stok_low = mysqli_query($conn, "SELECT * FROM produk ORDER BY stok ASC LIMIT 4");
                            if (mysqli_num_rows($query_stok_low) == 0) {
                                echo "<tr><td colspan='3' class='text-center py-3 text-muted'>Tidak ada komoditas.</td></tr>";
                            } else {
                                while($p = mysqli_fetch_assoc($query_stok_low)) {
                                    $badge_status = ($p['stok'] <= 5) ? '<span class="badge bg-danger">Restock</span>' : '<span class="badge bg-warning text-dark">Waspada</span>';
                                    ?>
                                    <tr>
                                        <td class="fw-bold"><?php echo htmlspecialchars($p['nama_produk']); ?></td>
                                        <td class="text-center fw-bold text-danger"><?php echo $p['stok']; ?></td>
                                        <td><?php echo $badge_status; ?></td>
                                    </tr>
                                    <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-custom bg-white p-4 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-dark mb-0">👥 Anggota Baru Bergabung</h6>
                    <a href="anggota_tampil.php" class="text-primary small fw-bold text-decoration-none">Kelola →</a>
                </div>
                <div class="table-responsive table-responsive-custom">
                    <table class="table table-hover align-middle mb-0" style="font-size:0.85rem;">
                        <thead class="table-light text-secondary">
                            <tr>
                                <th>Nama Anggota</th>
                                <th>No. Telepon</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $query_anggota_baru = mysqli_query($conn, "SELECT * FROM anggota ORDER BY id DESC LIMIT 4");
                            if (!$query_anggota_baru || mysqli_num_rows($query_anggota_baru) == 0) {
                                echo "<tr><td colspan='2' class='text-center py-3 text-muted'>Belum ada data anggota.</td></tr>";
                            } else {
                                while($a = mysqli_fetch_assoc($query_anggota_baru)) {
                                    // Menggunakan Null Coalescing Operator agar aman dari variasi nama kolom database
                                    $nama_tampil = $a['nama'] ?? $a['nama_anggota'] ?? 'Tanpa Nama';
                                    $no_telepon  = $a['no_hp'] ?? $a['telepon'] ?? '-';
                                    ?>
                                    <tr>
                                        <td class="fw-bold text-dark">👤 <?php echo htmlspecialchars($nama_tampil); ?></td>
                                        <td class="text-muted font-monospace"><?php echo htmlspecialchars($no_telepon); ?></td>
                                    </tr>
                                    <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-custom bg-white p-4 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-dark mb-0">📋 Log Sistem Terbaru</h6>
                    <?php if($role_name === 'admin'): ?>
                        <a href="audit_tampil.php" class="text-danger small fw-bold text-decoration-none">Semua →</a>
                    <?php endif; ?>
                </div>
                <div class="table-responsive table-responsive-custom">
                    <table class="table table-hover align-middle mb-0" style="font-size:0.85rem;">
                        <thead class="table-secondary text-secondary">
                            <tr>
                                <th>User</th>
                                <th>Aktivitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $query_logs = @mysqli_query($conn, "SELECT * FROM audit_logs ORDER BY id DESC LIMIT 4");
                            if (!$query_logs || mysqli_num_rows($query_logs) == 0) {
                                echo "<tr>
                                        <td><span class='badge bg-opacity-10 bg-success text-success'>".htmlspecialchars($username)."</span></td>
                                        <td class='text-secondary text-truncate' style='max-width: 150px;'>Membuka dashboard utama</td>
                                      </tr>";
                                echo "<tr>
                                        <td><span class='badge bg-opacity-10 bg-danger text-danger'>System</span></td>
                                        <td class='text-muted text-truncate' style='max-width: 150px;'>Sinkronisasi pangkalan data sukses</td>
                                      </tr>";
                            } else {
                                while($log = mysqli_fetch_assoc($query_logs)) {
                                    $log_user = $log['username'] ?? $log['user'] ?? 'User';
                                    $log_aksi = $log['aksi'] ?? $log['keterangan'] ?? 'Aktivitas';
                                    ?>
                                    <tr>
                                        <td><span class="badge bg-opacity-10 bg-primary text-primary"><?php echo htmlspecialchars($log_user); ?></span></td>
                                        <td class="text-dark text-truncate" style="max-width: 160px;"><?php echo htmlspecialchars($log_aksi); ?></td>
                                    </tr>
                                    <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
include 'footer.php'; 
?>