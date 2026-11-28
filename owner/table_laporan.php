<?php
session_start();

if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'owner') {
    header('Location: ../form_login.php');
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

$tanggalAwal = $_GET['tanggal_awal'] ?? date('Y-m-01');
$tanggalAkhir = $_GET['tanggal_akhir'] ?? date('Y-m-d');

$perintah = $koneksi->prepare(
    'SELECT transaksi.*, kendaraan.plat_nomor, kendaraan.jenis_kendaraan,
            area_parkir.nama_area, user.nama_lengkap
     FROM transaksi
     JOIN kendaraan ON kendaraan.id_kendaraan = transaksi.id_kendaraan
     JOIN area_parkir ON area_parkir.id_area = transaksi.id_area
     JOIN user ON user.id_user = transaksi.id_user
     WHERE DATE(transaksi.waktu_masuk) >= ?
       AND DATE(transaksi.waktu_masuk) <= ?
     ORDER BY transaksi.waktu_masuk DESC'
);
$perintah->bind_param('ss', $tanggalAwal, $tanggalAkhir);
$perintah->execute();
$dataLaporan = $perintah->get_result()->fetch_all(MYSQLI_ASSOC);

$totalPendapatan = 0;
foreach ($dataLaporan as $transaksi) {
    $totalPendapatan += (float) $transaksi['biaya_total'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tabel Laporan</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
    <section class="admin-data-section">
        <h2>Filter Laporan Transaksi</h2>
        <form class="crud-form" method="get" action="table_laporan.php">
            <label>Tanggal awal
                <input type="date" name="tanggal_awal" value="<?= htmlspecialchars($tanggalAwal) ?>" required>
            </label>
            <label>Tanggal akhir
                <input type="date" name="tanggal_akhir" value="<?= htmlspecialchars($tanggalAkhir) ?>" required>
            </label>
            <button class="btn-submit" type="submit">Tampilkan</button>
        </form>
    </section>

    <section class="admin-overview">
        <article class="admin-overview-card">
            <span class="admin-overview-title"><?= count($dataLaporan) ?> transaksi</span>
            <span class="admin-overview-description">Jumlah pada periode terpilih</span>
        </article>
        <article class="admin-overview-card">
            <span class="admin-overview-title">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></span>
            <span class="admin-overview-description">Total pendapatan</span>
        </article>
    </section>

    <section class="admin-data-section">
        <h2>Data Transaksi</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu Keluar</th>
                        <th>Plat</th>
                        <th>Tipe Kendaraan</th>
                        <th>Area</th>
                        <th>Petugas</th>
                        <th>Durasi</th>
                        <th>Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataLaporan as $transaksi): ?>
                        <tr>
                            <td><?= date('d-m-Y H:i', strtotime($transaksi['waktu_masuk'])) ?></td>
                            <td><?= $transaksi['waktu_keluar'] ? date('d-m-Y H:i', strtotime($transaksi['waktu_keluar'])) : '-' ?></td>
                            <td><?= htmlspecialchars($transaksi['plat_nomor']) ?></td>
                            <td><?= htmlspecialchars($transaksi['jenis_kendaraan']) ?></td>
                            <td><?= htmlspecialchars($transaksi['nama_area']) ?></td>
                            <td><?= htmlspecialchars($transaksi['nama_lengkap']) ?></td>
                            <td><?= $transaksi['durasi_jam'] ? $transaksi['durasi_jam'] . ' jam' : '-' ?></td>
                            <td>Rp <?= number_format($transaksi['biaya_total'], 0, ',', '.') ?></td>
                            <td><?= ucfirst($transaksi['status']) ?></td>
                            <td><?php if ($transaksi['status'] === 'keluar'): ?><a href="../struk.php?id_parkir=<?= (int) $transaksi['id_parkir'] ?>" target="_blank">Cetak Struk</a><?php else: ?>-<?php endif; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
