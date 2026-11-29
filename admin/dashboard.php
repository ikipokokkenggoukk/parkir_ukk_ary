<?php
session_start();

if (
    !isset($_SESSION["user_id"], $_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    header("Location: ../form_login.php");
    exit();
}

require_once __DIR__ . "/../database/koneksi.php";

$csrfToken = $_SESSION["csrf_token"] ?? bin2hex(random_bytes(32));
$_SESSION["csrf_token"] = $csrfToken;
$pages = [
    "form_jenis" => ["Jenis kendaraan - Form", "form_jenis.php"],
    "table_jenis" => ["Jenis kendaraan - Data", "table_jenis.php"],
    "form_tarif" => ["Tarif - Form", "form_tarif.php"],
    "table_tarif" => ["Tarif - Data", "table_tarif.php"],
    "form_area" => ["Area - Form", "form_area.php"],
    "table_area" => ["Area - Data", "table_area.php"],
    "table_kendaraan" => ["Kendaraan - Data", "table_kendaraan.php"],
    "form_user" => ["User - Form", "form_user.php"],
    "table_user" => ["User - Data", "table_user.php"],
    "table_log" => ["Log & Transaksi", "log.php"],
];
$view = $_GET["view"] ?? "home";
if (!isset($pages[$view]) && $view !== "home") $view = "home";
$pageTitle = $view === "home" ? "Dashboard Admin" : $pages[$view][0];
$viewHtml = "";
if ($view !== "home") {
    if ($view === "form_tarif") {
        $jenisRows = $koneksi->query("SELECT * FROM jenis_kendaraan ORDER BY nama_jenis")->fetch_all(MYSQLI_ASSOC);
    }
    if ($view === "table_log") {
        $logRows = $koneksi->query("SELECT l.*, u.nama_lengkap FROM log_aktivitas l JOIN user u ON u.id_user=l.id_user ORDER BY l.waktu_aktivitas DESC LIMIT 50")->fetch_all(MYSQLI_ASSOC);
        $transaksiRows = $koneksi->query("SELECT tr.*, k.plat_nomor, a.nama_area FROM transaksi tr JOIN kendaraan k ON k.id_kendaraan=tr.id_kendaraan JOIN area_parkir a ON a.id_area=tr.id_area ORDER BY tr.waktu_masuk DESC LIMIT 50")->fetch_all(MYSQLI_ASSOC);
    }
    ob_start();
    require __DIR__ . "/" . $pages[$view][1];
    $viewHtml = ob_get_clean();
}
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
        <a class="admin-brand" href="dashboard.php">
            <span class="admin-brand-mark">P</span>
            <span>Sistem Parkir<small>Panel Admin</small></span>
        </a>
        <nav class="admin-menu">
            <a class="admin-menu-link <?= $view === "home" ? "active" : "" ?>" href="dashboard.php">Dashboard</a>
            <?php foreach ($pages as $key => [$label, $file]): ?>
                <a class="admin-menu-link <?= $view === $key ? "active" : "" ?>" href="dashboard.php?view=<?= urlencode($key) ?>"><?= htmlspecialchars($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <a class="admin-back-link" href="../logout.php">Keluar</a>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <div>
                <span class="admin-eyebrow">AREA ADMINISTRATOR</span>
                <h1><?= htmlspecialchars($pageTitle) ?></h1>
            </div>
            <span class="admin-profile">A</span>
        </header>

        <?php if ($view === "home"): ?><section id="dashboard" class="admin-welcome">
            <div>
                <span class="admin-eyebrow">SISTEM PARKIR</span>
                <h2>Selamat datang, <?= htmlspecialchars(
                    $_SESSION["nama_lengkap"],
                ) ?></h2>
                <p>Kelola seluruh master data dan pantau aktivitas transaksi.</p>
            </div>
            <span class="admin-welcome-mark">P</span>
        </section><?php endif; ?>

        <?php if (isset($_GET["pesan"])): ?><p class="notice"><?= $_GET[
    "pesan"
] === "tersimpan"
    ? "Data berhasil diproses."
    : "Data tidak valid atau gagal diproses." ?></p><?php endif; ?>
        <?php if (str_starts_with($view, "table_") && $view !== "table_log"): ?>
            <section class="admin-data-section"><?= $viewHtml ?></section>
        <?php else: ?>
            <?= $viewHtml ?>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
