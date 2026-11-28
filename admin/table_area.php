<?php
session_start();

if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../form_login.php');
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

if (isset($_GET['hapus'])) {
    $idArea = (int) $_GET['hapus'];
    $perintah = $koneksi->prepare('DELETE FROM area_parkir WHERE id_area = ?');
    $perintah->bind_param('i', $idArea);
    $perintah->execute();

    $pesan = 'Menghapus area parkir';
    $perintah = $koneksi->prepare(
        'INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())'
    );
    $perintah->bind_param('is', $_SESSION['id_pengguna'], $pesan);
    $perintah->execute();

    header('Location: table_area.php');
    exit;
}

$dataArea = $koneksi->query(
    'SELECT * FROM area_parkir ORDER BY nama_area'
)->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Area Parkir</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
    <section class="admin-data-section">
        <h2>Data Area Parkir</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Area</th>
                        <th>Kapasitas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataArea as $area): ?>
                        <tr>
                            <td><?= htmlspecialchars($area['nama_area']) ?></td>
                            <td><?= $area['kapasitas'] ?></td>
                            <td>
                                <a class="table-edit" href="form_area.php?edit=<?= $area['id_area'] ?>">Edit</a>
                                <a class="table-delete" href="table_area.php?hapus=<?= $area['id_area'] ?>">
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
