<?php
session_start();

if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../form_login.php');
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

$daftarJenis = $koneksi->query(
    'SELECT id_jenis_kendaraan, nama_jenis FROM jenis_kendaraan ORDER BY nama_jenis'
)->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idJenis = (int) ($_POST['id_jenis_kendaraan'] ?? 0);
    $tarifPerJam = (float) ($_POST['tarif_per_jam'] ?? 0);

    if ($idJenis > 0 && $tarifPerJam >= 0) {
        $perintah = $koneksi->prepare(
            'INSERT INTO tarif (id_jenis_kendaraan, tarif_per_jam) VALUES (?, ?)'
        );
        $perintah->bind_param('id', $idJenis, $tarifPerJam);
        $perintah->execute();

        $pesan = 'Menambahkan tarif parkir';
        $perintah = $koneksi->prepare(
            'INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())'
        );
        $perintah->bind_param('is', $_SESSION['id_pengguna'], $pesan);
        $perintah->execute();

        header('Location: table_tarif.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Tarif</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
    <section class="admin-data-section">
        <h2>Tambah Tarif Parkir</h2>
        <form class="crud-form" method="post" action="form_tarif.php">
            <label>Jenis kendaraan
                <select name="id_jenis_kendaraan" required>
                    <option value="">Pilih jenis kendaraan</option>
                    <?php foreach ($daftarJenis as $jenis): ?>
                        <option value="<?= $jenis['id_jenis_kendaraan'] ?>">
                            <?= htmlspecialchars($jenis['nama_jenis']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Tarif per jam<input type="number" name="tarif_per_jam" min="0" step="100" required></label>
            <button class="btn-submit" type="submit">Simpan</button>
        </form>
    </section>
<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
