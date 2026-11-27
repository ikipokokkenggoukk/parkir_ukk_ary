<section class="admin-data-section">
    <form class="crud-form" method="get" action="index.php">
        <label>Tanggal awal<input type="date" name="tanggal_awal" value="<?= htmlspecialchars($tanggalAwal) ?>" required></label>
        <label>Tanggal akhir<input type="date" name="tanggal_akhir" value="<?= htmlspecialchars($tanggalAkhir) ?>" required></label>
        <button class="btn-submit" type="submit">Tampilkan</button>
    </form>
</section>
