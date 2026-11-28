<?php
session_start();
if (!isset($_SESSION['id_pengguna'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') { header('Location: ../form_login.php'); exit; }
header('Location: home.php');
exit;
