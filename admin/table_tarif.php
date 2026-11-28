<?php
session_start();

if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../form_login.php');
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

if (isset($_GET['hapus'])) {
    $idTarif = (int) $_GET['hapus'];
    $perintah = $koneksi->prepare('DELETE FROM tarif WHERE id_tarif = ?');
    $perintah->bind_param('i', $idTarif);
    $perintah->execute();

    $pesan = 'Menghapus tarif parkir';
    $perintah = $koneksi->prepare(
        'INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())'
    );
    $perintah->bind_param('is', $_SESSION['id_pengguna'], $pesan);
    $perintah->execute();

    header('Location: table_tarif.php');
    exit;
}

$dataTarif = $koneksi->query(
    'SELECT tarif.*, jenis_kendaraan.nama_jenis
     FROM tarif
     JOIN jenis_kendaraan ON jenis_kendaraan.id_jenis_kendaraan = tarif.id_jenis_kendaraan
     ORDER BY tarif.id_tarif DESC'
)->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Tarif Parkir</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
    <section class="admin-data-section">
        <h2>Data Tarif Parkir</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Jenis</th>
                        <th>Tarif per Jam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataTarif as $tarif): ?>
                        <tr>
                            <td><?= htmlspecialchars($tarif['nama_jenis']) ?></td>
                            <td>Rp <?= number_format($tarif['tarif_per_jam'], 0, ',', '.') ?></td>
                            <td>
                                <a class="table-edit" href="form_tarif.php?edit=<?= $tarif['id_tarif'] ?>">Edit</a>
                                <a class="table-delete" href="table_tarif.php?hapus=<?= $tarif['id_tarif'] ?>">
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
