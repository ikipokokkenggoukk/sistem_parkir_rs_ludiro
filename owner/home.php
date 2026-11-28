<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'owner') {
    header('Location: ../form_login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda Owner</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
    <section class="admin-welcome">
        <div>
            <span class="admin-eyebrow">DASHBOARD OWNER</span>
            <h2>Selamat datang, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?></h2>
            <p>Buka Laporan Transaksi untuk memfilter periode dan melihat riwayat transaksi serta pendapatan.</p>
        </div>
    </section>
<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
