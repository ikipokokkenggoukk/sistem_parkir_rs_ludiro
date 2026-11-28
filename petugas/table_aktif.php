<?php
session_start();

if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'petugas') {
    header('Location: ../form_login.php');
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

$kendaraanAktif = $koneksi->query(
    "SELECT transaksi.*, kendaraan.plat_nomor, kendaraan.jenis_kendaraan, area_parkir.nama_area
     FROM transaksi
     JOIN kendaraan ON kendaraan.id_kendaraan = transaksi.id_kendaraan
     JOIN area_parkir ON area_parkir.id_area = transaksi.id_area
     WHERE transaksi.status = 'masuk'
     ORDER BY transaksi.waktu_masuk DESC"
)->fetch_all(MYSQLI_ASSOC);

$pesan = $_GET['pesan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kendaraan Aktif</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
    <?php if ($pesan === 'checkin'): ?>
        <p class="notice">Check-in berhasil.</p>
    <?php elseif ($pesan === 'checkout'): ?>
        <p class="notice">Check-out berhasil.</p>
    <?php elseif ($pesan === 'aktif'): ?>
        <p class="notice">Kendaraan masih memiliki transaksi aktif.</p>
    <?php elseif ($pesan === 'gagal_checkout'): ?>
        <p class="notice">Transaksi aktif tidak ditemukan.</p>
    <?php endif; ?>

    <section class="admin-data-section">
        <h2>Kendaraan Aktif</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Plat</th>
                        <th>Tipe Kendaraan</th>
                        <th>Area</th>
                        <th>Waktu Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kendaraanAktif as $kendaraan): ?>
                        <tr>
                            <td><?= htmlspecialchars($kendaraan['plat_nomor']) ?></td>
                            <td><?= htmlspecialchars($kendaraan['jenis_kendaraan']) ?></td>
                            <td><?= htmlspecialchars($kendaraan['nama_area']) ?></td>
                            <td><?= date('d-m-Y H:i', strtotime($kendaraan['waktu_masuk'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
