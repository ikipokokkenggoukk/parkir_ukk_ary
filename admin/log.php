<section id="log" class="admin-data-section">
    <div class="admin-section-heading">
        <h2>Log Aktivitas & Transaksi</h2>
    </div>

    <h3>Log Aktivitas</h3>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Waktu</th><th>User</th><th>Aktivitas</th></tr></thead>
            <tbody>
                <?php foreach ($logRows as $row): ?>
                    <tr>
                        <td><?= date(
                            "d-m-Y H:i",
                            strtotime($row["waktu_aktivitas"]),
                        ) ?></td>
                        <td><?= htmlspecialchars($row["nama_lengkap"]) ?></td>
                        <td><?= htmlspecialchars($row["aktivitas"]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h3 class="section-gap">Transaksi</h3>
    <div class="table-wrap">
        <table>
        <thead><tr><th>Plat</th><th>Area</th><th>Masuk</th><th>Keluar</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($transaksiRows as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row["plat_nomor"]) ?></td>
                        <td><?= htmlspecialchars($row["nama_area"]) ?></td>
                        <td><?= date(
                            "d-m-Y H:i",
                            strtotime($row["waktu_masuk"]),
                        ) ?></td>
                        <td><?= $row["waktu_keluar"]
                            ? date("d-m-Y H:i", strtotime($row["waktu_keluar"]))
                            : "-" ?></td>
                        <td><?= htmlspecialchars($row["status"]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
