<?php
session_start();

if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../form_login.php');
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaLengkap = trim($_POST['nama_lengkap'] ?? '');
    $namaPengguna = trim($_POST['username'] ?? '');
    $kataSandi = $_POST['password'] ?? '';
    $peran = $_POST['role'] ?? '';

    if (
        $namaLengkap !== '' &&
        $namaPengguna !== '' &&
        $kataSandi !== '' &&
        in_array($peran, ['admin', 'petugas', 'owner'], true)
    ) {
        $hashSandi = password_hash($kataSandi, PASSWORD_DEFAULT);
        $perintah = $koneksi->prepare(
            'INSERT INTO user (nama_lengkap, username, password, role, status_aktif)
             VALUES (?, ?, ?, ?, 1)'
        );
        $perintah->bind_param('ssss', $namaLengkap, $namaPengguna, $hashSandi, $peran);
        $perintah->execute();

        $pesan = 'Menambahkan pengguna: ' . $namaPengguna;
        $perintah = $koneksi->prepare(
            'INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())'
        );
        $perintah->bind_param('is', $_SESSION['id_pengguna'], $pesan);
        $perintah->execute();

        header('Location: table_user.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pengguna</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
    <section class="admin-data-section">
        <h2>Tambah Pengguna</h2>
        <form class="crud-form" method="post" action="form_user.php">
            <label>Nama lengkap<input name="nama_lengkap" required></label>
            <label>Username<input name="username" required></label>
            <label>Password<input type="password" name="password" required></label>
            <label>Peran
                <select name="role" required>
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                    <option value="owner">Owner</option>
                </select>
            </label>
            <button class="btn-submit" type="submit">Simpan</button>
        </form>
    </section>
<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
