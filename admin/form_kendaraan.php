<?php
session_start();

if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../form_login.php');
    exit;
}

header('Location: table_jenis_kendaraan.php');
exit;

require_once __DIR__ . '/../database/koneksi.php';

$daftarJenis = $koneksi->query(
    'SELECT nama_jenis FROM jenis_kendaraan ORDER BY nama_jenis'
)->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $platNomor = strtoupper(trim($_POST['plat_nomor'] ?? ''));
    $jenisKendaraan = trim($_POST['jenis_kendaraan'] ?? '');
    $warna = trim($_POST['warna'] ?? '');
    $pemilik = trim($_POST['pemilik'] ?? '');

    if ($platNomor !== '' && $jenisKendaraan !== '' && $pemilik !== '') {
        $perintah = $koneksi->prepare(
            'INSERT INTO kendaraan (plat_nomor, jenis_kendaraan, warna, pemilik, id_user)
             VALUES (?, ?, ?, ?, ?)'
        );
        $perintah->bind_param(
            'ssssi',
            $platNomor,
            $jenisKendaraan,
            $warna,
            $pemilik,
            $_SESSION['id_pengguna']
        );
        $perintah->execute();

        $pesan = 'Menambahkan kendaraan: ' . $platNomor;
        $perintah = $koneksi->prepare(
            'INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())'
        );
        $perintah->bind_param('is', $_SESSION['id_pengguna'], $pesan);
        $perintah->execute();

        header('Location: table_kendaraan.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Kendaraan</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
    <section class="admin-data-section">
        <h2>Tambah Kendaraan</h2>
        <form class="crud-form" method="post" action="form_kendaraan.php">
            <label>Plat nomor<input name="plat_nomor" required></label>
            <label>Jenis kendaraan
                <select name="jenis_kendaraan" required>
                    <option value="">Pilih jenis kendaraan</option>
                    <?php foreach ($daftarJenis as $jenis): ?>
                        <option value="<?= htmlspecialchars($jenis['nama_jenis']) ?>">
                            <?= htmlspecialchars($jenis['nama_jenis']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Warna<input name="warna"></label>
            <label>Nama pemilik<input name="pemilik" required></label>
            <button class="btn-submit" type="submit">Simpan</button>
        </form>
    </section>
<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
