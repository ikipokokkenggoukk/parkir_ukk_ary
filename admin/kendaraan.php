<section id="kendaraan" class="admin-data-section">
    <div class="admin-section-heading">
        <h2>Kendaraan</h2>
    </div>

    <form class="crud-form" method="post" action="action.php">
        <input type="hidden" name="aksi" value="kendaraan_tambah">
        <input name="plat_nomor" placeholder="Plat nomor" required>
        <input name="jenis_kendaraan" placeholder="Jenis kendaraan" required>
        <input name="warna" placeholder="Warna">
        <input name="pemilik" placeholder="Pemilik" required>
        <button class="btn-submit" type="submit">Tambah</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Plat</th><th>Jenis</th><th>Warna</th><th>Pemilik</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($kendaraanRows as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['plat_nomor']) ?></td>
                        <td><?= htmlspecialchars($row['jenis_kendaraan']) ?></td>
                        <td><?= htmlspecialchars($row['warna']) ?></td>
                        <td><?= htmlspecialchars($row['pemilik']) ?></td>
                        <td>
                            <a class="table-delete"
                               href="action.php?hapus=kendaraan&id=<?= $row['id_kendaraan'] ?>"
                               onclick="return confirm('Hapus data?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
