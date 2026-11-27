<section id="tarif" class="admin-data-section">
    <div class="admin-section-heading">
        <h2>Tarif Parkir</h2>
    </div>

    <form class="crud-form" method="post" action="action.php">
        <input type="hidden" name="aksi" value="tarif_tambah">
        <select name="id_jenis_kendaraan" required>
            <option value="">Jenis kendaraan</option>
            <?php foreach ($jenisRows as $row): ?>
                <option value="<?= $row['id_jenis_kendaraan'] ?>">
                    <?= htmlspecialchars($row['nama_jenis']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="tarif_per_jam" min="0" step="100" placeholder="Tarif per jam" required>
        <button class="btn-submit" type="submit">Tambah</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Jenis</th>
                    <th>Tarif/Jam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tarifRows as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                        <td>Rp <?= number_format($row['tarif_per_jam'], 0, ',', '.') ?></td>
                        <td>
                            <a class="table-delete"
                               href="action.php?hapus=tarif&id=<?= $row['id_tarif'] ?>"
                               onclick="return confirm('Hapus data?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
