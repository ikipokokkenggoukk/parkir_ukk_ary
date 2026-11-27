<?php
session_start();

if (!isset($_SESSION['user_id'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../form_login.php');
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

$jenisRows = $koneksi->query('SELECT * FROM jenis_kendaraan ORDER BY nama_jenis')->fetch_all(MYSQLI_ASSOC);
$areaRows = $koneksi->query('SELECT * FROM area_parkir ORDER BY nama_area')->fetch_all(MYSQLI_ASSOC);
$tarifRows = $koneksi->query('SELECT t.*, j.nama_jenis FROM tarif t JOIN jenis_kendaraan j ON j.id_jenis_kendaraan=t.id_jenis_kendaraan ORDER BY t.id_tarif DESC')->fetch_all(MYSQLI_ASSOC);
$kendaraanRows = $koneksi->query('SELECT k.*, u.nama_lengkap FROM kendaraan k LEFT JOIN user u ON u.id_user=k.id_user ORDER BY k.id_kendaraan DESC')->fetch_all(MYSQLI_ASSOC);
$userRows = $koneksi->query('SELECT id_user,nama_lengkap,username,role,status_aktif FROM user ORDER BY nama_lengkap')->fetch_all(MYSQLI_ASSOC);
$logRows = $koneksi->query('SELECT l.*, u.nama_lengkap FROM log_aktivitas l JOIN user u ON u.id_user=l.id_user ORDER BY l.waktu_aktivitas DESC LIMIT 50')->fetch_all(MYSQLI_ASSOC);
$transaksiRows = $koneksi->query('SELECT tr.*, k.plat_nomor, k.pemilik, a.nama_area FROM transaksi tr JOIN kendaraan k ON k.id_kendaraan=tr.id_kendaraan JOIN area_parkir a ON a.id_area=tr.id_area ORDER BY tr.waktu_masuk DESC LIMIT 50')->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
</head>
<body class="admin-page">
<div class="admin-layout">
    <aside class="admin-sidebar">
        <a class="admin-brand" href="#dashboard">
            <span class="admin-brand-mark">P</span>
            <span>Sistem Parkir<small>Panel Admin</small></span>
        </a>
        <nav class="admin-menu">
            <a class="admin-menu-link active" href="#dashboard">Dashboard</a>
            <a class="admin-menu-link" href="#jenis">Jenis Kendaraan</a>
            <a class="admin-menu-link" href="#tarif">Tarif</a>
            <a class="admin-menu-link" href="#area">Area</a>
            <a class="admin-menu-link" href="#kendaraan">Kendaraan</a>
            <a class="admin-menu-link" href="#user">User</a>
            <a class="admin-menu-link" href="#log">Log & Transaksi</a>
        </nav>
        <a class="admin-back-link" href="../logout.php">Keluar</a>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <div>
                <span class="admin-eyebrow">AREA ADMINISTRATOR</span>
                <h1>Dashboard Admin</h1>
            </div>
            <span class="admin-profile">A</span>
        </header>

        <section id="dashboard" class="admin-welcome">
            <div>
                <span class="admin-eyebrow">SISTEM PARKIR</span>
                <h2>Selamat datang, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?></h2>
                <p>Kelola seluruh master data dan pantau aktivitas transaksi.</p>
            </div>
            <span class="admin-welcome-mark">P</span>
        </section>

        <?php
        include __DIR__ . '/jenis_kendaraan.php';
        include __DIR__ . '/tarif.php';
        include __DIR__ . '/area.php';
        include __DIR__ . '/kendaraan.php';
        include __DIR__ . '/user.php';
        include __DIR__ . '/log.php';
        ?>
    </main>
</div>
</body>
</html>
