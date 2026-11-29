<?php
$editId = (int) ($_GET["id"] ?? 0);
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && ($_POST["aksi"] ?? "") === "user_simpan") {
    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) { http_response_code(403); exit("Permintaan tidak valid."); }
    $id = (int) ($_POST["id_user"] ?? 0);
    $nama = trim($_POST["nama_lengkap"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = (string) ($_POST["password"] ?? "");
    $role = $_POST["role"] ?? "";
    $aktif = (int) ($_POST["status_aktif"] ?? 1);
    if ($nama === "" || $username === "" || !in_array($role, ["admin", "petugas", "owner"], true) || !in_array($aktif, [0, 1], true) || ($id === 0 && $password === "")) { header("Location: dashboard.php?view=form_user&pesan=gagal"); exit(); }
    try {
        if ($id > 0 && $password !== "") {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $koneksi->prepare("UPDATE user SET nama_lengkap=?, username=?, password=?, role=?, status_aktif=? WHERE id_user=?");
            $stmt->bind_param("ssssii", $nama, $username, $hash, $role, $aktif, $id);
        } elseif ($id > 0) {
            $stmt = $koneksi->prepare("UPDATE user SET nama_lengkap=?, username=?, role=?, status_aktif=? WHERE id_user=?");
            $stmt->bind_param("sssii", $nama, $username, $role, $aktif, $id);
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $koneksi->prepare("INSERT INTO user (nama_lengkap, username, password, role, status_aktif) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssi", $nama, $username, $hash, $role, $aktif);
        }
        $stmt->execute();
    } catch (mysqli_sql_exception $exception) {
        header("Location: dashboard.php?view=form_user&pesan=gagal"); exit();
    }
    header("Location: dashboard.php?view=form_user&pesan=tersimpan"); exit();
}
$user = null;
if ($editId > 0) { $stmt = $koneksi->prepare("SELECT id_user,nama_lengkap,username,role,status_aktif FROM user WHERE id_user=?"); $stmt->bind_param("i", $editId); $stmt->execute(); $user = $stmt->get_result()->fetch_assoc(); }
?>
<section id="user" class="admin-data-section"><div class="admin-section-heading"><h2><?= $user ? "Edit User" : "Tambah User" ?></h2></div><form class="crud-form" method="post" action="dashboard.php?view=form_user"><input type="hidden" name="aksi" value="user_simpan"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"><input type="hidden" name="id_user" value="<?= (int) ($user["id_user"] ?? 0) ?>"><input name="nama_lengkap" placeholder="Nama lengkap" value="<?= htmlspecialchars($user["nama_lengkap"] ?? "") ?>" required><input name="username" placeholder="Username" value="<?= htmlspecialchars($user["username"] ?? "") ?>" required><input type="password" name="password" placeholder="<?= $user ? "Password baru (kosongkan jika tidak diganti)" : "Password" ?>" <?= $user ? "" : "required" ?>><select name="role" required><?php foreach (["admin" => "Admin", "petugas" => "Petugas", "owner" => "Owner"] as $value => $label): ?><option value="<?= $value ?>" <?= ($user["role"] ?? "admin") === $value ? "selected" : "" ?>><?= $label ?></option><?php endforeach; ?></select><select name="status_aktif" required><option value="1" <?= (int) ($user["status_aktif"] ?? 1) === 1 ? "selected" : "" ?>>Aktif</option><option value="0" <?= isset($user["status_aktif"]) && (int) $user["status_aktif"] === 0 ? "selected" : "" ?>>Nonaktif</option></select><button class="btn-submit" type="submit"><?= $user ? "Simpan Perubahan" : "Tambah User" ?></button><?php if ($user): ?><a href="dashboard.php?view=form_user">Batal</a><?php endif; ?></form></section>
