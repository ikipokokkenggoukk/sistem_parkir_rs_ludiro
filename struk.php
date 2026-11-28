<?php
session_start();

$role = $_SESSION['role'] ?? '';
if (!isset($_SESSION['id_pengguna']) || !in_array($role, ['admin', 'petugas', 'owner'], true)) {
    header('Location: form_login.php');
    exit;
}

require_once __DIR__ . '/database/koneksi.php';
$idParkir = (int) ($_GET['id_parkir'] ?? 0);
$ambil = $koneksi->prepare(
    'SELECT transaksi.id_parkir, transaksi.waktu_masuk, transaksi.waktu_keluar, transaksi.durasi_jam,
            transaksi.biaya_total, transaksi.status, kendaraan.plat_nomor,
            kendaraan.jenis_kendaraan, area_parkir.nama_area, tarif.tarif_per_jam,
            user.nama_lengkap AS nama_petugas
     FROM transaksi
     JOIN kendaraan ON kendaraan.id_kendaraan = transaksi.id_kendaraan
     JOIN area_parkir ON area_parkir.id_area = transaksi.id_area
     JOIN tarif ON tarif.id_tarif = transaksi.id_tarif
     JOIN user ON user.id_user = transaksi.id_user
     WHERE transaksi.id_parkir = ? LIMIT 1'
);
$ambil->bind_param('i', $idParkir);
$ambil->execute();
$struk = $ambil->get_result()->fetch_assoc();
if (!$struk) {
    http_response_code(404);
    exit('Transaksi tidak ditemukan.');
}
if ($struk['status'] !== 'keluar') {
    http_response_code(409);
    exit('Struk hanya tersedia setelah transaksi check-out.');
}
$roleBase = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/' . $role . '/';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <base href="<?= htmlspecialchars($roleBase, ENT_QUOTES, 'UTF-8') ?>">
    <title>Struk Parkir #<?= (int) $struk['id_parkir'] ?></title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/frame.css">
    <style>
        .receipt { max-width: 620px; margin: 0 auto; padding: 26px; border: 1px solid #e0e4ea; background: #fff; }
        .receipt h2 { margin-top: 0; }
        .receipt dl { display: grid; grid-template-columns: 1fr auto; gap: 12px; margin: 20px 0; }
        .receipt dt { color: #596579; }
        .receipt dd { margin: 0; font-weight: 600; text-align: right; }
        .receipt-total { padding-top: 14px; border-top: 1px dashed #98a2b3; font-size: 20px; }
        .receipt-actions { display: flex; gap: 10px; justify-content: center; margin-top: 18px; }
        @media print { .dashboard-header, .dashboard-sidebar, .dashboard-footer, .receipt-actions { display: none !important; } .dashboard-layout { display:block; min-height:0; } .dashboard-main { padding:0; } .receipt { border:0; } body { background:#fff; } }
    </style>
</head>
<body>
<?php require __DIR__ . '/' . $role . '/header.php'; ?>
<section class="receipt">
    <h2>Struk Parkir</h2>
    <p>Sistem Informasi Parkir Rumah Sakit Ludiro</p>
    <dl>
        <dt>No. Transaksi</dt><dd><?= (int) $struk['id_parkir'] ?></dd>
        <dt>Status</dt><dd><?= htmlspecialchars(ucfirst($struk['status'])) ?></dd>
        <dt>Plat Nomor</dt><dd><?= htmlspecialchars($struk['plat_nomor']) ?></dd>
        <dt>Tipe Kendaraan</dt><dd><?= htmlspecialchars($struk['jenis_kendaraan']) ?></dd>
        <dt>Area</dt><dd><?= htmlspecialchars($struk['nama_area']) ?></dd>
        <dt>Waktu Masuk</dt><dd><?= date('d-m-Y H:i', strtotime($struk['waktu_masuk'])) ?></dd>
        <dt>Waktu Keluar</dt><dd><?= $struk['waktu_keluar'] ? date('d-m-Y H:i', strtotime($struk['waktu_keluar'])) : '-' ?></dd>
        <dt>Durasi</dt><dd><?= $struk['durasi_jam'] !== null ? (int) $struk['durasi_jam'] . ' jam' : 'Belum checkout' ?></dd>
        <dt>Tarif per jam</dt><dd>Rp <?= number_format((float) $struk['tarif_per_jam'], 0, ',', '.') ?></dd>
        <dt class="receipt-total">Total</dt><dd class="receipt-total">Rp <?= number_format((float) $struk['biaya_total'], 0, ',', '.') ?></dd>
    </dl>
    <p>Petugas: <?= htmlspecialchars($struk['nama_petugas']) ?></p>
</section>
<div class="receipt-actions"><button class="btn-submit" type="button" onclick="window.print()">Cetak Struk</button><button type="button" onclick="window.close()">Tutup</button></div>
<?php require __DIR__ . '/' . $role . '/footer.php'; ?>
<?php if (($_GET['cetak'] ?? '') === '1'): ?><script>window.addEventListener('load', () => window.print());</script><?php endif; ?>
</body>
</html>
