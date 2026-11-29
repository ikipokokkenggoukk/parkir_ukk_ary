<?php
if (
    ($_SERVER["REQUEST_METHOD"] ?? "") === "POST" &&
    ($_POST["aksi"] ?? "") === "user_hapus"
) {
    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Permintaan tidak valid.");
    }
    $id = (int) ($_POST["id"] ?? 0);
    if ($id > 0 && $id !== (int) $_SESSION["user_id"]) {
        $check = $koneksi->prepare(
            "SELECT (SELECT COUNT(*) FROM transaksi WHERE id_user=?) + (SELECT COUNT(*) FROM log_aktivitas WHERE id_user=?) + (SELECT COUNT(*) FROM kendaraan WHERE id_user=?) AS total",
        );
        $check->bind_param("iii", $id, $id, $id);
        $check->execute();
        if ((int) $check->get_result()->fetch_assoc()["total"] === 0) {
            $stmt = $koneksi->prepare("DELETE FROM user WHERE id_user=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
        }
    }
    header("Location: dashboard.php?view=table_user&pesan=tersimpan");
    exit();
}
$rows = $koneksi
    ->query(
        "SELECT id_user,nama_lengkap,username,role,status_aktif FROM user ORDER BY nama_lengkap",
    )
    ->fetch_all(MYSQLI_ASSOC);
?>
<div class="table-wrap"><table><thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php foreach (
    $rows
    as $row
): ?><tr><td><?= htmlspecialchars(
    $row["nama_lengkap"],
) ?></td><td><?= htmlspecialchars(
    $row["username"],
) ?></td><td><?= htmlspecialchars($row["role"]) ?></td><td><?= $row[
    "status_aktif"
]
    ? "Aktif"
    : "Nonaktif" ?></td><td><a class="table-edit" href="dashboard.php?view=form_user&id=<?= (int) $row["id_user"] ?>">Edit</a> <?php if (
    (int) $row["id_user"] !== (int) $_SESSION["user_id"]
): ?><form method="post" action="dashboard.php?view=table_user" onsubmit="return confirm('Hapus user?')"><input type="hidden" name="aksi" value="user_hapus"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
    $_SESSION["csrf_token"],
) ?>"><input type="hidden" name="id" value="<?= (int) $row[
    "id_user"
] ?>"><button class="table-delete" type="submit">Hapus</button></form><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div>
