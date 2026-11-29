<?php
if (
    ($_SERVER["REQUEST_METHOD"] ?? "") === "POST" &&
    ($_POST["aksi"] ?? "") === "checkout"
) {
    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Permintaan tidak valid.");
    }
    $id = (int) ($_POST["id_parkir"] ?? 0);
    $stmt = $koneksi->prepare(
        'SELECT tr.waktu_masuk, k.plat_nomor, t.tarif_per_jam FROM transaksi tr JOIN kendaraan k ON k.id_kendaraan=tr.id_kendaraan JOIN tarif t ON t.id_tarif=tr.id_tarif WHERE tr.id_parkir=? AND tr.status="masuk"',
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $transaksi = $stmt->get_result()->fetch_assoc();
    if ($transaksi) {
        $stmt = $koneksi->prepare(
            "SELECT GREATEST(1, CEIL(TIMESTAMPDIFF(SECOND, ?, NOW()) / 3600)) AS jam",
        );
        $stmt->bind_param("s", $transaksi["waktu_masuk"]);
        $stmt->execute();
        $durasi = (int) $stmt->get_result()->fetch_assoc()["jam"];
        $biaya = $durasi * (float) $transaksi["tarif_per_jam"];
        $stmt = $koneksi->prepare(
            'UPDATE transaksi SET waktu_keluar=NOW(), durasi_jam=?, biaya_total=?, status="keluar" WHERE id_parkir=? AND status="masuk"',
        );
        $stmt->bind_param("idi", $durasi, $biaya, $id);
        $stmt->execute();
        if ($stmt->affected_rows) {
            $petugasId = (int) $_SESSION["user_id"];
            $pesan = "Check-out kendaraan " . $transaksi["plat_nomor"];
            $stmt = $koneksi->prepare(
                "INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())",
            );
            $stmt->bind_param("is", $petugasId, $pesan);
            $stmt->execute();
        }
    }
    header("Location: dashboard.php?pesan=checkout#transaksi");
    exit();
}

$rows = $koneksi
    ->query(
        "SELECT tr.*, k.plat_nomor, k.jenis_kendaraan, a.nama_area FROM transaksi tr JOIN kendaraan k ON k.id_kendaraan=tr.id_kendaraan JOIN area_parkir a ON a.id_area=tr.id_area ORDER BY tr.waktu_masuk DESC LIMIT 100",
    )
    ->fetch_all(MYSQLI_ASSOC);
?>
<section id="transaksi" class="admin-data-section">
    <div class="admin-section-heading"><h2>Data Transaksi Parkir</h2></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Plat</th><th>Jenis</th><th>Area</th><th>Masuk</th><th>Keluar</th><th>Durasi</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row["plat_nomor"]) ?></td>
                        <td><?= htmlspecialchars($row["jenis_kendaraan"]) ?></td>
                        <td><?= htmlspecialchars($row["nama_area"]) ?></td>
                        <td><?= date("d-m-Y H:i", strtotime($row["waktu_masuk"])) ?></td>
                        <td><?= $row["waktu_keluar"] ? date("d-m-Y H:i", strtotime($row["waktu_keluar"])) : "-" ?></td>
                        <td><?= $row["durasi_jam"] ? (int) $row["durasi_jam"] . " jam" : "-" ?></td>
                        <td>Rp <?= number_format((float) $row["biaya_total"], 0, ",", ".") ?></td>
                        <td><?= htmlspecialchars(ucfirst($row["status"])) ?></td>
                        <td class="transaction-actions">
                            <?php if ($row["status"] === "masuk"): ?>
                                <a class="table-edit" href="dashboard.php?edit_transaksi=<?= (int) $row["id_parkir"] ?>#checkin">Edit</a>
                                <form method="post" action="dashboard.php#transaksi" onsubmit="return confirm('Proses check-out kendaraan ini?')">
                                    <input type="hidden" name="aksi" value="checkout">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
                                    <input type="hidden" name="id_parkir" value="<?= (int) $row["id_parkir"] ?>">
                                    <button class="btn-submit small-btn" type="submit">Check-out</button>
                                </form>
                            <?php else: ?>
                                <a class="table-edit" href="struk.php?id=<?= (int) $row["id_parkir"] ?>" target="_blank" rel="noopener">Cetak Struk</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$rows): ?><tr><td colspan="9">Belum ada transaksi.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
