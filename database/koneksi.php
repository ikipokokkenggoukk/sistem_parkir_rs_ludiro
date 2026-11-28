<?php
$server = 'localhost';
$penggunaDb = 'root';
$kataSandiDb = '';
$namaDb = 'parkir_rs_rudilo_event';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$koneksi = new mysqli($server, $penggunaDb, $kataSandiDb, $namaDb);
$koneksi->set_charset('utf8mb4');