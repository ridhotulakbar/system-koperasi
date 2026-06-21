<?php
// pinjaman_tambah.php
session_start();
include 'koneksi.php';

// Proteksi halaman: Hanya Admin dan Bendahara
if (!isset($_SESSION['logged_in']) || ($_SESSION['role_name'] !== 'admin' && $_SESSION['role_name'] !== 'bendahara')) {
    header("Location: index.php");
    exit();
}

$pesan_gagal = "";

if (isset($_POST['simpan_pinjaman'])) {
    // 1. Ambil data dari FORM POST
    $nomor_pinjaman  = mysqli_real_escape_string($conn, $_POST['nomor_pinjaman']);
    $anggota_id      = mysqli_real_escape_string($conn, $_POST['anggota_id']);
    $jumlah_pinjaman = mysqli_real_escape_string($conn, $_POST['jumlah_pinjaman']);
    $bunga           = mysqli_real_escape_string($conn, $_POST['bunga']);
    $lama_angsuran   = mysqli_real_escape_string($conn, $_POST['lama_angsuran']);
    $tanggal_pinjam  = mysqli_real_escape_string($conn, $_POST['tanggal_pinjam']);
    $status          = mysqli_real_escape_string($conn, $_POST['status']);

    // 2. HITUNG TOTAL HARUS DIBAYAR (Karena kolom ini NO NULL di database kamu)
    // Rumus: Pokok Pinjaman + (Total Bunga selama masa tenor)
    $total_bunga         = $jumlah_pinjaman * ($bunga / 100) * $lama_angsuran;
    $total_harus_dibayar = $jumlah_pinjaman + $total_bunga;

    // 3. QUERY SESUAI DATABASE KAMU:
    // Kolom nomor -> no_pinjaman
    // Kolom bunga -> bunga_persen
    // Kolom tenor -> durasi_bulan
    // Kolom tanggal -> tanggal_pengajuan
    $query_insert = "INSERT INTO pinjaman (anggota_id, no_pinjaman, jumlah_pinjaman, bunga_persen, durasi_bulan, total_harus_dibayar, tanggal_pengajuan, status) 
                     VALUES ('$anggota_id', '$nomor_pinjaman', '$jumlah_pinjaman', '$bunga', '$lama_angsuran', '$total_harus_dibayar', '$tanggal_pinjam', '$status')";

    if (mysqli_query($conn, $query_insert)) {
        echo "<script>
                alert('Data pengajuan pinjaman berhasil disimpan!');
                window.location.href = 'index_pinjaman.php';
              </script>";
        exit();
    } else {
        $pesan_gagal = "Gagal menyimpan data pinjaman: " . mysqli_error($conn);
    }
}

include 'header.php';
?>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-danger text-white py-3">
                    <h5 class="mb-0 fw-bold">Form Registrasi Pinjaman Baru</h5>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (!empty($pesan_gagal)) : ?>
                        <div class="alert alert-danger mb-3"><?php echo $pesan_gagal; ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">No. Pinjaman (Kode Kontrak)</label>
                                <input type="text" name="nomor_pinjaman" class="form-control" value="PJ-<?php echo date('YmdHis'); ?>" readonly required>
                                <small class="text-muted text-xs">Diperoleh otomatis oleh sistem.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Anggota Peminjam</label>
                                <select name="anggota_id" class="form-select" required>
                                    <option value="" selected disabled>-- Pilih Anggota --</option>
                                    <?php
                                    $query_agt = mysqli_query($conn, "SELECT id, no_anggota, nama_lengkap FROM anggota WHERE status_keanggotaan = 'aktif' ORDER BY nama_lengkap ASC");
                                    while($agt = mysqli_fetch_assoc($query_agt)) {
                                        echo "<option value='".$agt['id']."'>".$agt['no_anggota']." - ".$agt['nama_lengkap']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Besar Pokok Pinjaman (Rp)</label>
                                <input type="number" name="jumlah_pinjaman" id="jumlah_pinjaman" class="form-control" placeholder="Contoh: 10000000" oninput="hitungSimulasi()" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Bunga Bulanan (%)</label>
                                <input type="number" name="bunga" id="bunga" class="form-control" step="0.1" placeholder="Contoh: 1.5" value="1.2" oninput="hitungSimulasi()" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Lama Angsuran / Tenor (Bulan)</label>
                                <select name="lama_angsuran" id="lama_angsuran" class="form-select" onchange="hitungSimulasi()" required>
                                    <option value="6">6 Bulan</option>
                                    <option value="12" selected>12 Bulan</option>
                                    <option value="18">18 Bulan</option>
                                    <option value="24">24 Bulan</option>
                                    <option value="36">36 Bulan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Tanggal Pinjam / Pencairan</label>
                                <input type="date" name="tanggal_pinjam" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-secondary">Status Pinjaman</label>
                                <select name="status" class="form-select" required>
                                    <option value="belum_lunas" selected>Belum Lunas (Sedang Berjalan)</option>
                                    <option value="lunas">Lunas</option>
                                </select>
                            </div>
                        </div>

                        <div class="card bg-light border-0 mt-4 p-3 rounded-3" id="boxSimulasi" style="display: none;">
                            <h6 class="fw-bold text-dark border-bottom pb-2 mb-2">📋 Real-time Estimasi Angsuran & Total Beban:</h6>
                            <div class="row text-secondary small">
                                <div class="col-6 mb-1">Angsuran Pokok / Bln:</div>
                                <div class="col-6 text-end fw-bold text-dark" id="viewPokok">Rp 0</div>
                                <div class="col-6 mb-1">Bunga Modal / Bln:</div>
                                <div class="col-6 text-end fw-bold text-dark" id="viewBunga">Rp 0</div>
                                <div class="col-6 mb-1">Total Cicilan / Bln:</div>
                                <div class="col-6 text-end fw-bold text-primary" id="viewCicilan">Rp 0</div>
                                <div class="col-12"><hr class="my-1"></div>
                                <div class="col-6 fw-bold text-danger fs-6">Total Pengembalian (Tenor):</div>
                                <div class="col-6 text-end fw-bold text-danger fs-6" id="viewTotal">Rp 0</div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" name="simpan_pinjaman" class="btn btn-danger py-2 fw-semibold">Setujui & Cairkan Pinjaman</button>
                            <a href="index_pinjaman.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
function hitungSimulasi() {
    const jumlahInput = parseFloat(document.getElementById('jumlah_pinjaman').value);
    const bungaInput  = parseFloat(document.getElementById('bunga').value);
    const tenorInput  = parseInt(document.getElementById('lama_angsuran').value);
    const boxSimulasi  = document.getElementById('boxSimulasi');

    if (jumlahInput > 0 && bungaInput >= 0 && tenorInput > 0) {
        boxSimulasi.style.display = 'block';

        const pokok       = Math.round(jumlahInput / tenorInput);
        const bungaBulan  = Math.round(jumlahInput * (bungaInput / 100));
        const cicilanMth  = pokok + bungaBulan;
        const totalSemua  = jumlahInput + (bungaBulan * tenorInput);

        document.getElementById('viewPokok').innerText   = "Rp " + pokok.toLocaleString('id-ID');
        document.getElementById('viewBunga').innerText   = "Rp " + bungaBulan.toLocaleString('id-ID');
        document.getElementById('viewCicilan').innerText = "Rp " + cicilanMth.toLocaleString('id-ID');
        document.getElementById('viewTotal').innerText   = "Rp " + totalSemua.toLocaleString('id-ID');
    } else {
        boxSimulasi.style.display = 'none';
    }
}
</script>

<?php include 'footer.php'; ?>