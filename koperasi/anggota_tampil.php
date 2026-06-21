<?php
// anggota_tampil.php
session_start();
include 'koneksi.php';

// Proteksi halaman: Hanya Admin dan Bendahara yang boleh melihat data anggota
if (!isset($_SESSION['logged_in']) || ($_SESSION['role_name'] !== 'admin' && $_SESSION['role_name'] !== 'bendahara')) {
    header("Location: index.php");
    exit();
}

include 'header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-0">Data Anggota Koperasi</h4>
            <p class="text-muted small mb-0">Kelola informasi seluruh anggota aktif, pasif, atau yang sudah keluar.</p>
        </div>
        <a href="anggota_tambah.php" class="btn btn-danger fw-semibold px-4 shadow-sm">+ Tambah Anggota</a>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3" style="width: 5%;">No</th>
                            <th style="width: 15%;">No. Anggota / NIK</th>
                            <th style="width: 25%;">Nama Lengkap</th>
                            <th style="width: 15%;">No. HP</th>
                            <th style="width: 15%;">Tgl Bergabung</th>
                            <th style="width: 10%;">Status</th>
                            <th class="text-center" style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Query mengambil data anggota dari database
                        $query = "SELECT * FROM anggota ORDER BY id DESC";
                        $tampil = mysqli_query($conn, $query);
                        $no = 1;

                        if (mysqli_num_rows($tampil) > 0) {
                            while ($row = mysqli_fetch_assoc($tampil)) {
                                // Menentukan warna badge berdasarkan status_keanggotaan
                                $status = $row['status_keanggotaan'];
                                if ($status == 'aktif') {
                                    $badge_color = 'bg-success';
                                } elseif ($status == 'pasif') {
                                    $badge_color = 'bg-warning text-dark';
                                } else {
                                    $badge_color = 'bg-danger';
                                }
                                ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-secondary"><?php echo $no++; ?></td>
                                    <td>
                                        <span class="fw-bold text-danger"><?php echo htmlspecialchars($row['no_anggota']); ?></span>
                                        <br><small class="text-muted">NIK: <?php echo htmlspecialchars($row['nik']); ?></small>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-dark"><?php echo htmlspecialchars($row['nama_lengkap']); ?></span>
                                        <br><small class="text-muted">🚹/🚺 <?php echo $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['no_hp'] ?? '-'); ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($row['tanggal_bergabung'])); ?></td>
                                    <td>
                                        <span class="badge <?php echo $badge_color; ?> text-uppercase px-2 py-1" style="font-size: 0.75rem;">
                                            <?php echo $status; ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="anggota_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-secondary">Edit</a>
                                            <a href="anggota_hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus anggota <?php echo htmlspecialchars($row['nama_lengkap']); ?>?')">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center text-muted py-4'>Belum ada data anggota koperasi terdaftar.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="mt-3">
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary">← Kembali ke Dashboard</a>
    </div>
</div>

<?php 
include 'footer.php'; 
?>