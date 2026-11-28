<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../form_login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda Admin</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
    <section class="admin-welcome">
        <div>
            <span class="admin-eyebrow">DASHBOARD ADMIN</span>
            <h2>Selamat datang, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?></h2>
            <p>Pilih menu form untuk menambah data atau menu tabel untuk melihat data.</p>
        </div>
    </section>
<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
