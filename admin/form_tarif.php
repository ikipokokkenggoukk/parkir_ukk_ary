<?php
$editId = (int) ($_GET["id"] ?? 0);
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && ($_POST["aksi"] ?? "") === "tarif_simpan") {
    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) { http_response_code(403); exit("Permintaan tidak valid."); }
    $id = (int) ($_POST["id_tarif"] ?? 0);
    $jenisId = (int) ($_POST["id_jenis_kendaraan"] ?? 0);
    $nilai = filter_var($_POST["tarif_per_jam"] ?? null, FILTER_VALIDATE_FLOAT);
    if ($jenisId < 1 || $nilai === false || $nilai < 0) { header("Location: dashboard.php?view=form_tarif&pesan=gagal"); exit(); }
    if ($id > 0) { $stmt = $koneksi->prepare("UPDATE tarif SET id_jenis_kendaraan=?, tarif_per_jam=? WHERE id_tarif=?"); $stmt->bind_param("idi", $jenisId, $nilai, $id); }
    else { $stmt = $koneksi->prepare("INSERT INTO tarif (id_jenis_kendaraan, tarif_per_jam) VALUES (?, ?)"); $stmt->bind_param("id", $jenisId, $nilai); }
    $stmt->execute();
    header("Location: dashboard.php?view=form_tarif&pesan=tersimpan"); exit();
}
$tarif = null;
if ($editId > 0) { $stmt = $koneksi->prepare("SELECT * FROM tarif WHERE id_tarif=?"); $stmt->bind_param("i", $editId); $stmt->execute(); $tarif = $stmt->get_result()->fetch_assoc(); }
?>
<section id="tarif" class="admin-data-section"><div class="admin-section-heading"><h2><?= $tarif ? "Edit Tarif Parkir" : "Tambah Tarif Parkir" ?></h2></div><form class="crud-form" method="post" action="dashboard.php?view=form_tarif"><input type="hidden" name="aksi" value="tarif_simpan"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"><input type="hidden" name="id_tarif" value="<?= (int) ($tarif["id_tarif"] ?? 0) ?>"><select name="id_jenis_kendaraan" required><option value="">Jenis kendaraan</option><?php foreach ($jenisRows as $row): ?><option value="<?= (int) $row["id_jenis_kendaraan"] ?>" <?= $tarif && (int) $tarif["id_jenis_kendaraan"] === (int) $row["id_jenis_kendaraan"] ? "selected" : "" ?>><?= htmlspecialchars($row["nama_jenis"]) ?></option><?php endforeach; ?></select><input type="number" name="tarif_per_jam" min="0" step="100" placeholder="Tarif per jam" value="<?= htmlspecialchars((string) ($tarif["tarif_per_jam"] ?? "")) ?>" required><button class="btn-submit" type="submit"><?= $tarif ? "Simpan Perubahan" : "Tambah Tarif" ?></button><?php if ($tarif): ?><a href="dashboard.php?view=form_tarif">Batal</a><?php endif; ?></form></section>
