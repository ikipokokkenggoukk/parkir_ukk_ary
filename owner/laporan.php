<section class="admin-overview">
    <article class="admin-overview-card">
        <span class="admin-overview-icon">T</span>
        <span class="admin-overview-title"><?= $totalTransaksi ?> transaksi</span>
        <span class="admin-overview-description">Pada periode terpilih</span>
    </article>
    <article class="admin-overview-card">
        <span class="admin-overview-icon">Rp</span>
        <span class="admin-overview-title">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></span>
        <span class="admin-overview-description">Total pendapatan selesai</span>
    </article>
</section>

<section class="admin-data-section">
    <div class="admin-section-heading">
        <h2>Data Transaksi</h2>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Plat</th>
                    <th>Pemilik</th>
                    <th>Area</th>
                    <th>Petugas</th>
                    <th>Durasi</th>
                    <th>Biaya</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= date('d-m-Y H:i', strtotime($row['waktu_masuk'])) ?></td>
                        <td><?= htmlspecialchars($row['plat_nomor']) ?></td>
                        <td><?= htmlspecialchars($row['pemilik']) ?></td>
                        <td><?= htmlspecialchars($row['nama_area']) ?></td>
                        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td><?= $row['durasi_jam'] ? $row['durasi_jam'] . ' jam' : '-' ?></td>
                        <td>Rp <?= number_format($row['biaya_total'], 0, ',', '.') ?></td>
                        <td><?= ucfirst($row['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
