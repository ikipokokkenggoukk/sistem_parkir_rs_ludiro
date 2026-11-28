<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form_login.php');
    exit;
}

// Nama input ini mengikuti kolom pada tabel user.
$namaPengguna = trim($_POST['username'] ?? '');
$kataSandi = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';

if ($namaPengguna === '' || $kataSandi === '' || !in_array($role, ['admin', 'petugas', 'owner'], true)) {
    header('Location: form_login.php?gagal=1');
    exit;
}

require_once __DIR__ . '/database/koneksi.php';

$perintah = $koneksi->prepare(
    'SELECT id_user, nama_lengkap, username, password, role
     FROM user
     WHERE username = ? AND role = ? AND status_aktif = 1
     LIMIT 1'
);
    $perintah->bind_param('ss', $namaPengguna, $role);
$perintah->execute();
$pengguna = $perintah->get_result()->fetch_assoc();

if (!$pengguna) {
    header('Location: form_login.php?gagal=1');
    exit;
}

$sandiSesuai = password_verify($kataSandi, $pengguna['password']);

// Password lama yang belum di-hash akan di-hash setelah login berhasil.
if (!$sandiSesuai && hash_equals((string) $pengguna['password'], $kataSandi)) {
    $hashSandi = password_hash($kataSandi, PASSWORD_DEFAULT);
    $perintah = $koneksi->prepare('UPDATE user SET password = ? WHERE id_user = ?');
    $perintah->bind_param('si', $hashSandi, $pengguna['id_user']);
    $perintah->execute();
    $sandiSesuai = true;
}

if (!$sandiSesuai) {
    header('Location: form_login.php?gagal=1');
    exit;
}

session_regenerate_id(true);
$_SESSION['id_pengguna'] = (int) $pengguna['id_user'];
$_SESSION['nama_lengkap'] = $pengguna['nama_lengkap'];
$_SESSION['role'] = $pengguna['role'];
$_SESSION['login_berhasil'] = true;

if ($role === 'admin') {
    header('Location: admin/index.php');
} elseif ($role === 'petugas') {
    header('Location: petugas/index.php');
} else {
    header('Location: owner/index.php');
}
exit;
