<?php
session_start();

if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../form_login.php');
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

$dataLog = $koneksi->query(
    'SELECT log_aktivitas.*, user.nama_lengkap
     FROM log_aktivitas
     JOIN user ON user.id_user = log_aktivitas.id_user
     ORDER BY log_aktivitas.waktu_aktivitas DESC
     LIMIT 100'
)->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Log Aktivitas</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
    <section class="admin-data-section">
        <h2>Log Aktivitas</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Aktivitas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataLog as $log): ?>
                        <tr>
                            <td><?= date('d-m-Y H:i', strtotime($log['waktu_aktivitas'])) ?></td>
                            <td><?= htmlspecialchars($log['nama_lengkap']) ?></td>
                            <td><?= htmlspecialchars($log['aktivitas']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
