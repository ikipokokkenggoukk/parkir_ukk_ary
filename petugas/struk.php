<?php
session_start();
if (!isset($_SESSION["user_id"], $_SESSION["role"]) || $_SESSION["role"] !== "petugas") {
    header("Location: ../form_login.php");
    exit();
}
require_once __DIR__ . "/../database/koneksi.php";
$id = (int) ($_GET["id"] ?? 0);
$stmt = $koneksi->prepare(
    'SELECT tr.id_parkir, tr.waktu_masuk, tr.waktu_keluar, tr.durasi_jam, tr.biaya_total, tr.status, k.plat_nomor, k.jenis_kendaraan, a.nama_area, u.nama_lengkap FROM transaksi tr JOIN kendaraan k ON k.id_kendaraan=tr.id_kendaraan JOIN area_parkir a ON a.id_area=tr.id_area JOIN user u ON u.id_user=tr.id_user WHERE tr.id_parkir=? AND tr.status="keluar"',
);
$stmt->bind_param("i", $id);
$stmt->execute();
$struk = $stmt->get_result()->fetch_assoc();
if (!$struk) {
    http_response_code(404);
    exit("Struk transaksi tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Parkir #<?= (int) $struk["id_parkir"] ?></title>
    <style>
        body { max-width: 420px; margin: 32px auto; padding: 20px; color: #111; font: 14px/1.5 Arial, sans-serif; }
        h1, p { text-align: center; }
        h1 { margin-bottom: 0; font-size: 20px; }
        .muted { margin-top: 2px; color: #555; }
        dl { display: grid; grid-template-columns: 1fr auto; gap: 8px 12px; margin: 24px 0; }
        dt, dd { margin: 0; }
        dd { text-align: right; }
        .total { padding-top: 12px; border-top: 1px dashed #555; font-weight: bold; }
        button { width: 100%; padding: 10px; border: 0; background: #172033; color: white; cursor: pointer; }
        @media print { body { margin: 0 auto; padding: 0; } .print-button { display: none; } }
    </style>
</head>
<body>
    <h1>BUKTI PEMBAYARAN PARKIR</h1>
    <p class="muted">Nomor transaksi #<?= (int) $struk["id_parkir"] ?></p>
    <dl>
        <dt>Plat nomor</dt><dd><?= htmlspecialchars($struk["plat_nomor"]) ?></dd>
        <dt>Jenis kendaraan</dt><dd><?= htmlspecialchars($struk["jenis_kendaraan"]) ?></dd>
        <dt>Area</dt><dd><?= htmlspecialchars($struk["nama_area"]) ?></dd>
        <dt>Waktu masuk</dt><dd><?= date("d-m-Y H:i", strtotime($struk["waktu_masuk"])) ?></dd>
        <dt>Waktu keluar</dt><dd><?= date("d-m-Y H:i", strtotime($struk["waktu_keluar"])) ?></dd>
        <dt>Durasi</dt><dd><?= (int) $struk["durasi_jam"] ?> jam</dd>
        <dt>Petugas</dt><dd><?= htmlspecialchars($struk["nama_lengkap"]) ?></dd>
        <dt class="total">Total</dt><dd class="total">Rp <?= number_format((float) $struk["biaya_total"], 0, ",", ".") ?></dd>
    </dl>
    <p>Terima kasih telah menggunakan layanan parkir.</p>
    <button class="print-button" type="button" onclick="window.print()">Cetak</button>
</body>
</html>
