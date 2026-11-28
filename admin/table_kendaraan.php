<?php
session_start();

if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../form_login.php');
    exit;
}

header('Location: table_jenis_kendaraan.php');
exit;

require_once __DIR__ . '/../database/koneksi.php';

if (isset($_GET['hapus'])) {
    $idKendaraan = (int) $_GET['hapus'];
    $perintah = $koneksi->prepare('DELETE FROM kendaraan WHERE id_kendaraan = ?');
    $perintah->bind_param('i', $idKendaraan);
    $perintah->execute();

    $pesan = 'Menghapus data kendaraan';
    $perintah = $koneksi->prepare(
        'INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())'
    );
    $perintah->bind_param('is', $_SESSION['id_pengguna'], $pesan);
    $perintah->execute();

    header('Location: table_kendaraan.php');
    exit;
}

$dataKendaraan = $koneksi->query(
    'SELECT * FROM kendaraan ORDER BY id_kendaraan DESC'
)->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kendaraan</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
    <section class="admin-data-section">
        <h2>Data Kendaraan</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Plat</th>
                        <th>Jenis</th>
                        <th>Warna</th>
                        <th>Pemilik</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataKendaraan as $kendaraan): ?>
                        <tr>
                            <td><?= htmlspecialchars($kendaraan['plat_nomor']) ?></td>
                            <td><?= htmlspecialchars($kendaraan['jenis_kendaraan']) ?></td>
                            <td><?= htmlspecialchars($kendaraan['warna']) ?></td>
                            <td><?= htmlspecialchars($kendaraan['pemilik']) ?></td>
                            <td>
                                <a class="table-edit" href="form_kendaraan.php?edit=<?= $kendaraan['id_kendaraan'] ?>">Edit</a>
                                <a class="table-delete" href="table_kendaraan.php?hapus=<?= $kendaraan['id_kendaraan'] ?>">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
