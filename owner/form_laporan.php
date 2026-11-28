<?php
session_start();
if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'owner') {
    header('Location: ../form_login.php');
    exit;
}
$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: table_laporan.php' . ($query !== '' ? '?' . $query : ''));
exit;
