<section id="checkin" class="admin-welcome">
    <div>
        <span class="admin-eyebrow">CHECK IN</span>
        <h2>Masukkan kendaraan baru</h2>
        <p>Isi plat nomor dan data kendaraan untuk mencatat kendaraan masuk.</p>
    </div>
    <span class="admin-welcome-mark">IN</span>
</section>

<section class="admin-data-section">
    <form class="crud-form petugas-form" method="post" action="action.php">
        <input type="hidden" name="aksi" value="checkin">
        <input name="plat_nomor" placeholder="Plat nomor" required>

        <select name="id_jenis_kendaraan" required>
            <option value="">Jenis kendaraan</option>
            <?php foreach ($jenisRows as $row): ?>
                <option value="<?= $row['id_jenis_kendaraan'] ?>">
                    <?= htmlspecialchars($row['nama_jenis']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input name="warna" placeholder="Warna">
        <input name="pemilik" placeholder="Pemilik">

        <select name="id_area" required>
            <option value="">Pilih area</option>
            <?php foreach ($areaRows as $row): ?>
                <option value="<?= $row['id_area'] ?>">
                    <?= htmlspecialchars($row['nama_area']) ?> (<?= $row['kapasitas'] ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <button class="btn-submit" type="submit">Check In</button>
    </form>
</section>
