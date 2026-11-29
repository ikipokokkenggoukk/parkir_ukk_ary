<?php
$parseDate = static function ($value, $fallback) {
    if (!is_string($value)) return $fallback;
    $date = DateTimeImmutable::createFromFormat("!Y-m-d", $value);
    return $date && $date->format("Y-m-d") === $value ? $value : $fallback;
};
$tanggalAwal = $parseDate($_GET["tanggal_awal"] ?? "", date("Y-m-01"));
$tanggalAkhir = $parseDate($_GET["tanggal_akhir"] ?? "", date("Y-m-d"));
?>
<section class="admin-data-section">
    <form class="crud-form" method="get" action="dashboard.php#laporan">
        <label>
            Tanggal awal
            <input type="date" name="tanggal_awal" value="<?= htmlspecialchars($tanggalAwal) ?>" max="<?= htmlspecialchars($tanggalAkhir) ?>" required>
        </label>
        <label>
            Tanggal akhir
            <input type="date" name="tanggal_akhir" value="<?= htmlspecialchars($tanggalAkhir) ?>" min="<?= htmlspecialchars($tanggalAwal) ?>" required>
        </label>
        <button class="btn-submit" type="submit">Tampilkan</button>
    </form>
</section>
