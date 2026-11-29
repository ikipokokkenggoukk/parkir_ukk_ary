<?php
$editId = (int) ($_GET["edit_kendaraan"] ?? 0);

if (
    ($_SERVER["REQUEST_METHOD"] ?? "") === "POST" &&
    ($_POST["aksi"] ?? "") === "kendaraan_hapus"
) {
    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Permintaan tidak valid.");
    }

    $id = (int) ($_POST["id_kendaraan"] ?? 0);
    if ($id < 1) {
        header("Location: dashboard.php?pesan=gagal#kendaraan");
        exit();
    }

    try {
        $koneksi->begin_transaction();

        $check = $koneksi->prepare(
            "SELECT plat_nomor FROM kendaraan WHERE id_kendaraan=?",
        );
        $check->bind_param("i", $id);
        $check->execute();
        $kendaraanHapus = $check->get_result()->fetch_assoc();

        if (!$kendaraanHapus) {
            $koneksi->rollback();
            header("Location: dashboard.php?pesan=gagal#kendaraan");
            exit();
        }

        $plat = (string) $kendaraanHapus["plat_nomor"];

        $hapusTransaksi = $koneksi->prepare(
            "DELETE FROM transaksi WHERE id_kendaraan=?",
        );
        $hapusTransaksi->bind_param("i", $id);
        $hapusTransaksi->execute();

        $hapusKendaraan = $koneksi->prepare(
            "DELETE FROM kendaraan WHERE id_kendaraan=?",
        );
        $hapusKendaraan->bind_param("i", $id);
        $hapusKendaraan->execute();

        $pesan = "Menghapus kendaraan " . $plat . " beserta riwayat transaksi";
        $petugasId = (int) $_SESSION["user_id"];
        $log = $koneksi->prepare(
            "INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())",
        );
        $log->bind_param("is", $petugasId, $pesan);
        $log->execute();

        $koneksi->commit();
        header("Location: dashboard.php?pesan=kendaraan_hapus#kendaraan");
        exit();
    } catch (mysqli_sql_exception $exception) {
        $koneksi->rollback();
        error_log("Hapus kendaraan gagal: " . $exception->getMessage());
        header("Location: dashboard.php?pesan=gagal#kendaraan");
        exit();
    }
}

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && ($_POST["aksi"] ?? "") === "kendaraan_simpan") {
    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) { http_response_code(403); exit("Permintaan tidak valid."); }
    $id = (int) ($_POST["id_kendaraan"] ?? 0);
    $plat = strtoupper(trim($_POST["plat_nomor"] ?? ""));
    $idJenis = (int) ($_POST["id_jenis_kendaraan"] ?? 0);
    $warna = trim($_POST["warna"] ?? "");
    if ($plat === "" || strlen($plat) > 15 || $idJenis < 1 || strlen($warna) > 20) { header("Location: dashboard.php?pesan=gagal#kendaraan"); exit(); }
    $stmt = $koneksi->prepare("SELECT nama_jenis FROM jenis_kendaraan WHERE id_jenis_kendaraan=?");
    $stmt->bind_param("i", $idJenis); $stmt->execute(); $jenis = $stmt->get_result()->fetch_assoc();
    if (!$jenis) { header("Location: dashboard.php?pesan=gagal#kendaraan"); exit(); }
    try {
        $koneksi->begin_transaction();
        if ($id > 0) {
            $stmt = $koneksi->prepare("UPDATE kendaraan SET plat_nomor=?, jenis_kendaraan=?, warna=? WHERE id_kendaraan=?");
            $stmt->bind_param("sssi", $plat, $jenis["nama_jenis"], $warna, $id);
        } else {
            $petugasId = (int) $_SESSION["user_id"];
            $stmt = $koneksi->prepare("INSERT INTO kendaraan (plat_nomor, jenis_kendaraan, warna, id_user) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssi", $plat, $jenis["nama_jenis"], $warna, $petugasId);
        }
        $stmt->execute();
        $pesan = ($id > 0 ? "Mengubah" : "Mendaftarkan") . " kendaraan " . $plat;
        $petugasId = (int) $_SESSION["user_id"];
        $log = $koneksi->prepare("INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())");
        $log->bind_param("is", $petugasId, $pesan); $log->execute();
        $koneksi->commit();
        header("Location: dashboard.php?pesan=kendaraan#kendaraan"); exit();
    } catch (mysqli_sql_exception $exception) {
        $koneksi->rollback();
        error_log("Simpan kendaraan gagal: " . $exception->getMessage());
        $status = $exception->getCode() === 1062 ? "duplikat" : "gagal";
        header("Location: dashboard.php?pesan=" . $status . "#kendaraan"); exit();
    }
}
$kendaraan = null;
if ($editId > 0) {
    $stmt = $koneksi->prepare("SELECT id_kendaraan, plat_nomor, jenis_kendaraan, COALESCE(warna, '') AS warna FROM kendaraan WHERE id_kendaraan=?");
    $stmt->bind_param("i", $editId); $stmt->execute(); $kendaraan = $stmt->get_result()->fetch_assoc();
}
?>
<section id="kendaraan" class="admin-data-section">
    <div class="admin-section-heading"><h2><?= $kendaraan ? "Edit Kendaraan" : "Daftarkan Kendaraan" ?></h2></div>
    <p>Pilih jenis kendaraan dari daftar yang dikelola admin.</p>
    <form class="crud-form petugas-form" method="post" action="dashboard.php#kendaraan">
        <input type="hidden" name="aksi" value="kendaraan_simpan">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
        <input type="hidden" name="id_kendaraan" value="<?= (int) ($kendaraan["id_kendaraan"] ?? 0) ?>">
        <input name="plat_nomor" maxlength="15" placeholder="Plat nomor" value="<?= htmlspecialchars($kendaraan["plat_nomor"] ?? "") ?>" required>
        <select name="id_jenis_kendaraan" required>
            <option value="">Pilih jenis kendaraan</option>
            <?php foreach ($jenisRows as $row): ?>
                <option value="<?= (int) $row["id_jenis_kendaraan"] ?>" <?= $kendaraan && $kendaraan["jenis_kendaraan"] === $row["nama_jenis"] ? "selected" : "" ?>><?= htmlspecialchars($row["nama_jenis"]) ?></option>
            <?php endforeach; ?>
        </select>
        <input name="warna" maxlength="20" placeholder="Warna" value="<?= htmlspecialchars($kendaraan["warna"] ?? "") ?>">
        <button class="btn-submit" type="submit"><?= $kendaraan ? "Simpan Perubahan" : "Simpan Kendaraan" ?></button>
        <?php if ($kendaraan): ?><a href="dashboard.php#kendaraan">Batal</a><?php endif; ?>
    </form>
    <div class="table-wrap">
        <table><thead><tr><th>Plat</th><th>Jenis</th><th>Warna</th><th>Aksi</th></tr></thead><tbody>
            <?php foreach ($kendaraanRows as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row["plat_nomor"] ?? "") ?></td>
                    <td><?= htmlspecialchars($row["jenis_kendaraan"] ?? "") ?></td>
                    <td><?= htmlspecialchars($row["warna"] ?? "") ?></td>
                    <td class="transaction-actions">
                        <a class="table-edit" href="dashboard.php?edit_kendaraan=<?= (int) $row["id_kendaraan"] ?>#kendaraan">Edit</a>
                        <form method="post" action="dashboard.php#kendaraan" onsubmit="return confirm('Hapus kendaraan beserta seluruh riwayat transaksinya?')">
                            <input type="hidden" name="aksi" value="kendaraan_hapus">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
                            <input type="hidden" name="id_kendaraan" value="<?= (int) $row["id_kendaraan"] ?>">
                            <button class="table-delete" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$kendaraanRows): ?><tr><td colspan="4">Belum ada kendaraan.</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</section>
