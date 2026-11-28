<?php
session_start();

if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../form_login.php');
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

if (isset($_GET['hapus'])) {
    $idPengguna = (int) $_GET['hapus'];

    if ($idPengguna !== (int) $_SESSION['id_pengguna']) {
        $perintah = $koneksi->prepare('DELETE FROM user WHERE id_user = ?');
        $perintah->bind_param('i', $idPengguna);
        $perintah->execute();

        $pesan = 'Menghapus data pengguna';
        $perintah = $koneksi->prepare(
            'INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())'
        );
        $perintah->bind_param('is', $_SESSION['id_pengguna'], $pesan);
        $perintah->execute();
    }

    header('Location: table_user.php');
    exit;
}

$dataPengguna = $koneksi->query(
    'SELECT id_user, nama_lengkap, username, role, status_aktif
     FROM user
     ORDER BY nama_lengkap'
)->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pengguna</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
    <section class="admin-data-section">
        <h2>Data Pengguna</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataPengguna as $pengguna): ?>
                        <tr>
                            <td><?= htmlspecialchars($pengguna['nama_lengkap']) ?></td>
                            <td><?= htmlspecialchars($pengguna['username']) ?></td>
                            <td><?= htmlspecialchars($pengguna['role']) ?></td>
                            <td><?= $pengguna['status_aktif'] ? 'Aktif' : 'Nonaktif' ?></td>
                            <td>
                                <?php if ((int) $pengguna['id_user'] !== (int) $_SESSION['id_pengguna']): ?>
                                    <a class="table-edit" href="form_user.php?edit=<?= $pengguna['id_user'] ?>">Edit</a>
                                    <a class="table-delete" href="table_user.php?hapus=<?= $pengguna['id_user'] ?>">Hapus</a>
                                <?php endif; ?>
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
