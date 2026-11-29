<?php

$dbHost = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "parkir_ariee";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$koneksi = new mysqli($dbHost, $dbUser, $dbPassword, $dbName);
$koneksi->set_charset("utf8mb4");
