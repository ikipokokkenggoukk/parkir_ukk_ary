<?php
if (
    ($_SERVER["REQUEST_METHOD"] ?? "") === "POST" &&
    ($_POST["aksi"] ?? "") === "tarif_hapus"
) {
    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Permintaan tidak valid.");
    }
    $id = (int) ($_POST["id"] ?? 0);
    $check = $koneksi->prepare(
        "SELECT COUNT(*) AS total FROM transaksi WHERE id_tarif=?",
    );
    $check->bind_param("i", $id);
    $check->execute();
    if ((int) $check->get_result()->fetch_assoc()["total"] === 0) {
        $stmt = $koneksi->prepare("DELETE FROM tarif WHERE id_tarif=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    header("Location: dashboard.php?view=table_tarif&pesan=tersimpan");
    exit();
}
$rows = $koneksi
    ->query(
        "SELECT t.*, j.nama_jenis FROM tarif t JOIN jenis_kendaraan j ON j.id_jenis_kendaraan=t.id_jenis_kendaraan ORDER BY t.id_tarif DESC",
    )
    ->fetch_all(MYSQLI_ASSOC);
?>
<div class="table-wrap"><table><thead><tr><th>Jenis</th><th>Tarif/Jam</th><th>Aksi</th></tr></thead><tbody><?php foreach (
    $rows
    as $row
): ?><tr><td><?= htmlspecialchars(
    $row["nama_jenis"],
) ?></td><td>Rp <?= number_format(
    (float) $row["tarif_per_jam"],
    0,
    ",",
    ".",
) ?></td><td><a class="table-edit" href="dashboard.php?view=form_tarif&id=<?= (int) $row["id_tarif"] ?>">Edit</a> <form method="post" action="dashboard.php?view=table_tarif" onsubmit="return confirm('Hapus tarif ini?')"><input type="hidden" name="aksi" value="tarif_hapus"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
    $_SESSION["csrf_token"],
) ?>"><input type="hidden" name="id" value="<?= (int) $row[
    "id_tarif"
] ?>"><button class="table-delete" type="submit">Hapus</button></form></td></tr><?php endforeach; ?></tbody></table></div>
