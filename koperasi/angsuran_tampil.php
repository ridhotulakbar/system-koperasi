<?php
// angsuran_tampil.php
session_start();
include 'koneksi.php';

// Proteksi halaman: Hanya Admin dan Bendahara
if (!isset($_SESSION['logged_in']) || ($_SESSION['role_name'] !== 'admin' && $_SESSION['role_name'] !== 'bendahara')) {
    header("Location: index.php");
    exit();
}

include 'header.php'; // Memanggil Bootstrap CSS offline
// include 'navbar.php'; (Panggil navbar Bootstrap 5 di sini jika dipisah)
?>

<style>
    body {
        background-color: #f8f9fa;
    }
    /* Pembatasan lebar container agar kolom tabel lebih rapat dan tidak terlalu renggang */
    .custom-container {
        max-width: 1100px;
        margin: 0 auto;
    }
    .card-custom {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }
    .table-responsive {
        border-radius: 8px;
        overflow: hidden;
    }
</style>

<div class="container custom-container mt-4">
    <div class="row mb-4 align-items-center">
        <div class="col-sm-8">
            <h2 class="fw-bold text-dark mb-1">🧾 Riwayat Pembayaran Angsuran</h2>
            <p class="text-muted mb-0">Daftar rekapitulasi cicilan dan angsuran pinjaman para anggota Koperasi.</p>
        </div>
        <div class="col-sm-4 text-sm-end mt-3 mt-sm-0">
            <a href="angsuran_tambah.php" class="btn btn-danger rounded-pill px-4 shadow-sm" style="background-color: #b81d24;">➕ Input Angsuran</a>
        </div>
    </div>

    <div class="card card-custom bg-white p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.95rem;">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 text-center" style="width: 6%;">No</th>
                        <th class="py-3" style="width: 20%;">No. Pinjaman</th>
                        <th class="py-3" style="width: 30%;">Nama Anggota</th>
                        <th class="py-3 text-center" style="width: 14%;">Angsuran Ke</th>
                        <th class="py-3 text-end" style="width: 15%;">Jumlah Bayar</th>
                        <th class="py-3 text-center" style="width: 15%;">Tgl Bayar</th>
                        <th class="py-3 text-center" style="width: 10%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Query mengambil data angsuran
                    $query = "SELECT ang.*, p.no_pinjaman, a.nama_lengkap 
                              FROM angsuran ang
                              JOIN pinjaman p ON ang.pinjaman_id = p.id
                              JOIN anggota a ON p.anggota_id = a.id
                              ORDER BY ang.id DESC";
                    
                    $tampil = mysqli_query($conn, $query);
                    $no = 1;

                    if ($tampil && mysqli_num_rows($tampil) > 0) {
                        while ($row = mysqli_fetch_assoc($tampil)) {
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?php echo $no++; ?></td>
                                <td><span class="fw-bold text-danger font-monospace"><?php echo htmlspecialchars($row['no_pinjaman']); ?></span></td>
                                <td><span class="fw-bold text-dark"><?php echo htmlspecialchars($row['nama_lengkap']); ?></span></td>
                                <td class="text-center">
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2.5 py-1.5" style="font-size: 0.75rem;">
                                        Ke-<?php echo htmlspecialchars($row['angsuran_ke']); ?>
                                    </span>
                                </td>
                                <td class="text-end fw-bold text-success">
                                    Rp <?php echo number_format($row['jumlah_bayar'], 0, ',', '.'); ?>
                                </td>
                                <td class="text-center text-secondary small">
                                    📅 <?php echo date('d-m-Y', strtotime($row['tanggal_bayar'])); ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="angsuran_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning px-2 py-1" title="Ubah Data">
                                            ✏️ Edit
                                        </a>
                                        <a href="angsuran_hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger px-2 py-1" onclick="return confirm('Apakah Anda yakin ingin menghapus data angsuran milik <?php echo htmlspecialchars($row['nama_lengkap']); ?>?')" title="Hapus Data">
                                            🗑️ Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center text-muted py-4'>Belum ada riwayat transaksi pembayaran angsuran.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 mb-5">
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3">← Kembali ke Dashboard</a>
    </div>
</div>

<?php 
include 'footer.php'; // Memanggil Bootstrap JS offline
?>