# parkir_ukk_ary

## Login awal

Setelah mengimpor `database/parkir_ariee.sql`, akun awalnya:

- `admin` / `admin` / Admin
- `petugas` / `petugas` / Petugas
- `owner` / `owner` / Owner

Password pada database disimpan dalam bentuk hash. Akun teks biasa dari database lama akan diubah menjadi hash setelah login pertama.

Pendaftaran kendaraan tersedia di dashboard Petugas, dengan pilihan jenis dari data `jenis_kendaraan`. Laporan Owner menerima tanggal awal dan akhir yang dipilih; batas tanggal laporan mencakup kedua tanggal tersebut.

Untuk database lama, jalankan `database/migrasi_waktu_keluar_hapus_pemilik.sql` jika migrasi parkir sebelumnya belum pernah dijalankan. Jika migrasi itu sudah pernah dijalankan, cukup jalankan `database/migrasi_jenis_kendaraan_petugas.sql` untuk menyesuaikan panjang kolom jenis kendaraan.
