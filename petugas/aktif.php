<section id="aktif" class="admin-data-section">
    <div class="admin-section-heading">
        <h2>Kendaraan Aktif</h2>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Plat</th><th>Pemilik</th><th>Area</th><th>Masuk</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($aktifRows as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['plat_nomor']) ?></td>
                        <td><?= htmlspecialchars($row['pemilik']) ?></td>
                        <td><?= htmlspecialchars($row['nama_area']) ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($row['waktu_masuk'])) ?></td>
                        <td>
                            <form method="post" action="action.php">
                                <input type="hidden" name="aksi" value="checkout">
                                <input type="hidden" name="id_parkir" value="<?= $row['id_parkir'] ?>">
                                <button class="btn-submit small-btn" type="submit">Check Out</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
