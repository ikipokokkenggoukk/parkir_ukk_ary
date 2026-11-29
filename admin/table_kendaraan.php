<?php
if (
    ($_SERVER["REQUEST_METHOD"] ?? "") === "POST" &&
    ($_POST["aksi"] ?? "") === "kendaraan_hapus"
) {
    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Permintaan tidak valid.");
    }
    $id = (int) ($_POST["id"] ?? 0);
    $check = $koneksi->prepare(
        "SELECT COUNT(*) AS total FROM transaksi WHERE id_kendaraan=?",
    );
    $check->bind_param("i", $id);
    $check->execute();
    if ((int) $check->get_result()->fetch_assoc()["total"] === 0) {
        $stmt = $koneksi->prepare("DELETE FROM kendaraan WHERE id_kendaraan=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    header("Location: dashboard.php?view=table_kendaraan&pesan=tersimpan");
    exit();
}
$rows = $koneksi
    ->query(
        "SELECT id_kendaraan, plat_nomor, jenis_kendaraan, COALESCE(warna, '') AS warna FROM kendaraan ORDER BY id_kendaraan DESC",
    )
    ->fetch_all(MYSQLI_ASSOC);
?>
<div class="table-wrap"><table><thead><tr><th>Plat</th><th>Jenis</th><th>Warna</th><th>Aksi</th></tr></thead><tbody><?php foreach (
    $rows
    as $row
): ?><tr><td><?= htmlspecialchars(
    $row["plat_nomor"],
) ?></td><td><?= htmlspecialchars(
    $row["jenis_kendaraan"],
) ?></td><td><?= htmlspecialchars(
    $row["warna"],
) ?></td><td><form method="post" action="dashboard.php?view=table_kendaraan" onsubmit="return confirm('Hapus kendaraan ini?')"><input type="hidden" name="aksi" value="kendaraan_hapus"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
    $_SESSION["csrf_token"],
) ?>"><input type="hidden" name="id" value="<?= (int) $row[
    "id_kendaraan"
] ?>"><button class="table-delete" type="submit">Hapus</button></form></td></tr><?php endforeach; ?></tbody></table></div>
