<?php
$parseDate = static function ($value, $fallback) {
    if (!is_string($value)) {
        return $fallback;
    }
    $date = DateTimeImmutable::createFromFormat("!Y-m-d", $value);
    return $date && $date->format("Y-m-d") === $value ? $value : $fallback;
};
$tanggalAkhir = $parseDate($_GET["tanggal_akhir"] ?? "", date("Y-m-d"));
$tanggalAwal = $parseDate($_GET["tanggal_awal"] ?? "", date("Y-m-01"));
$dateRangeInvalid = $tanggalAwal > $tanggalAkhir;
$rows = [];
if (!$dateRangeInvalid) {
    $query = $koneksi->prepare(
        "SELECT tr.*, k.plat_nomor, a.nama_area, u.nama_lengkap FROM transaksi tr JOIN kendaraan k ON k.id_kendaraan=tr.id_kendaraan JOIN area_parkir a ON a.id_area=tr.id_area JOIN user u ON u.id_user=tr.id_user WHERE tr.waktu_masuk >= ? AND tr.waktu_masuk < DATE_ADD(?, INTERVAL 1 DAY) ORDER BY tr.waktu_masuk DESC",
    );
    $query->bind_param("ss", $tanggalAwal, $tanggalAkhir);
    $query->execute();
    $rows = $query->get_result()->fetch_all(MYSQLI_ASSOC);
}
$totalTransaksi = count($rows);
$totalPendapatan = 0;
foreach ($rows as $row) {
    if ($row["status"] === "keluar") {
        $totalPendapatan += (float) $row["biaya_total"];
    }
}
?>
 <?php if ($dateRangeInvalid): ?><p class="notice">Tanggal awal harus sama dengan atau sebelum tanggal akhir.</p><?php endif; ?>
 <section class="admin-overview">
     <article class="admin-overview-card">
         <span class="admin-overview-icon">T</span>
         <span class="admin-overview-title"><?= $totalTransaksi ?> transaksi</span>
         <span class="admin-overview-description">Pada periode terpilih</span>
     </article>
     <article class="admin-overview-card">
         <span class="admin-overview-icon">Rp</span>
         <span class="admin-overview-title">
             Rp <?= number_format($totalPendapatan, 0, ",", ".") ?>
         </span>
         <span class="admin-overview-description">Total pendapatan selesai</span>
     </article>
 </section>

 <section class="admin-data-section">
     <div class="admin-section-heading">
         <h2>Data Transaksi</h2>
     </div>
     <div class="table-wrap">
         <table>
             <thead>
                 <tr>
                     <th>Plat</th>
                     <th>Area</th>
                     <th>Petugas</th>
                     <th>Masuk</th>
                     <th>Keluar</th>
                     <th>Durasi</th>
                     <th>Biaya</th>
                     <th>Status</th>
                 </tr>
             </thead>
             <tbody>
                 <?php foreach ($rows as $row): ?>
                     <tr>
                         <td><?= htmlspecialchars($row["plat_nomor"]) ?></td>
                         <td><?= htmlspecialchars($row["nama_area"]) ?></td>
                         <td><?= htmlspecialchars($row["nama_lengkap"]) ?></td>
                         <td><?= date("d-m-Y H:i", strtotime($row["waktu_masuk"])) ?></td>
                         <td><?= $row["waktu_keluar"] ? date("d-m-Y H:i", strtotime($row["waktu_keluar"])) : "-" ?></td>
                         <td><?= $row["durasi_jam"] ? (int) $row["durasi_jam"] . " jam" : "-" ?></td>
                         <td>Rp <?= number_format((float) $row["biaya_total"], 0, ",", ".") ?></td>
                         <td><?= htmlspecialchars(ucfirst($row["status"])) ?></td>
                     </tr>
                 <?php endforeach; ?>
             </tbody>
         </table>
     </div>
 </section>
