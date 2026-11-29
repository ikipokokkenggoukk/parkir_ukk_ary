<?php
$editId = (int) ($_GET["id"] ?? 0);
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && ($_POST["aksi"] ?? "") === "jenis_simpan") {
    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) { http_response_code(403); exit("Permintaan tidak valid."); }
    $id = (int) ($_POST["id_jenis_kendaraan"] ?? 0);
    $nama = trim($_POST["nama_jenis"] ?? "");
    if ($nama === "") { header("Location: dashboard.php?view=form_jenis&pesan=gagal"); exit(); }
    if ($id > 0) {
        $koneksi->begin_transaction();
        $stmt = $koneksi->prepare("SELECT nama_jenis FROM jenis_kendaraan WHERE id_jenis_kendaraan=? FOR UPDATE");
        $stmt->bind_param("i", $id); $stmt->execute(); $jenisLama = $stmt->get_result()->fetch_assoc();
        if (!$jenisLama) { $koneksi->rollback(); header("Location: dashboard.php?view=form_jenis&pesan=gagal"); exit(); }
        $stmt = $koneksi->prepare("UPDATE jenis_kendaraan SET nama_jenis=? WHERE id_jenis_kendaraan=?"); $stmt->bind_param("si", $nama, $id); $stmt->execute();
        $stmt = $koneksi->prepare("UPDATE kendaraan SET jenis_kendaraan=? WHERE jenis_kendaraan=?"); $stmt->bind_param("ss", $nama, $jenisLama["nama_jenis"]); $stmt->execute();
        $koneksi->commit();
    } else { $stmt = $koneksi->prepare("INSERT INTO jenis_kendaraan (nama_jenis) VALUES (?)"); $stmt->bind_param("s", $nama); $stmt->execute(); }
    header("Location: dashboard.php?view=form_jenis&pesan=tersimpan"); exit();
}
$jenis = null;
if ($editId > 0) { $stmt = $koneksi->prepare("SELECT * FROM jenis_kendaraan WHERE id_jenis_kendaraan=?"); $stmt->bind_param("i", $editId); $stmt->execute(); $jenis = $stmt->get_result()->fetch_assoc(); }
?>
<section id="jenis" class="admin-data-section"><div class="admin-section-heading"><h2><?= $jenis ? "Edit Jenis Kendaraan" : "Tambah Jenis Kendaraan" ?></h2></div>
<form class="crud-form" method="post" action="dashboard.php?view=form_jenis"><input type="hidden" name="aksi" value="jenis_simpan"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"><input type="hidden" name="id_jenis_kendaraan" value="<?= (int) ($jenis["id_jenis_kendaraan"] ?? 0) ?>"><input name="nama_jenis" placeholder="Nama jenis" value="<?= htmlspecialchars($jenis["nama_jenis"] ?? "") ?>" required><button class="btn-submit" type="submit"><?= $jenis ? "Simpan Perubahan" : "Tambah Jenis" ?></button><?php if ($jenis): ?><a href="dashboard.php?view=form_jenis">Batal</a><?php endif; ?></form></section>
