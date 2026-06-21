<?php
// index.php
session_start();
include 'koneksi.php';

// Cek status login user
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$username     = $_SESSION['username'] ?? '';
$role_name    = $_SESSION['role_name'] ?? '';

// =========================================================================
// QUERY STATISTIK RIIL DARI DATABASE (UNTUK MENAMPILKAN DATA DI HOME)
// =========================================================================
// 1. Hitung Total Anggota Terdaftar
$q_anggota = mysqli_query($conn, "SELECT COUNT(*) AS total FROM anggota");
$total_anggota = mysqli_fetch_assoc($q_anggota)['total'] ?? 0;

// 2. Hitung Total Seluruh Simpanan (Pokok + Wajib + Sukarela)
$q_simpanan = mysqli_query($conn, "SELECT SUM(jumlah) AS total FROM simpanan");
$total_simpanan = mysqli_fetch_assoc($q_simpanan)['total'] ?? 0;

// 3. Hitung Total Pinjaman yang Pernah Disalurkan
$q_pinjaman = mysqli_query($conn, "SELECT SUM(jumlah_pinjaman) AS total FROM pinjaman");
$total_pinjaman = mysqli_fetch_assoc($q_pinjaman)['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Koperasi Merah Putih</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fcfcfc;
        }
        
        /* =========================================================================
           REVISI STYLE NAVBAR: Modern Glassmorphism & Sticky
           ========================================================================= */
        .navbar-custom {
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            background-color: rgba(33, 37, 41, 0.95) !important; /* Gelap premium transparan */
            z-index: 1020;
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
            z-index: 1030;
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

        /* =========================================================================
           PERBAIKAN: Mengganti Latar Belakang Menjadi Gambar PNG + Gradasi Koperasi
           ========================================================================= */
        .hero-bg {
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0.5) 100%), 
                        url('gambar/pemandangan.jpg') no-repeat center center;
            background-size: cover;
            position: relative;
            overflow: hidden;
            padding: 100px 0;
            
        }
        .hero-bg::after {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 50%;
            top: -100px;
            right: -100px;
        }
        /* Card Hover Effects */
        .hover-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 12px;
        }
        .hover-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
        }
        /* Timeline Step styling */
        .step-icon {
            width: 60px;
            height: 60px;
            line-height: 60px;
            background-color: #dc3545;
            color: white;
            font-size: 24px;
            border-radius: 50%;
            margin: 0 auto 15px;
            display: block;
            text-align: center;
            box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3);
        }
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm mb-0 py-3 border-bottom border-danger border-3 navbar-custom">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4 d-flex align-items-center" href="index.php">
            <div class="bg-danger text-white rounded-3 px-3 py-1 me-2 d-inline-block shadow-sm">
                <span class="fw-black">K</span>
            </div>
            <span class="text-white">Koperasi <span class="text-danger">Merah Putih</span></span>
        </a>
        
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavNav" aria-controls="navbarNavNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNavNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                <li class="nav-item">
                    <a class="nav-link active px-3 rounded-pill bg-danger text-white fw-semibold shadow-sm" href="index.php">🏠 Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 text-white-50" href="#layanan">Layanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 text-white-50" href="#alur">Alur Kerja</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 text-white-50" href="#faq">FAQ</a>
                </li>
            </ul>
            
            <div class="d-flex align-items-center">
                <?php if ($is_logged_in) : ?>
                    <div class="dropdown">
                        <button class="btn btn-outline-light dropdown-toggle rounded-4 px-4 py-2 border-secondary border-opacity-50" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: rgba(255,255,255,0.05);">
                            👤 <span class="fw-semibold text-white"><?php echo htmlspecialchars($username); ?></span>
                            <span class="badge bg-danger ms-1 text-uppercase" style="font-size: 0.65rem;"><?php echo htmlspecialchars($role_name); ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2 dynamic-dropdown">
                            <li><a class="dropdown-item py-2 px-3 fw-semibold" href="dashboard.php">💻 Panel Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2 px-3 text-danger fw-semibold" href="logout.php" onclick="return confirm('Keluar dari sistem?')">🚪 Keluar/Logout</a></li>
                        </ul>
                    </div>
                <?php else : ?>
                    <a href="login.php" class="btn btn-danger fw-bold rounded-pill px-4 py-2 shadow-sm border border-2 border-light border-opacity-10">🔐 Masuk Ke Sistem</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<header class="hero-bg text-white text-center text-md-start">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-white text-danger px-3 py-2 rounded-pill fw-bold mb-3 text-uppercase shadow-sm">Pusat Integrasi Data Finansial</span>
                <h1 class="display-4 fw-bold mb-3">Transparansi Finansial dalam Satu Genggaman</h1>
                <p class="lead text-white-50 mb-4">Selamat datang di platform digital resmi Koperasi Merah Putih. Memudahkan pengelolaan simpanan wajib, penyaluran pinjaman modal, hingga pemantauan cicilan secara aman dan kredibel.</p>
                
                <div class="d-flex flex-column flex-sm-row gap-3">
                    <?php if ($is_logged_in) : ?>
                        <a href="dashboard.php" class="btn btn-warning btn-lg text-dark fw-bold px-4 py-3 shadow">Masuk Ke Panel Utama Dashboard &rarr;</a>
                    <?php else : ?>
                        <a href="login.php" class="btn btn-light btn-lg text-danger fw-bold px-4 py-3 shadow">Mulai Akses Sekarang</a>
                        <a href="#layanan" class="btn btn-outline-light btn-lg px-4 py-3">Pelajari Modul Layanan</a>
                    <?php endif; ?>
                </div>
        </div>
    </div>
</header>

<section class="container" style="margin-top: -50px; position: relative; z-index: 5;">
    <div class="bg-white rounded-3 shadow p-4 border-0">
        <div class="row text-center g-4 divide-md-start">
            <div class="col-md-4 border-end border-light">
                <small class="text-uppercase text-muted fw-bold d-block mb-1">Total Anggota Terdaftar</small>
                <h2 class="fw-bold text-dark mb-0"><?php echo number_format($total_anggota, 0, ',', '.'); ?> Orang</h2>
            </div>
            <div class="col-md-4 border-end border-light">
                <small class="text-uppercase text-muted fw-bold d-block mb-1">Total Simpanan Terkumpul</small>
                <h2 class="fw-bold text-success mb-0">Rp <?php echo number_format($total_simpanan, 0, ',', '.'); ?></h2>
            </div>
            <div class="col-md-4">
                <small class="text-uppercase text-muted fw-bold d-block mb-1">Akumulasi Kredit Pinjaman</small>
                <h2 class="fw-bold text-primary mb-0">Rp <?php echo number_format($total_pinjaman, 0, ',', '.'); ?></h2>
            </div>
        </div>
    </div>
</section>

<section id="layanan" class="container my-5 py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">Arsitektur Layanan Internal</h2>
        <p class="text-secondary col-lg-6 mx-auto">Sistem kami membagi ekosistem manajemen keuangan koperasi menjadi tiga modul transaksi utama.</p>
    </div>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-4 hover-card bg-white">
                <div class="fs-1 mb-3 text-start">💰</div>
                <h5 class="fw-bold text-dark">Manajemen Simpanan</h5>
                <p class="text-secondary small mb-3">Mencakup pencatatan otomatis jenis simpanan pokok di awal keanggotaan, iuran wajib bulanan, serta saldo sukarela dinamis milik anggota.</p>
                <span class="text-primary small fw-semibold">Terhubung ke Basis Data &rarr;</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-4 hover-card bg-white">
                <div class="fs-1 mb-3 text-start">💸</div>
                <h5 class="fw-bold text-dark">Kredit & Plafon Pinjaman</h5>
                <p class="text-secondary small mb-3">Validasi alokasi dana pinjaman untuk anggota. Dilengkapi pelacakan status pinjaman secara transparan (Lunas / Belum Lunas).</p>
                <span class="text-primary small fw-semibold">Proteksi Data Relasional &rarr;</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-4 hover-card bg-white">
                <div class="fs-1 mb-3 text-start">💳</div>
                <h5 class="fw-bold text-dark">Sirkulasi Angsuran & Denda</h5>
                <p class="text-secondary small mb-3">Sistem entri pelunasan angsuran berkala terintegrasi otomatis dengan kode nota transaksi unik, beserta kalkulasi denda penalti keterlambatan.</p>
                <span class="text-primary small fw-semibold">Otomatisasi Penomoran Nota &rarr;</span>
            </div>
        </div>
    </div>
</section>

<section id="alur" class="bg-white py-5 border-top border-bottom border-light">
    <div class="container my-4">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark">Bagaimana Sistem Beroperasi?</h2>
            <p class="text-muted">Prosedur standar alur administrasi pencatatan data pada koperasi.</p>
        </div>
        
        <div class="row text-center g-4">
            <div class="col-md-3">
                <span class="step-icon">1</span>
                <h6 class="fw-bold text-dark mb-1">Autentikasi Hak Akses</h6>
                <small class="text-muted d-block px-3">Petugas/Admin melakukan login menggunakan akun yang terdaftar pada sistem.</small>
            </div>
            <div class="col-md-3">
                <span class="step-icon">2</span>
                <h6 class="fw-bold text-dark mb-1">Pendaftaran Anggota</h6>
                <small class="text-muted d-block px-3">Mendaftarkan identitas anggota baru ke database untuk membuka akses transaksi.</small>
            </div>
            <div class="col-md-3">
                <span class="step-icon">3</span>
                <h6 class="fw-bold text-dark mb-1">Kelola Simpan/Pinjam</h6>
                <small class="text-muted d-block px-3">Melakukan input data simpanan berkala atau pencatatan pengajuan pinjaman baru.</small>
            </div>
            <div class="col-md-3">
                <span class="step-icon">4</span>
                <h6 class="fw-bold text-dark mb-1">Monitoring & Pelunasan</h6>
                <small class="text-muted d-block px-3">Memantau riwayat angsuran berjalan hingga pinjaman dinyatakan lunas seutuhnya.</small>
            </div>
        </div>
    </div>
</section>

<section id="faq" class="container my-5 py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">Pertanyaan yang Sering Diajukan (FAQ)</h2>
        <p class="text-muted">Informasi cepat seputar aturan penggunaan sistem informasi koperasi.</p>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="accordion shadow-sm" id="accordionFaq">
                
                <div class="accordion-item border-0 mb-2 shadow-sm rounded">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button fw-bold text-dark rounded" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                            Apa saja jenis simpanan yang dikelola oleh koperasi?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionFaq">
                        <div class="accordion-body text-secondary small bg-white">
                            Koperasi Merah Putih mengelola tiga kategori utama modal simpanan anggota, yaitu: 
                            <ul>
                                <li><strong>Simpanan Pokok</strong>: Dibayarkan sekali di awal saat mendaftar menjadi anggota.</li>
                                <li><strong>Simpanan Wajib</strong>: Iuran tetap bulanan berkala yang wajib disetorkan.</li>
                                <li><strong>Simpanan Sukarela</strong>: Tabungan dinamis bebas yang jumlahnya fleksibel sesuai keinginan anggota.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 mb-2 shadow-sm rounded">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed fw-bold text-dark rounded" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                            Bagaimana cara melakukan pembayaran angsuran?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFaq">
                        <div class="accordion-body text-secondary small bg-white">
                            Anggota dapat menyerahkan dana pembayaran cicilan kepada bendahara/admin. Petugas akan masuk ke menu **Transaksi -> Bayar Angsuran**, menginput detail nomor pinjaman, nominal pembayaran, dan tanggal bayar. Nota ber-ID unik akan tercetak otomatis.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 mb-2 shadow-sm rounded">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed fw-bold text-dark rounded" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                            Siapa saja yang memiliki hak akses untuk menginput transaksi?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFaq">
                        <div class="accordion-body text-secondary small bg-white">
                            Demi keamanan data relasional, penginputan atau manipulasi data simpanan, pinjaman, and angsuran hanya diizinkan untuk akun pengguna yang memiliki tingkatan hak akses (*role*) sebagai **Admin** atau **Bendahara**.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<footer class="bg-dark text-white-50 py-4 mt-5 border-top border-secondary">
    <div class="container text-center text-md-between d-md-flex align-items-center">
        <div class="mb-2 mb-md-0">
            <p class="small mb-0 text-white">&copy; <?php echo date('Y'); ?> Koperasi Merah Putih. Seluruh Hak Cipta Dilindungi.</p>
        </div>
        <div>
            <small class="font-monospace text-muted">Sistem Administrasi Finansial Terpusat v2.0</small>
        </div>
    </div>
</footer>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>