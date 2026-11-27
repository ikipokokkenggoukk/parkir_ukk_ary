<?php

$dbHost = 'localhost';
$dbUser = 'straa';
$dbPassword = '53715';
$dbName = 'parkir_ariee';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$koneksi = new mysqli($dbHost, $dbUser, $dbPassword, $dbName);
$koneksi->set_charset('utf8mb4');