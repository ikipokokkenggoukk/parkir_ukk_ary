<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../form_login.php");
    exit();
}

$username = $_POST["username"] ?? null;
$password = $_POST["password"] ?? null;
$role = $_POST["level"] ?? null;
$allowedRoles = ["admin", "petugas", "owner"];

if (
    !is_string($username) ||
    !is_string($password) ||
    !is_string($role) ||
    trim($username) === "" ||
    $password === "" ||
    !in_array($role, $allowedRoles, true)
) {
    header("Location: ../form_login.php?error=invalid");
    exit();
}

$username = trim($username);

try {
    require_once __DIR__ . "/../database/koneksi.php";

    $statement = $koneksi->prepare(
        'SELECT id_user, nama_lengkap, username, password, role
        FROM `user`
        WHERE username = ? AND role = ? AND status_aktif = 1
        LIMIT 1',
    );
    $statement->bind_param("ss", $username, $role);
    $statement->execute();
    $user = $statement->get_result()->fetch_assoc();
    $statement->close();
} catch (mysqli_sql_exception $exception) {
    error_log("Login database error: " . $exception->getMessage());
    http_response_code(500);
    exit("Login sedang tidak dapat diproses. Silakan coba lagi nanti.");
}

$storedPassword = $user ? (string) $user["password"] : "";
$passwordIsHashed =
    $storedPassword !== "" &&
    !empty(password_get_info($storedPassword)["algo"]);
$passwordMatches =
    $user &&
    ($passwordIsHashed
        ? password_verify($password, $storedPassword)
        : hash_equals($storedPassword, $password));

if (!$passwordMatches) {
    header("Location: ../form_login.php?error=invalid");
    exit();
}

// Upgrade password lama yang tersimpan sebagai teks biasa setelah login valid.
if (!$passwordIsHashed) {
    $newHash = password_hash($password, PASSWORD_DEFAULT);
    $update = $koneksi->prepare(
        "UPDATE `user` SET password = ? WHERE id_user = ?",
    );
    $update->bind_param("si", $newHash, $user["id_user"]);
    $update->execute();
    $update->close();
}

session_regenerate_id(true);
$_SESSION["user_id"] = (int) $user["id_user"];
$_SESSION["nama_lengkap"] = $user["nama_lengkap"];
$_SESSION["username"] = $user["username"];
$_SESSION["role"] = $user["role"];

$destinations = [
    "admin" => "index.php",
    "petugas" => "../petugas/index.php",
    "owner" => "../owner/index.php",
];

header("Location: " . $destinations[$role]);
exit();
