<?php
if (
    ($_SERVER["REQUEST_METHOD"] ?? "") === "POST" &&
    ($_POST["aksi"] ?? "") === "jenis_hapus"
) {
    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Permintaan tidak valid.");
    }
    $id = (int) ($_POST["id"] ?? 0);
    $check = $koneksi->prepare(
        "SELECT COUNT(*) AS total FROM tarif WHERE id_jenis_kendaraan=?",
    );
    $check->bind_param("i", $id);
    $check->execute();
    if ((int) $check->get_result()->fetch_assoc()["total"] === 0) {
        $stmt = $koneksi->prepare(
            "DELETE FROM jenis_kendaraan WHERE id_jenis_kendaraan=?",
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    header("Location: dashboard.php?view=table_jenis&pesan=tersimpan");
    exit();
}
$rows = $koneksi
    ->query("SELECT * FROM jenis_kendaraan ORDER BY nama_jenis")
    ->fetch_all(MYSQLI_ASSOC);
?>
<div class="table-wrap"><table><thead><tr><th>Nama Jenis</th><th>Aksi</th></tr></thead><tbody><?php foreach (
    $rows
    as $row
): ?><tr><td><?= htmlspecialchars(
    $row["nama_jenis"],
) ?></td><td><a class="table-edit" href="dashboard.php?view=form_jenis&id=<?= (int) $row["id_jenis_kendaraan"] ?>">Edit</a> <form method="post" action="dashboard.php?view=table_jenis" onsubmit="return confirm('Hapus jenis ini?')"><input type="hidden" name="aksi" value="jenis_hapus"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
    $_SESSION["csrf_token"],
) ?>"><input type="hidden" name="id" value="<?= (int) $row[
    "id_jenis_kendaraan"
] ?>"><button class="table-delete" type="submit">Hapus</button></form></td></tr><?php endforeach; ?></tbody></table></div>
