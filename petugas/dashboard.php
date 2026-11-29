<?php
session_start();

if (
    !isset($_SESSION["user_id"], $_SESSION["role"]) ||
    $_SESSION["role"] !== "petugas"
) {
    header("Location: ../form_login.php");
    exit();
}

require_once __DIR__ . "/../database/koneksi.php";

$csrfToken = $_SESSION["csrf_token"] ?? bin2hex(random_bytes(32));
$_SESSION["csrf_token"] = $csrfToken;
$jenisRows = $koneksi->query("SELECT * FROM jenis_kendaraan ORDER BY nama_jenis")->fetch_all(MYSQLI_ASSOC);
$kendaraanRows = $koneksi
    ->query(
        "SELECT id_kendaraan, plat_nomor, jenis_kendaraan, COALESCE(warna, '') AS warna FROM kendaraan ORDER BY plat_nomor",
    )
    ->fetch_all(MYSQLI_ASSOC);
$areaRows = $koneksi->query("SELECT * FROM area_parkir ORDER BY nama_area")->fetch_all(MYSQLI_ASSOC);
$views = [];
foreach (["form_kendaraan.php", "form_checkin.php", "table_transaksi.php"] as $file) {
    ob_start();
    require __DIR__ . "/" . $file;
    $views[$file] = ob_get_clean();
}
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
        <a class="admin-brand" href="dashboard.php#kendaraan">
            <span class="admin-brand-mark">P</span>
            <span>Sistem Parkir<small>Panel Petugas</small></span>
        </a>
        <nav class="admin-menu">
            <a class="admin-menu-link active" href="#transaksi">Transaksi Parkir</a>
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

        <?php if (isset($_GET["pesan"])): ?>
            <p class="notice">
                <?= match ($_GET["pesan"]) {
                    "checkin" => "Check-in berhasil.",
                    "checkout" => "Check-out berhasil.",
                    "aktif" => "Kendaraan masih memiliki transaksi aktif.",
                    "tarif" => "Tarif untuk jenis kendaraan ini belum tersedia.",
                    "kendaraan" => "Kendaraan berhasil didaftarkan.",
                    "kendaraan_hapus" => "Kendaraan beserta riwayat transaksinya berhasil dihapus.",
                    "duplikat" => "Plat nomor kendaraan sudah terdaftar.",
                    "transaksi_edit" => "Transaksi berhasil diperbarui.",
                    "gagal_edit" => "Perubahan transaksi gagal. Periksa data, status, dan kapasitas area.",
                    default
                        => "Data tidak valid. Periksa kembali input dan kapasitas area.",
                } ?>
            </p>
        <?php endif; ?>

        <?= $views["form_kendaraan.php"] ?>
        <?= $views["form_checkin.php"] ?>
        <?= $views["table_transaksi.php"] ?>
    </main>
</div>
</body>
</html>
