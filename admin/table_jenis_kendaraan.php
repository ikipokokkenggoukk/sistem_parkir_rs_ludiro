<?php
session_start();

if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../form_login.php');
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

if (isset($_GET['hapus'])) {
    $idJenis = (int) $_GET['hapus'];
    $perintah = $koneksi->prepare(
        'DELETE FROM jenis_kendaraan WHERE id_jenis_kendaraan = ?'
    );
    $perintah->bind_param('i', $idJenis);
    $perintah->execute();

    $pesan = 'Menghapus jenis kendaraan';
    $perintah = $koneksi->prepare(
        'INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())'
    );
    $perintah->bind_param('is', $_SESSION['id_pengguna'], $pesan);
    $perintah->execute();

    header('Location: table_jenis_kendaraan.php');
    exit;
}

$dataJenis = $koneksi->query(
    'SELECT * FROM jenis_kendaraan ORDER BY nama_jenis'
)->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jenis Kendaraan</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
    <section class="admin-data-section">
        <h2>Data Jenis Kendaraan</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Jenis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataJenis as $jenis): ?>
                        <tr>
                            <td><?= htmlspecialchars($jenis['nama_jenis']) ?></td>
                            <td>
                                <a class="table-edit" href="form_jenis_kendaraan.php?edit=<?= $jenis['id_jenis_kendaraan'] ?>">Edit</a>
                                <a class="table-delete"
                                   href="table_jenis_kendaraan.php?hapus=<?= $jenis['id_jenis_kendaraan'] ?>">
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
