<section id="jenis" class="admin-data-section">
    <div class="admin-section-heading">
        <h2>Jenis Kendaraan</h2>
    </div>

    <form class="crud-form" method="post" action="action.php">
        <input type="hidden" name="aksi" value="jenis_tambah">
        <input name="nama_jenis" placeholder="Nama jenis" required>
        <button class="btn-submit" type="submit">Tambah</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Nama Jenis</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($jenisRows as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                        <td>
                            <a class="table-delete"
                               href="action.php?hapus=jenis&id=<?= $row['id_jenis_kendaraan'] ?>"
                               onclick="return confirm('Hapus data?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
