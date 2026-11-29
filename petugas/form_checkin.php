<?php
if (
    ($_SERVER["REQUEST_METHOD"] ?? "") === "POST" &&
    ($_POST["aksi"] ?? "") === "transaksi_update"
) {
    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Permintaan tidak valid.");
    }
    $idParkir = (int) ($_POST["id_parkir"] ?? 0);
    $idKendaraan = (int) ($_POST["id_kendaraan"] ?? 0);
    $idArea = (int) ($_POST["id_area"] ?? 0);
    try {
        $koneksi->begin_transaction();
        $stmt = $koneksi->prepare('SELECT id_parkir FROM transaksi WHERE id_parkir=? AND status="masuk" FOR UPDATE');
        $stmt->bind_param("i", $idParkir);
        $stmt->execute();
        if (!$stmt->get_result()->fetch_assoc()) {
            $koneksi->rollback();
            header("Location: dashboard.php?pesan=gagal_edit#transaksi");
            exit();
        }
        $stmt = $koneksi->prepare("SELECT kapasitas FROM area_parkir WHERE id_area=? FOR UPDATE");
        $stmt->bind_param("i", $idArea);
        $stmt->execute();
        $area = $stmt->get_result()->fetch_assoc();
        $stmt = $koneksi->prepare('SELECT COUNT(*) AS total FROM transaksi WHERE id_area=? AND status="masuk" AND id_parkir<>?');
        $stmt->bind_param("ii", $idArea, $idParkir);
        $stmt->execute();
        $terisi = (int) $stmt->get_result()->fetch_assoc()["total"];
        $stmt = $koneksi->prepare("SELECT plat_nomor, jenis_kendaraan FROM kendaraan WHERE id_kendaraan=? FOR UPDATE");
        $stmt->bind_param("i", $idKendaraan);
        $stmt->execute();
        $kendaraanEdit = $stmt->get_result()->fetch_assoc();
        $stmt = $koneksi->prepare('SELECT id_parkir FROM transaksi WHERE id_kendaraan=? AND status="masuk" AND id_parkir<>? LIMIT 1');
        $stmt->bind_param("ii", $idKendaraan, $idParkir);
        $stmt->execute();
        $kendaraanDipakai = $stmt->get_result()->fetch_assoc();
        if (!$area || !$kendaraanEdit || $terisi >= (int) $area["kapasitas"] || $kendaraanDipakai) {
            $koneksi->rollback();
            header("Location: dashboard.php?pesan=gagal_edit#checkin");
            exit();
        }
        $stmt = $koneksi->prepare("SELECT t.id_tarif FROM tarif t JOIN jenis_kendaraan j ON j.id_jenis_kendaraan=t.id_jenis_kendaraan WHERE j.nama_jenis=? ORDER BY t.id_tarif DESC LIMIT 1");
        $stmt->bind_param("s", $kendaraanEdit["jenis_kendaraan"]);
        $stmt->execute();
        $tarifEdit = $stmt->get_result()->fetch_assoc();
        if (!$tarifEdit) {
            $koneksi->rollback();
            header("Location: dashboard.php?pesan=tarif#checkin");
            exit();
        }
        $idTarif = (int) $tarifEdit["id_tarif"];
        $stmt = $koneksi->prepare('UPDATE transaksi SET id_kendaraan=?, id_area=?, id_tarif=? WHERE id_parkir=? AND status="masuk"');
        $stmt->bind_param("iiii", $idKendaraan, $idArea, $idTarif, $idParkir);
        $stmt->execute();
        $petugasId = (int) $_SESSION["user_id"];
        $pesan = "Mengubah transaksi kendaraan " . $kendaraanEdit["plat_nomor"];
        $log = $koneksi->prepare("INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())");
        $log->bind_param("is", $petugasId, $pesan);
        $log->execute();
        $koneksi->commit();
        header("Location: dashboard.php?pesan=transaksi_edit#transaksi");
        exit();
    } catch (Throwable $exception) {
        $koneksi->rollback();
        error_log("Perubahan transaksi gagal: " . $exception->getMessage());
        header("Location: dashboard.php?pesan=gagal_edit#checkin");
        exit();
    }
}

if (
    ($_SERVER["REQUEST_METHOD"] ?? "") === "POST" &&
    ($_POST["aksi"] ?? "") === "checkin"
) {
    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Permintaan tidak valid.");
    }
    $idKendaraan = (int) ($_POST["id_kendaraan"] ?? 0);
    $idArea = (int) ($_POST["id_area"] ?? 0);
    if ($idKendaraan < 1 || $idArea < 1) {
        header("Location: dashboard.php?pesan=gagal#checkin");
        exit();
    }

    try {
        $koneksi->begin_transaction();
        $stmt = $koneksi->prepare("SELECT kapasitas FROM area_parkir WHERE id_area=? FOR UPDATE");
        $stmt->bind_param("i", $idArea);
        $stmt->execute();
        $area = $stmt->get_result()->fetch_assoc();
        $stmt = $koneksi->prepare('SELECT COUNT(*) AS total FROM transaksi WHERE id_area=? AND status="masuk"');
        $stmt->bind_param("i", $idArea);
        $stmt->execute();
        $terisi = (int) $stmt->get_result()->fetch_assoc()["total"];
        $stmt = $koneksi->prepare("SELECT plat_nomor, jenis_kendaraan FROM kendaraan WHERE id_kendaraan=? FOR UPDATE");
        $stmt->bind_param("i", $idKendaraan);
        $stmt->execute();
        $kendaraan = $stmt->get_result()->fetch_assoc();
        if (!$area || !$kendaraan || $terisi >= (int) $area["kapasitas"]) {
            $koneksi->rollback();
            header("Location: dashboard.php?pesan=gagal#checkin");
            exit();
        }

        $stmt = $koneksi->prepare('SELECT id_parkir FROM transaksi WHERE id_kendaraan=? AND status="masuk" LIMIT 1');
        $stmt->bind_param("i", $idKendaraan);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            $koneksi->rollback();
            header("Location: dashboard.php?pesan=aktif#checkin");
            exit();
        }

        $stmt = $koneksi->prepare("SELECT t.id_tarif FROM tarif t JOIN jenis_kendaraan j ON j.id_jenis_kendaraan=t.id_jenis_kendaraan WHERE j.nama_jenis=? ORDER BY t.id_tarif DESC LIMIT 1");
        $stmt->bind_param("s", $kendaraan["jenis_kendaraan"]);
        $stmt->execute();
        $tarif = $stmt->get_result()->fetch_assoc();
        if (!$tarif) {
            $koneksi->rollback();
            header("Location: dashboard.php?pesan=tarif#checkin");
            exit();
        }

        $idTarif = (int) $tarif["id_tarif"];
        $idPetugas = (int) $_SESSION["user_id"];
        $stmt = $koneksi->prepare('INSERT INTO transaksi (id_kendaraan, id_tarif, status, id_user, id_area) VALUES (?, ?, "masuk", ?, ?)');
        $stmt->bind_param("iiii", $idKendaraan, $idTarif, $idPetugas, $idArea);
        $stmt->execute();
        $pesan = "Check-in kendaraan " . $kendaraan["plat_nomor"];
        $log = $koneksi->prepare("INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())");
        $log->bind_param("is", $idPetugas, $pesan);
        $log->execute();
        $koneksi->commit();
        header("Location: dashboard.php?pesan=checkin#aktif");
        exit();
    } catch (Throwable $exception) {
        $koneksi->rollback();
        error_log("Check-in gagal: " . $exception->getMessage());
        header("Location: dashboard.php?pesan=gagal#checkin");
        exit();
    }
}
$editTransaksi = null;
$editId = (int) ($_GET["edit_transaksi"] ?? 0);
if ($editId > 0) {
    $stmt = $koneksi->prepare('SELECT id_parkir, id_kendaraan, id_area FROM transaksi WHERE id_parkir=? AND status="masuk"');
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $editTransaksi = $stmt->get_result()->fetch_assoc();
}
?>
<section id="checkin" class="admin-data-section">
    <div class="admin-section-heading"><h2><?= $editTransaksi ? "Edit Transaksi Aktif" : "Input Transaksi Parkir" ?></h2></div>
    <p>Pilih kendaraan terdaftar dan area parkir tujuan.</p>
    <form class="crud-form petugas-form" method="post" action="dashboard.php#checkin">
        <input type="hidden" name="aksi" value="<?= $editTransaksi ? "transaksi_update" : "checkin" ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
        <?php if ($editTransaksi): ?><input type="hidden" name="id_parkir" value="<?= (int) $editTransaksi["id_parkir"] ?>"><?php endif; ?>
        <select name="id_kendaraan" required>
            <option value="">Pilih kendaraan</option>
            <?php foreach ($kendaraanRows as $row): ?>
                <option value="<?= (int) $row["id_kendaraan"] ?>" <?= $editTransaksi && (int) $editTransaksi["id_kendaraan"] === (int) $row["id_kendaraan"] ? "selected" : "" ?>><?= htmlspecialchars($row["plat_nomor"] . " - " . $row["jenis_kendaraan"]) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="id_area" required>
            <option value="">Pilih area</option>
            <?php foreach ($areaRows as $row): ?>
                <option value="<?= (int) $row["id_area"] ?>" <?= $editTransaksi && (int) $editTransaksi["id_area"] === (int) $row["id_area"] ? "selected" : "" ?>><?= htmlspecialchars($row["nama_area"]) ?> (<?= (int) $row["kapasitas"] ?>)</option>
            <?php endforeach; ?>
        </select>
        <button class="btn-submit" type="submit"><?= $editTransaksi ? "Simpan Perubahan" : "Check In" ?></button>
        <?php if ($editTransaksi): ?><a href="dashboard.php#transaksi">Batal</a><?php endif; ?>
    </form>
</section>
