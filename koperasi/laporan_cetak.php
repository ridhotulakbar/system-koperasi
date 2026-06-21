<?php
// laporan_cetak.php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    die("Akses ditolak. Anda belum login.");
}

// Ambil parameter dari form filter
$jenis       = $_GET['jenis'] ?? '';
$tgl_mulai   = $_GET['tgl_mulai'] ?? '';
$tgl_selesai = $_GET['tgl_selesai'] ?? '';

if (empty($jenis) || empty($tgl_mulai) || empty($tgl_selesai)) {
    die("Parameter filter laporan tidak lengkap.");
}

// Format Judul Laporan
$judul = "";
if ($jenis == 'simpanan') $judul = "LAPORAN SIMPANAN ANGGOTA";
if ($jenis == 'pinjaman') $judul = "LAPORAN PINJAMAN ANGGOTA";
if ($jenis == 'angsuran') $judul = "LAPORAN ANGSURAN PINJAMAN";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan - <?php echo $judul; ?></title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body { background-color: #fff; color: #000; font-size: 12px; }
        .table th, .table td { padding: 6px; vertical-align: middle; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; margin: 0; }
        }
    </style>
</head>
<body>

<div class="container-fluid mt-3">
    <div class="text-center mb-4 border-bottom border-3 border-dark pb-2">
        <h3 class="fw-bold mb-0">KOPERASI MERAH PUTIH</h3>
        <p class="mb-1">Jl. Raya Utama No. 45, Indonesia</p>
        <p class="mb-0 text-muted">Sistem Informasi Manajemen Pangkalan Data Riil Koperasi</p>
    </div>

    <h5 class="fw-bold text-center text-uppercase mb-1"><?php echo $judul; ?></h5>
    <p class="text-center mb-4">Periode Tanggal: <strong><?php echo date('d-m-Y', strtotime($tgl_mulai)); ?></strong> s/d <strong><?php echo date('d-m-Y', strtotime($tgl_selesai)); ?></strong></p>

    <table class="table table-bordered table-striped">
        <?php if ($jenis == 'simpanan') : ?>
            <thead class="table-dark">
                <tr>
                    <th width="5%">No</th>
                    <th>Tanggal</th>
                    <th>Nama Anggota</th>
                    <th>Jenis Simpanan</th>
                    <th class="text-end">Jumlah Masuk</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $total_seluruh = 0;
                // Join ke tabel anggota untuk mendapatkan nama_lengkap riilnya
                $q = mysqli_query($conn, "SELECT simpanan.*, anggota.nama_lengkap FROM simpanan 
                          JOIN anggota ON simpanan.anggota_id = anggota.id 
                          WHERE simpanan.tanggal_transaksi BETWEEN '$tgl_mulai' AND '$tgl_selesai'
                          ORDER BY simpanan.id DESC");
                if(mysqli_num_rows($q) == 0) {
                    echo "<tr><td colspan='5' class='text-center text-muted'>Tidak ada data pada periode ini.</td></tr>";
                } else {
                    while($row = mysqli_fetch_assoc($q)) {
                        $total_seluruh += $row['jumlah'];
                        ?>
                        <tr>
                            <td class="text-center"><?php echo $no++; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td class="text-uppercase"><?php echo htmlspecialchars($row['jenis_simpanan']); ?></td>
                            <td class="text-end">Rp <?php echo number_format($row['jumlah'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php
                    }
                    ?>
                    <tr class="fw-bold table-secondary">
                        <td colspan="4" class="text-end">TOTAL REKAPITULASI:</td>
                        <td class="text-end">Rp <?php echo number_format($total_seluruh, 0, ',', '.'); ?></td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>

        <?php elseif ($jenis == 'pinjaman') : ?>
            <thead class="table-dark">
                <tr>
                    <th width="5%">No</th>
                    <th>Tgl Pengajuan</th>
                    <th>Nama Anggota</th>
                    <th>Jumlah Kredit</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $total_seluruh = 0;
                $q = mysqli_query($conn, "SELECT pinjaman.*, anggota.nama_lengkap FROM pinjaman 
                                            JOIN anggota ON pinjaman.anggota_id = anggota.id 
                                            WHERE pinjaman.tanggal_pengajuan BETWEEN '$tgl_mulai' AND '$tgl_selesai'
                                            ORDER BY pinjaman.id DESC");
                
                if(mysqli_num_rows($q) == 0) {
                    echo "<tr><td colspan='5' class='text-center text-muted'>Tidak ada data pada periode ini.</td></tr>";
                } else {
                    while($row = mysqli_fetch_assoc($q)) {
                        $total_seluruh += $row['jumlah_pinjaman'];
                        ?>
                        <tr>
                            <td class="text-center"><?php echo $no++; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row['tanggal_pengajuan'])); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td class="text-end">Rp <?php echo number_format($row['jumlah_pinjaman'], 0, ',', '.'); ?></td>
                            <td class="text-uppercase text-center"><?php echo htmlspecialchars($row['status']); ?></td>
                        </tr>
                        <?php
                    }
                    ?>
                    <tr class="fw-bold table-secondary">
                        <td colspan="3" class="text-end">TOTAL DANA TERKREDIT:</td>
                        <td class="text-end">Rp <?php echo number_format($total_seluruh, 0, ',', '.'); ?></td>
                        <td></td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>

        <?php elseif ($jenis == 'angsuran') : ?>
            <thead class="table-dark">
                <tr>
                    <th width="5%">No</th>
                    <th>Tanggal Bayar</th>
                    <th>Nama Anggota</th>
                    <th class="text-end">Nominal Angsuran</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $total_seluruh = 0;
                // Mengambil angsuran, join ke pinjaman lalu ke anggota untuk mengambil nama pembayar
                $q = mysqli_query($conn, "SELECT a.*, ang.nama_lengkap 
                                        FROM angsuran a 
                                        JOIN pinjaman p ON a.pinjaman_id = p.id 
                                        JOIN anggota ang ON p.anggota_id = ang.id 
                                        WHERE a.tanggal_bayar BETWEEN '$tgl_mulai' AND '$tgl_selesai'
                                        ORDER BY a.id DESC");
                
                if(mysqli_num_rows($q) == 0) {
                    echo "<tr><td colspan='4' class='text-center text-muted'>Tidak ada data pada periode ini.</td></tr>";
                } else {
                    while($row = mysqli_fetch_assoc($q)) {
                        $total_seluruh += $row['jumlah_bayar'];
                        ?>
                        <tr>
                            <td class="text-center"><?php echo $no++; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row['tanggal_bayar'])); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td class="text-end">Rp <?php echo number_format($row['jumlah_bayar'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php
                    }
                    ?>
                    <tr class="fw-bold table-secondary">
                        <td colspan="3" class="text-end">TOTAL ANGSURAN MASUK:</td>
                        <td class="text-end">Rp <?php echo number_format($total_seluruh, 0, ',', '.'); ?></td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        <?php endif; ?>
    </table>

    <div class="row mt-5 pt-3">
        <div class="col-8"></div>
        <div class="col-4 text-center">
            <p class="mb-1">Kota Koperasi, <?php echo date('d M Y'); ?></p>
            <p class="fw-bold mb-5">Pengurus / Bendahara Koperasi</p>
            <p class="text-decoration-underline fw-bold mb-0">( ........................................ )</p>
            <small class="text-muted text-uppercase">Role: <?php echo htmlspecialchars($_SESSION['role_name']); ?></small>
        </div>
    </div>
</div>

<script>
    window.print();
</script>

</body>
</html>