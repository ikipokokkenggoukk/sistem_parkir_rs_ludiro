<?php
session_start();

if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'petugas') {
    header('Location: ../form_login.php');
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

$daftarJenis = $koneksi->query(
    'SELECT id_jenis_kendaraan, nama_jenis FROM jenis_kendaraan ORDER BY nama_jenis'
)->fetch_all(MYSQLI_ASSOC);
$daftarArea = $koneksi->query(
    'SELECT id_area, nama_area, kapasitas FROM area_parkir ORDER BY nama_area'
)->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['operasi'] ?? '') === 'checkout') {
    $idParkir = (int) ($_POST['id_parkir'] ?? 0);
    $perintah = $koneksi->prepare(
        "SELECT transaksi.waktu_masuk, kendaraan.plat_nomor, tarif.tarif_per_jam
         FROM transaksi
         JOIN kendaraan ON kendaraan.id_kendaraan = transaksi.id_kendaraan
         JOIN tarif ON tarif.id_tarif = transaksi.id_tarif
         WHERE transaksi.id_parkir = ? AND transaksi.status = 'masuk'"
    );
    $perintah->bind_param('i', $idParkir);
    $perintah->execute();
    $transaksi = $perintah->get_result()->fetch_assoc();
    if ($transaksi) {
        $durasi = max(1, (int) ceil((time() - strtotime($transaksi['waktu_masuk'])) / 3600));
        $biaya = $durasi * (float) $transaksi['tarif_per_jam'];
        $perintah = $koneksi->prepare("UPDATE transaksi SET waktu_keluar = NOW(), durasi_jam = ?, biaya_total = ?, status = 'keluar' WHERE id_parkir = ? AND status = 'masuk'");
        $perintah->bind_param('idi', $durasi, $biaya, $idParkir);
        $perintah->execute();
        $pesan = 'Check-out kendaraan ' . $transaksi['plat_nomor'];
        $log = $koneksi->prepare('INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())');
        $log->bind_param('is', $_SESSION['id_pengguna'], $pesan);
        $log->execute();
        header('Location: ../struk.php?id_parkir=' . $idParkir . '&cetak=1');
        exit;
    }
    header('Location: form_checkin.php?gagal_checkout=1');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $platNomor = strtoupper(trim($_POST['plat_nomor'] ?? ''));
    $idJenis = (int) ($_POST['id_jenis_kendaraan'] ?? 0);
    $warna = trim($_POST['warna'] ?? '');
    $pemilik = trim($_POST['pemilik'] ?? '');
    $idArea = (int) ($_POST['id_area'] ?? 0);

    $perintah = $koneksi->prepare(
        'SELECT nama_jenis FROM jenis_kendaraan WHERE id_jenis_kendaraan = ?'
    );
    $perintah->bind_param('i', $idJenis);
    $perintah->execute();
    $jenis = $perintah->get_result()->fetch_assoc();

    if ($platNomor === '' || !$jenis || $idArea < 1) {
        header('Location: form_checkin.php?gagal=1');
        exit;
    }

    $perintah = $koneksi->prepare(
        'SELECT id_kendaraan FROM kendaraan WHERE plat_nomor = ? LIMIT 1'
    );
    $perintah->bind_param('s', $platNomor);
    $perintah->execute();
    $kendaraan = $perintah->get_result()->fetch_assoc();

    if ($kendaraan) {
        $idKendaraan = (int) $kendaraan['id_kendaraan'];
        $perintah = $koneksi->prepare(
            'UPDATE kendaraan SET jenis_kendaraan = ?, warna = ?, pemilik = ?, id_user = ? WHERE id_kendaraan = ?'
        );
        $perintah->bind_param('sssii', $jenis['nama_jenis'], $warna, $pemilik, $_SESSION['id_pengguna'], $idKendaraan);
        $perintah->execute();
    } else {
        $perintah = $koneksi->prepare(
            'INSERT INTO kendaraan (plat_nomor, jenis_kendaraan, warna, pemilik, id_user)
             VALUES (?, ?, ?, ?, ?)'
        );
        $perintah->bind_param(
            'ssssi',
            $platNomor,
            $jenis['nama_jenis'],
            $warna,
            $pemilik,
            $_SESSION['id_pengguna']
        );
        $perintah->execute();
        $idKendaraan = $perintah->insert_id;
    }

    $perintah = $koneksi->prepare(
        "SELECT id_parkir FROM transaksi WHERE id_kendaraan = ? AND status = 'masuk' LIMIT 1"
    );
    $perintah->bind_param('i', $idKendaraan);
    $perintah->execute();
    $transaksiAktif = $perintah->get_result()->fetch_assoc();

    if ($transaksiAktif) {
        header('Location: table_aktif.php?pesan=aktif');
        exit;
    }

    $perintah = $koneksi->prepare(
        'SELECT id_tarif FROM tarif WHERE id_jenis_kendaraan = ? ORDER BY id_tarif DESC LIMIT 1'
    );
    $perintah->bind_param('i', $idJenis);
    $perintah->execute();
    $tarif = $perintah->get_result()->fetch_assoc();

    if (!$tarif) {
        header('Location: form_checkin.php?gagal=tarif');
        exit;
    }

    $idTarif = (int) $tarif['id_tarif'];
    $perintah = $koneksi->prepare(
        "INSERT INTO transaksi
         (id_kendaraan, waktu_masuk, id_tarif, durasi_jam, biaya_total, status, id_user, id_area)
         VALUES (?, NOW(), ?, NULL, 0, 'masuk', ?, ?)"
    );
    $perintah->bind_param(
        'iiii',
        $idKendaraan,
        $idTarif,
        $_SESSION['id_pengguna'],
        $idArea
    );
    $perintah->execute();

    $pesan = 'Check-in kendaraan ' . $platNomor;
    $perintah = $koneksi->prepare(
        'INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())'
    );
    $perintah->bind_param('is', $_SESSION['id_pengguna'], $pesan);
    $perintah->execute();

    header('Location: table_aktif.php?pesan=checkin');
    exit;
}

$pesanGagal = $_GET['gagal'] ?? '';
$daftarKendaraanAktif = $koneksi->query(
    "SELECT transaksi.id_parkir, kendaraan.plat_nomor, kendaraan.jenis_kendaraan, area_parkir.nama_area
     FROM transaksi JOIN kendaraan ON kendaraan.id_kendaraan = transaksi.id_kendaraan
     JOIN area_parkir ON area_parkir.id_area = transaksi.id_area
     WHERE transaksi.status = 'masuk' ORDER BY transaksi.waktu_masuk DESC"
)->fetch_all(MYSQLI_ASSOC);
$idParkirTerpilih = (int) ($_GET['id_parkir'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Parkir</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
    <link rel="stylesheet" href="../style/petugas.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
    <section class="admin-data-section">
        <h2>Transaksi Parkir</h2>
        <h3>Check In</h3>
        <p>Isi data kendaraan untuk mencatat waktu masuk parkir.</p>
        <?php if ($pesanGagal === 'tarif'): ?>
            <p class="notice">Tarif untuk jenis kendaraan ini belum tersedia.</p>
        <?php elseif ($pesanGagal === '1'): ?>
            <p class="notice">Periksa kembali data kendaraan dan area parkir.</p>
        <?php endif; ?>
        <form class="crud-form petugas-form" method="post" action="form_checkin.php">
            <input type="hidden" name="operasi" value="checkin">
            <label>Plat nomor<input name="plat_nomor" required></label>
            <label>Jenis kendaraan
                <select name="id_jenis_kendaraan" required>
                    <option value="">Pilih jenis</option>
                    <?php foreach ($daftarJenis as $jenis): ?>
                        <option value="<?= $jenis['id_jenis_kendaraan'] ?>">
                            <?= htmlspecialchars($jenis['nama_jenis']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Warna<input name="warna" required></label>
            <label>Nama pemilik<input name="pemilik" required></label>
            <label>Area parkir
                <select name="id_area" required>
                    <option value="">Pilih area</option>
                    <?php foreach ($daftarArea as $area): ?>
                        <option value="<?= $area['id_area'] ?>">
                            <?= htmlspecialchars($area['nama_area']) ?> (<?= $area['kapasitas'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button class="btn-submit" type="submit">Simpan Check In</button>
        </form>
    </section>
    <section class="admin-data-section">
        <h3>Check Out</h3>
        <p>Pilih transaksi kendaraan aktif dari database untuk menyelesaikan parkir.</p>
        <?php if (($_GET['gagal_checkout'] ?? '') === '1'): ?><p class="notice">Transaksi aktif tidak ditemukan. Muat ulang halaman dan pilih kembali.</p><?php endif; ?>
        <form class="crud-form" method="post" action="form_checkin.php">
            <input type="hidden" name="operasi" value="checkout">
            <label>Transaksi aktif
                <select name="id_parkir" required>
                    <option value="">Pilih kendaraan aktif</option>
                    <?php foreach ($daftarKendaraanAktif as $aktif): ?>
                        <option value="<?= (int) $aktif['id_parkir'] ?>" <?= $idParkirTerpilih === (int) $aktif['id_parkir'] ? 'selected' : '' ?>><?= htmlspecialchars($aktif['plat_nomor'] . ' - ' . $aktif['jenis_kendaraan'] . ' (' . $aktif['nama_area'] . ')') ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button class="btn-submit" type="submit">Proses Check Out</button>
        </form>
    </section>
<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
