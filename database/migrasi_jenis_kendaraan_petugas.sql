-- Jalankan pada database lama agar nama jenis dari tabel master dapat disimpan utuh.
ALTER TABLE `kendaraan`
  MODIFY COLUMN `jenis_kendaraan` varchar(50) NOT NULL;
