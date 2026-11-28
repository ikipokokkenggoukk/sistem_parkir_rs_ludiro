<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>
<header class="dashboard-header">
    <a href="index.php" class="brand">Sistem Parkir RS Ludiro</a>
    <div class="header-user">Petugas | <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? '') ?></div>
</header>
<div class="dashboard-layout">
    <?php require __DIR__ . '/menu.php'; ?>
    <main class="dashboard-main">
