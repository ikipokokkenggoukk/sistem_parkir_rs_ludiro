<?php
session_start();
if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'petugas') {
    header('Location: ../form_login.php');
    exit;
}
$idParkir = (int) ($_GET['id_parkir'] ?? 0);
header('Location: form_checkin.php' . ($idParkir > 0 ? '?id_parkir=' . $idParkir : ''));
exit;
