<?php
session_start();

if (
    !isset($_SESSION["user_id"], $_SESSION["role"]) ||
    $_SESSION["role"] !== "owner"
) {
    header("Location: ../form_login.php");
    exit();
}

require_once __DIR__ . "/../database/koneksi.php";

$tanggalAwal = $tanggalAkhir = "";
ob_start();
require __DIR__ . "/table_laporan.php";
$tableView = ob_get_clean();
ob_start();
require __DIR__ . "/form_laporan.php";
$formView = ob_get_clean();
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
        <a class="admin-brand" href="dashboard.php#laporan">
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
                <h1>Laporan Transaksi</h1>
            </div>
            <span class="admin-profile">O</span>
        </header>

        <section id="laporan" class="admin-welcome">
            <div>
                <span class="admin-eyebrow">LAPORAN PERIODE</span>
                <h2><?= date("d-m-Y", strtotime($tanggalAwal)) ?> s/d <?= date("d-m-Y", strtotime($tanggalAkhir)) ?></h2>
                <p>Pantau transaksi dan pendapatan parkir berdasarkan periode yang dipilih.</p>
            </div>
            <span class="admin-welcome-mark">Rp</span>
        </section>

        <?= $formView ?>
        <?= $tableView ?>
    </main>
</div>
</body>
</html>
