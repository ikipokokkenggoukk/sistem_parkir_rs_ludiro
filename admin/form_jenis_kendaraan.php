<?php
session_start();

if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../form_login.php');
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaJenis = trim($_POST['nama_jenis'] ?? '');

    if ($namaJenis !== '') {
        $perintah = $koneksi->prepare(
            'INSERT INTO jenis_kendaraan (nama_jenis) VALUES (?)'
        );
        $perintah->bind_param('s', $namaJenis);
        $perintah->execute();

        $pesan = 'Menambahkan jenis kendaraan: ' . $namaJenis;
        $perintah = $koneksi->prepare(
            'INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())'
        );
        $perintah->bind_param('is', $_SESSION['id_pengguna'], $pesan);
        $perintah->execute();

        header('Location: table_jenis_kendaraan.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Jenis Kendaraan</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
    <section class="admin-data-section">
        <h2>Tambah Jenis Kendaraan</h2>
        <form class="crud-form" method="post" action="form_jenis_kendaraan.php">
            <label>Nama jenis<input name="nama_jenis" required></label>
            <button class="btn-submit" type="submit">Simpan</button>
        </form>
    </section>
<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
