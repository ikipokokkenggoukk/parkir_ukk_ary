<?php
session_start();

if (!isset($_SESSION['user_id'], $_SESSION['role']) || $_SESSION['role'] !== 'petugas') {
    header('Location: ../form_login.php');
    exit;
}

require_once __DIR__ . '/../database/koneksi.php';

function catatLog($koneksi, $pesan) {
    $statement = $koneksi->prepare('INSERT INTO log_aktivitas (id_user, aktivitas) VALUES (?, ?)');
    $statement->bind_param('is', $_SESSION['user_id'], $pesan);
    $statement->execute();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'checkin') {
        $plat = strtoupper(trim($_POST['plat_nomor'] ?? ''));
        $idJenis = (int) ($_POST['id_jenis_kendaraan'] ?? 0);
        $warna = trim($_POST['warna'] ?? '');
        $pemilik = trim($_POST['pemilik'] ?? '');
        $idArea = (int) ($_POST['id_area'] ?? 0);

        $statement = $koneksi->prepare('SELECT nama_jenis FROM jenis_kendaraan WHERE id_jenis_kendaraan=?');
        $statement->bind_param('i', $idJenis);
        $statement->execute();
        $jenis = $statement->get_result()->fetch_assoc();

        if ($plat !== '' && $jenis) {
            $statement = $koneksi->prepare('SELECT id_kendaraan FROM kendaraan WHERE plat_nomor=? LIMIT 1');
            $statement->bind_param('s', $plat);
            $statement->execute();
            $kendaraan = $statement->get_result()->fetch_assoc();

            if ($kendaraan) {
                $idKendaraan = (int) $kendaraan['id_kendaraan'];
            } else {
                $statement = $koneksi->prepare('INSERT INTO kendaraan (plat_nomor, jenis_kendaraan, warna, pemilik, id_user) VALUES (?, ?, ?, ?, ?)');
                $statement->bind_param('ssssi', $plat, $jenis['nama_jenis'], $warna, $pemilik, $_SESSION['user_id']);
                $statement->execute();
                $idKendaraan = $statement->insert_id;
            }

            $statement = $koneksi->prepare("SELECT id_parkir FROM transaksi WHERE id_kendaraan=? AND status='masuk' LIMIT 1");
            $statement->bind_param('i', $idKendaraan);
            $statement->execute();

            if (!$statement->get_result()->fetch_assoc()) {
                $statement = $koneksi->prepare('SELECT id_tarif FROM tarif WHERE id_jenis_kendaraan=? ORDER BY id_tarif DESC LIMIT 1');
                $statement->bind_param('i', $idJenis);
                $statement->execute();
                $tarif = $statement->get_result()->fetch_assoc();

                if ($tarif) {
                    $idTarif = (int) $tarif['id_tarif'];
                    $statement = $koneksi->prepare('INSERT INTO transaksi (id_kendaraan, waktu_masuk, id_tarif, durasi_jam, biaya_total, status, id_user, id_area) VALUES (?, NOW(), ?, NULL, 0, "masuk", ?, ?)');
                    $statement->bind_param('iiii', $idKendaraan, $idTarif, $_SESSION['user_id'], $idArea);
                    $statement->execute();
                    catatLog($koneksi, 'Check-in kendaraan ' . $plat);
                    header('Location: index.php?pesan=checkin');
                    exit;
                }
            }

            header('Location: index.php?pesan=aktif');
            exit;
        }
    }

    if ($aksi === 'checkout') {
        $idParkir = (int) ($_POST['id_parkir'] ?? 0);
        $statement = $koneksi->prepare("SELECT tr.waktu_masuk, k.plat_nomor, t.tarif_per_jam FROM transaksi tr JOIN kendaraan k ON k.id_kendaraan=tr.id_kendaraan JOIN tarif t ON t.id_tarif=tr.id_tarif WHERE tr.id_parkir=? AND tr.status='masuk'");
        $statement->bind_param('i', $idParkir);
        $statement->execute();
        $row = $statement->get_result()->fetch_assoc();

        if ($row) {
            $durasi = max(1, (int) ceil((time() - strtotime($row['waktu_masuk'])) / 3600));
            $biaya = $durasi * (float) $row['tarif_per_jam'];
            $statement = $koneksi->prepare("UPDATE transaksi SET durasi_jam=?, biaya_total=?, status='keluar' WHERE id_parkir=?");
            $statement->bind_param('idi', $durasi, $biaya, $idParkir);
            $statement->execute();
            catatLog($koneksi, 'Check-out kendaraan ' . $row['plat_nomor']);
        }

        header('Location: index.php?pesan=checkout');
        exit;
    }
}

header('Location: index.php');
exit;
