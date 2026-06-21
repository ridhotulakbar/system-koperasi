<?php
// audit_tampil.php
session_start();
include 'koneksi.php';

// Proteksi Halaman: Hanya Admin yang boleh melihat halaman ini
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}
if ($_SESSION['role_name'] !== 'admin') {
    echo "<script>alert('Akses Ditolak! Hanya Admin yang diizinkan.'); window.location.href='dashboard.php';</script>";
    exit();
}

include 'header.php';
?>

<style>
    body {
        background-color: #f8f9fa;
    }
    .card-custom {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }
    .table-responsive {
        border-radius: 8px;
        overflow: hidden;
    }
    .json-block {
        background-color: #f1f3f5;
        font-family: monospace;
        font-size: 0.78rem;
        padding: 8px;
        border-radius: 6px;
        max-width: 280px;
        white-space: pre-wrap;
        word-break: break-all;
    }
</style>

<div class="container-fluid px-lg-5 mt-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold text-dark mb-1">🛡️ Audit Logs Sistem</h2>
            <p class="text-muted mb-0">Melacak rekam jejak digital transaksi, perubahan data, dan aktivitas operator Koperasi.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">⬅️ Kembali ke Dashboard</a>
        </div>
    </div>

    <div class="card card-custom bg-white p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 text-center" style="width: 4%;">No</th>
                        <th class="py-3" style="width: 14%;">Waktu Sesi</th>
                        <th class="py-3" style="width: 15%;">Operator / Anggota</th>
                        <th class="py-3" style="width: 10%;">Aksi</th>
                        <th class="py-3" style="width: 12%;">Modul Tabel</th>
                        <th class="py-3" style="width: 30%;">Rekaman Perubahan (JSON)</th>
                        <th class="py-3" style="width: 15%;">Alamat IP & Device</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Query JOIN disesuaikan dengan tabel anggota milikmu (menghubungkan audit_logs.user_id ke anggota.id)
                    $query_string = "SELECT a.*, u.nama_lengkap, u.no_anggota 
                                     FROM audit_logs a 
                                     LEFT JOIN anggota u ON a.user_id = u.id 
                                     ORDER BY a.id DESC LIMIT 100";
                    
                    $run_query = mysqli_query($conn, $query_string);
                    
                    if (mysqli_num_rows($run_query) == 0) {
                        echo "<tr><td colspan='7' class='text-center py-4 text-muted'>Belum ada log aktivitas yang terekam pada database.</td></tr>";
                    } else {
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($run_query)) {
                            
                            // Pewarnaan Badge Aksi Manipulasi Data
                            $badge_action = 'bg-secondary';
                            if (strtoupper($row['action']) === 'INSERT' || strtoupper($row['action']) === 'TAMBAH') $badge_action = 'bg-success';
                            if (strtoupper($row['action']) === 'UPDATE' || strtoupper($row['action']) === 'EDIT') $badge_action = 'bg-warning text-dark';
                            if (strtoupper($row['action']) === 'DELETE' || strtoupper($row['action']) === 'HAPUS') $badge_action = 'bg-danger';
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?php echo $no++; ?></td>
                                <td class="small font-monospace text-secondary">
                                    <?php echo date('d-m-Y H:i:s', strtotime($row['created_at'])); ?>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark d-block">
                                        <?php echo htmlspecialchars($row['nama_lengkap'] ?? 'System / Administrator'); ?>
                                    </span>
                                    <?php if ($row['no_anggota']) : ?>
                                        <small class="text-muted font-monospace">No: <?php echo htmlspecialchars($row['no_anggota']); ?></small>
                                    <?php else: ?>
                                        <small class="text-muted font-monospace">UID: <?php echo $row['user_id'] ?? '-'; ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?php echo $badge_action; ?> text-uppercase px-2 py-1" style="font-size: 0.7rem;">
                                        <?php echo htmlspecialchars($row['action']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border font-monospace mb-1 d-block text-start"><?php echo htmlspecialchars($row['table_name']); ?></span>
                                    <?php if ($row['record_id']) : ?>
                                        <small class="text-muted font-monospace d-block">Record ID: <?php echo $row['record_id']; ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row['old_values'] && $row['old_values'] !== 'NULL') : ?>
                                        <details class="mb-1">
                                            <summary class="text-danger small" style="cursor: pointer; font-weight: 500;">🔴 Data Lama (Sebelum)</summary>
                                            <div class="json-block mt-1"><?php echo htmlspecialchars($row['old_values']); ?></div>
                                        </details>
                                    <?php endif; ?>

                                    <?php if ($row['new_values'] && $row['new_values'] !== 'NULL') : ?>
                                        <details>
                                            <summary class="text-success small" style="cursor: pointer; font-weight: 500;">🟢 Data Baru (Sesudah)</summary>
                                            <div class="json-block mt-1"><?php echo htmlspecialchars($row['new_values']); ?></div>
                                        </details>
                                    <?php endif; ?>

                                    <?php if (($row['old_values'] == 'NULL' || !$row['old_values']) && ($row['new_values'] == 'NULL' || !$row['new_values'])) : ?>
                                        <span class="text-muted small">Tidak melibatkan mutasi baris data.</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="small mb-1 font-monospace">🌐 <strong>IP:</strong> <?php echo htmlspecialchars($row['ip_address']); ?></div>
                                    <details>
                                        <summary class="text-muted" style="cursor: pointer; font-size: 0.75rem;">🖥️ User Agent</summary>
                                        <div class="text-muted font-monospace mt-1" style="font-size: 0.68rem; max-width: 220px; line-height: 1.2;">
                                            <?php echo htmlspecialchars($row['user_agent']); ?>
                                        </div>
                                    </details>
                                </td>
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

<?php 
include 'footer.php'; 
?>