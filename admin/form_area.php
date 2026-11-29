<?php
$editId = (int) ($_GET["id"] ?? 0);
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && ($_POST["aksi"] ?? "") === "area_simpan") {
    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) { http_response_code(403); exit("Permintaan tidak valid."); }
    $id = (int) ($_POST["id_area"] ?? 0);
    $nama = trim($_POST["nama_area"] ?? "");
    $kapasitas = filter_var($_POST["kapasitas"] ?? null, FILTER_VALIDATE_INT);
    if ($nama === "" || $kapasitas === false || $kapasitas < 1) { header("Location: dashboard.php?view=form_area&pesan=gagal"); exit(); }
    if ($id > 0) {
        $check = $koneksi->prepare('SELECT COUNT(*) AS total FROM transaksi WHERE id_area=? AND status="masuk"');
        $check->bind_param("i", $id); $check->execute();
        if ($kapasitas < (int) $check->get_result()->fetch_assoc()["total"]) { header("Location: dashboard.php?view=form_area&pesan=gagal"); exit(); }
        $stmt = $koneksi->prepare("UPDATE area_parkir SET nama_area=?, kapasitas=? WHERE id_area=?");
        $stmt->bind_param("sii", $nama, $kapasitas, $id);
    } else {
        $stmt = $koneksi->prepare("INSERT INTO area_parkir (nama_area, kapasitas) VALUES (?, ?)");
        $stmt->bind_param("si", $nama, $kapasitas);
    }
    $stmt->execute();
    header("Location: dashboard.php?view=form_area&pesan=tersimpan"); exit();
}
$area = null;
if ($editId > 0) { $stmt = $koneksi->prepare("SELECT * FROM area_parkir WHERE id_area=?"); $stmt->bind_param("i", $editId); $stmt->execute(); $area = $stmt->get_result()->fetch_assoc(); }
?>
<section id="area" class="admin-data-section">
    <div class="admin-section-heading"><h2><?= $area ? "Edit Area Parkir" : "Tambah Area Parkir" ?></h2></div>
    <form class="crud-form" method="post" action="dashboard.php?view=form_area">
        <input type="hidden" name="aksi" value="area_simpan">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
        <input type="hidden" name="id_area" value="<?= (int) ($area["id_area"] ?? 0) ?>">
        <input name="nama_area" placeholder="Nama area" value="<?= htmlspecialchars($area["nama_area"] ?? "") ?>" required>
        <input type="number" name="kapasitas" min="1" placeholder="Kapasitas" value="<?= htmlspecialchars((string) ($area["kapasitas"] ?? "")) ?>" required>
        <button class="btn-submit" type="submit"><?= $area ? "Simpan Perubahan" : "Tambah Area" ?></button>
        <?php if ($area): ?><a href="dashboard.php?view=form_area">Batal</a><?php endif; ?>
    </form>
</section>
