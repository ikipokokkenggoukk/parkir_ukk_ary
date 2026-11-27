<section id="riwayat" class="admin-data-section">
    <div class="admin-section-heading">
        <h2>Riwayat Transaksi</h2>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Plat</th>
                    <th>Area</th>
                    <th>Masuk</th>
                    <th>Durasi</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($riwayatRows as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['plat_nomor']) ?></td>
                        <td><?= htmlspecialchars($row['nama_area']) ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($row['waktu_masuk'])) ?></td>
                        <td><?= $row['durasi_jam'] ? $row['durasi_jam'] . ' jam' : '-' ?></td>
                        <td>Rp <?= number_format($row['biaya_total'], 0, ',', '.') ?></td>
                        <td><?= ucfirst($row['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
