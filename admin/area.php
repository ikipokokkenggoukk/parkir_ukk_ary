<section id="area" class="admin-data-section">
    <div class="admin-section-heading">
        <h2>Area Parkir</h2>
    </div>

    <form class="crud-form" method="post" action="action.php">
        <input type="hidden" name="aksi" value="area_tambah">
        <input name="nama_area" placeholder="Nama area" required>
        <input type="number" name="kapasitas" min="1" placeholder="Kapasitas" required>
        <button class="btn-submit" type="submit">Tambah</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Nama Area</th><th>Kapasitas</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($areaRows as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama_area']) ?></td>
                        <td><?= $row['kapasitas'] ?></td>
                        <td>
                            <a class="table-delete"
                               href="action.php?hapus=area&id=<?= $row['id_area'] ?>"
                               onclick="return confirm('Hapus data?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
