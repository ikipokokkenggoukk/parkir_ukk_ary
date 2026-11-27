<?php
session_start();

if (!isset($_SESSION['user_id'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') {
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

    if ($aksi === 'jenis_tambah') {
        $nama = trim($_POST['nama_jenis'] ?? '');

        if ($nama !== '') {
            $statement = $koneksi->prepare('INSERT INTO jenis_kendaraan (nama_jenis) VALUES (?)');
            $statement->bind_param('s', $nama);
            $statement->execute();
            catatLog($koneksi, 'Menambah jenis kendaraan: ' . $nama);
        }
    } elseif ($aksi === 'tarif_tambah') {
        $jenis = (int) ($_POST['id_jenis_kendaraan'] ?? 0);
        $tarif = (float) ($_POST['tarif_per_jam'] ?? 0);

        if ($jenis > 0) {
            $statement = $koneksi->prepare('INSERT INTO tarif (id_jenis_kendaraan, tarif_per_jam) VALUES (?, ?)');
            $statement->bind_param('id', $jenis, $tarif);
            $statement->execute();
            catatLog($koneksi, 'Menambah tarif parkir');
        }
    } elseif ($aksi === 'area_tambah') {
        $nama = trim($_POST['nama_area'] ?? '');
        $kapasitas = (int) ($_POST['kapasitas'] ?? 0);

        if ($nama !== '' && $kapasitas > 0) {
            $statement = $koneksi->prepare('INSERT INTO area_parkir (nama_area, kapasitas) VALUES (?, ?)');
            $statement->bind_param('si', $nama, $kapasitas);
            $statement->execute();
            catatLog($koneksi, 'Menambah area parkir: ' . $nama);
        }
    } elseif ($aksi === 'kendaraan_tambah') {
        $plat = strtoupper(trim($_POST['plat_nomor'] ?? ''));
        $jenis = trim($_POST['jenis_kendaraan'] ?? '');
        $warna = trim($_POST['warna'] ?? '');
        $pemilik = trim($_POST['pemilik'] ?? '');

        if ($plat !== '' && $jenis !== '' && $pemilik !== '') {
            $statement = $koneksi->prepare('INSERT INTO kendaraan (plat_nomor, jenis_kendaraan, warna, pemilik, id_user) VALUES (?, ?, ?, ?, ?)');
            $statement->bind_param('ssssi', $plat, $jenis, $warna, $pemilik, $_SESSION['user_id']);
            $statement->execute();
            catatLog($koneksi, 'Menambah kendaraan: ' . $plat);
        }
    } elseif ($aksi === 'user_tambah') {
        $nama = trim($_POST['nama_lengkap'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = password_hash($_POST['password'] ?? '', PASSWORD_BCRYPT);
        $role = $_POST['role'] ?? '';

        if ($nama !== '' && $username !== '' && in_array($role, ['admin', 'petugas', 'owner'], true)) {
            $statement = $koneksi->prepare('INSERT INTO user (nama_lengkap, username, password, role, status_aktif) VALUES (?, ?, ?, ?, 1)');
            $statement->bind_param('ssss', $nama, $username, $password, $role);
            $statement->execute();
            catatLog($koneksi, 'Menambah user: ' . $username);
        }
    }
}

if (isset($_GET['hapus'], $_GET['id'])) {
    $id = (int) $_GET['id'];
    $tipe = $_GET['hapus'];
    $data = [
        'jenis' => ['jenis_kendaraan', 'id_jenis_kendaraan'],
        'tarif' => ['tarif', 'id_tarif'],
        'area' => ['area_parkir', 'id_area'],
        'kendaraan' => ['kendaraan', 'id_kendaraan'],
        'user' => ['user', 'id_user'],
    ];

    if (isset($data[$tipe]) && $id > 0) {
        $statement = $koneksi->prepare('DELETE FROM ' . $data[$tipe][0] . ' WHERE ' . $data[$tipe][1] . '=?');
        $statement->bind_param('i', $id);
        $statement->execute();
        catatLog($koneksi, 'Menghapus data ' . $tipe);
    }
}

header('Location: index.php');
exit;
