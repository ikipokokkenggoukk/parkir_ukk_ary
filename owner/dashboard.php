<?php
session_start();

if (!isset($_SESSION['user_id'], $_SESSION['role']) || $_SESSION['role'] !== 'owner') {
    header('Location: ../form_login.php');
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

$tanggalAwal = $_GET['tanggal_awal'] ?? date('Y-m-01');
$tanggalAkhir = $_GET['tanggal_akhir'] ?? date('Y-m-d');

$query = $koneksi->prepare("SELECT tr.*, k.plat_nomor, k.pemilik, a.nama_area, u.nama_lengkap
    FROM transaksi tr
    JOIN kendaraan k ON k.id_kendaraan=tr.id_kendaraan
    JOIN area_parkir a ON a.id_area=tr.id_area
    JOIN user u ON u.id_user=tr.id_user
    WHERE DATE(tr.waktu_masuk)>=? AND DATE(tr.waktu_masuk)<=?
    ORDER BY tr.waktu_masuk DESC");
$query->bind_param('ss', $tanggalAwal, $tanggalAkhir);
$query->execute();
$rows = $query->get_result()->fetch_all(MYSQLI_ASSOC);

$totalTransaksi = count($rows);
$totalPendapatan = 0;
foreach ($rows as $row) {
    $totalPendapatan += (float) $row['biaya_total'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Owner</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/admin.css">
    <link rel="stylesheet" href="../style/owner.css">
</head>
<body class="admin-page">
<div class="admin-layout">
    <aside class="admin-sidebar">
        <a class="admin-brand" href="#">
            <span class="admin-brand-mark">P</span>
            <span>Sistem Parkir<small>Panel Owner</small></span>
        </a>
        <nav class="admin-menu">
            <a class="admin-menu-link active" href="#laporan">Laporan</a>
        </nav>
        <a class="admin-back-link" href="../logout.php">Keluar</a>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <div>
                <span class="admin-eyebrow">AREA OWNER</span>
                <h1>Pemantauan Transaksi</h1>
            </div>
            <span class="admin-profile">O</span>
        </header>

        <section id="laporan" class="admin-welcome">
            <div>
                <span class="admin-eyebrow">LAPORAN PERIODE</span>
                <h2><?= date('d-m-Y', strtotime($tanggalAwal)) ?> s/d <?= date('d-m-Y', strtotime($tanggalAkhir)) ?></h2>
                <p>Pantau transaksi dan pendapatan parkir berdasarkan periode yang dipilih.</p>
            </div>
            <span class="admin-welcome-mark">Rp</span>
        </section>

        <?php
        include __DIR__ . '/filter.php';
        include __DIR__ . '/laporan.php';
        ?>
    </main>
</div>
</body>
</html>
