<?php
session_start();

if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../form_login.php');
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

$idEdit = (int) ($_GET['edit'] ?? 0);
$areaEdit = null;
if ($idEdit > 0) {
    $ambil = $koneksi->prepare('SELECT nama_area, kapasitas FROM area_parkir WHERE id_area = ?');
    $ambil->bind_param('i', $idEdit);
    $ambil->execute();
    $areaEdit = $ambil->get_result()->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaArea = trim($_POST['nama_area'] ?? '');
    $kapasitas = (int) ($_POST['kapasitas'] ?? 0);

    if ($namaArea !== '' && $kapasitas > 0) {
        if ($idEdit > 0) {
            $perintah = $koneksi->prepare('UPDATE area_parkir SET nama_area = ?, kapasitas = ? WHERE id_area = ?');
            $perintah->bind_param('sii', $namaArea, $kapasitas, $idEdit);
        } else {
            $perintah = $koneksi->prepare('INSERT INTO area_parkir (nama_area, kapasitas) VALUES (?, ?)');
            $perintah->bind_param('si', $namaArea, $kapasitas);
        }
        $perintah->execute();

        $pesan = ($idEdit > 0 ? 'Mengubah' : 'Menambahkan') . ' area parkir: ' . $namaArea;
        $perintah = $koneksi->prepare(
            'INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())'
        );
        $perintah->bind_param('is', $_SESSION['id_pengguna'], $pesan);
        $perintah->execute();

        header('Location: table_area.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Area Parkir</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
    <section class="admin-data-section">
        <h2><?= $idEdit > 0 ? 'Edit Area Parkir' : 'Tambah Area Parkir' ?></h2>
        <form class="crud-form" method="post" action="form_area.php">
            <label>Nama area<input name="nama_area" value="<?= htmlspecialchars($areaEdit['nama_area'] ?? '') ?>" required></label>
            <label>
                Kapasitas
                <input
                    type="number"
                    name="kapasitas"
                    min="1"
                    value="<?= htmlspecialchars((string) ($areaEdit['kapasitas'] ?? '')) ?>"
                    required
                >
            </label>
            <button class="btn-submit" type="submit">Simpan</button>
        </form>
    </section>
<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
