<?php
session_start();

if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'petugas') {
    header('Location: ../form_login.php');
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

$riwayatTransaksi = $koneksi->query(
    'SELECT transaksi.*, kendaraan.plat_nomor, kendaraan.jenis_kendaraan, area_parkir.nama_area
     FROM transaksi
     JOIN kendaraan ON kendaraan.id_kendaraan = transaksi.id_kendaraan
     JOIN area_parkir ON area_parkir.id_area = transaksi.id_area
     ORDER BY transaksi.waktu_masuk DESC
     LIMIT 100'
)->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
    <section class="admin-data-section">
        <h2>Riwayat Transaksi</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Plat</th>
                        <th>Tipe Kendaraan</th>
                        <th>Area</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Durasi</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($riwayatTransaksi as $transaksi): ?>
                        <tr>
                            <td><?= htmlspecialchars($transaksi['plat_nomor']) ?></td>
                            <td><?= htmlspecialchars($transaksi['jenis_kendaraan']) ?></td>
                            <td><?= htmlspecialchars($transaksi['nama_area']) ?></td>
                            <td><?= date('d-m-Y H:i', strtotime($transaksi['waktu_masuk'])) ?></td>
                            <td><?= $transaksi['waktu_keluar'] ? date('d-m-Y H:i', strtotime($transaksi['waktu_keluar'])) : '-' ?></td>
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
