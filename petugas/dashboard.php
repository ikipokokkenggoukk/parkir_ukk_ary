<?php
session_start();

if (!isset($_SESSION['user_id'], $_SESSION['role']) || $_SESSION['role'] !== 'petugas') {
    header('Location: ../form_login.php');
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

$jenisRows = $koneksi->query('SELECT * FROM jenis_kendaraan ORDER BY nama_jenis')->fetch_all(MYSQLI_ASSOC);
$areaRows = $koneksi->query('SELECT * FROM area_parkir ORDER BY nama_area')->fetch_all(MYSQLI_ASSOC);
$aktifRows = $koneksi->query("SELECT tr.*, k.plat_nomor, k.pemilik, a.nama_area FROM transaksi tr JOIN kendaraan k ON k.id_kendaraan=tr.id_kendaraan JOIN area_parkir a ON a.id_area=tr.id_area WHERE tr.status='masuk' ORDER BY tr.waktu_masuk DESC")->fetch_all(MYSQLI_ASSOC);
$riwayatRows = $koneksi->query("SELECT tr.*, k.plat_nomor, k.pemilik, a.nama_area FROM transaksi tr JOIN kendaraan k ON k.id_kendaraan=tr.id_kendaraan JOIN area_parkir a ON a.id_area=tr.id_area ORDER BY tr.waktu_masuk DESC LIMIT 30")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petugas Parkir</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/petugas.css">
</head>
<body class="admin-page">
<div class="admin-layout">
    <aside class="admin-sidebar">
        <a class="admin-brand" href="#">
            <span class="admin-brand-mark">P</span>
            <span>Sistem Parkir<small>Panel Petugas</small></span>
        </a>
        <nav class="admin-menu">
            <a class="admin-menu-link active" href="#checkin">Check In</a>
            <a class="admin-menu-link" href="#aktif">Parkir Aktif</a>
            <a class="admin-menu-link" href="#riwayat">Riwayat</a>
        </nav>
        <a class="admin-back-link" href="../logout.php">Keluar</a>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <div>
                <span class="admin-eyebrow">AREA PETUGAS</span>
                <h1>Transaksi Parkir</h1>
            </div>
            <span class="admin-profile">PT</span>
        </header>

        <?php if (isset($_GET['pesan'])): ?>
            <p class="notice">
                <?= $_GET['pesan'] === 'checkin'
                    ? 'Check-in berhasil.'
                    : ($_GET['pesan'] === 'checkout' ? 'Check-out berhasil.' : 'Kendaraan masih memiliki transaksi aktif.') ?>
            </p>
        <?php endif; ?>

        <?php
        include __DIR__ . '/checkin.php';
        include __DIR__ . '/aktif.php';
        include __DIR__ . '/riwayat.php';
        ?>
    </main>
</div>
</body>
</html>
