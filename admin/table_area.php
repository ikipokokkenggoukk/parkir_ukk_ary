<?php
if (
    ($_SERVER["REQUEST_METHOD"] ?? "") === "POST" &&
    ($_POST["aksi"] ?? "") === "area_hapus"
) {
    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Permintaan tidak valid.");
    }
    $id = (int) ($_POST["id"] ?? 0);
    $check = $koneksi->prepare(
        "SELECT COUNT(*) AS total FROM transaksi WHERE id_area=?",
    );
    $check->bind_param("i", $id);
    $check->execute();
    if ((int) $check->get_result()->fetch_assoc()["total"] === 0) {
        $stmt = $koneksi->prepare("DELETE FROM area_parkir WHERE id_area=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    header("Location: dashboard.php?view=table_area&pesan=tersimpan");
    exit();
}
$rows = $koneksi
    ->query("SELECT * FROM area_parkir ORDER BY nama_area")
    ->fetch_all(MYSQLI_ASSOC);
?>
<section class="admin-data-section"><div class="admin-section-heading"><h2>Daftar Area Parkir</h2></div><div class="table-wrap"><table><thead><tr><th>Nama Area</th><th>Kapasitas</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?><tr>
    <td><?= htmlspecialchars($row["nama_area"]) ?></td><td><?= (int) $row[
    "kapasitas"
] ?></td><td>
        <a class="table-edit" href="dashboard.php?view=form_area&id=<?= (int) $row["id_area"] ?>">Edit</a>
        <form method="post" action="dashboard.php?view=table_area" onsubmit="return confirm('Hapus area ini?')">
            <input type="hidden" name="aksi" value="area_hapus"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
                $_SESSION["csrf_token"],
            ) ?>"><input type="hidden" name="id" value="<?= (int) $row[
    "id_area"
] ?>"><button class="table-delete" type="submit">Hapus</button>
        </form>
    </td>
</tr><?php endforeach; ?>
</tbody></table></div></section>
