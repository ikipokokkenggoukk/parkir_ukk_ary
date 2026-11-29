-- Jalankan sekali pada database lama parkir_ariee.
ALTER TABLE `transaksi`
  ADD COLUMN `waktu_keluar` datetime DEFAULT NULL AFTER `waktu_masuk`;

ALTER TABLE `kendaraan`
  DROP COLUMN `pemilik`;

ALTER TABLE `kendaraan`
  MODIFY COLUMN `jenis_kendaraan` varchar(50) NOT NULL;

-- Menjaga plat nomor dan username tetap unik.
ALTER TABLE `kendaraan`
  ADD UNIQUE KEY `uk_kendaraan_plat_nomor` (`plat_nomor`);

ALTER TABLE `user`
  ADD UNIQUE KEY `uk_user_username` (`username`);
