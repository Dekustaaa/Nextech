<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../validations.php";

require_login();

$id = (int)$_SESSION["user_id"];
$nama = input_text($_POST, "nama");
$email = input_text($_POST, "email");
$telepon = input_text($_POST, "telepon");
$password = (string)($_POST["password"] ?? "");
$balik_admin = "/PWL-SAS/views/admin/profile.php";
$balik_user = "/PWL-SAS/views/profile.php";
$balik = ($_SESSION["role_id"] ?? 2) == 1 ? $balik_admin : $balik_user;
$key_pesan = ($_SESSION["role_id"] ?? 2) == 1 ? "admin_pesan" : "user_pesan";

$error = validate_profile($_POST);
if ($error !== null) {
    $_SESSION[$key_pesan] = $error;
    header("Location: " . $balik);
    exit;
}

$cek = get_user_by_email($conn, $email);
if ($cek && $cek["user_id"] != $id) {
    $_SESSION[$key_pesan] = "Email sudah dipakai.";
    header("Location: " . $balik);
    exit;
}

update_account($conn, $id, $nama, $email, $telepon, $password);
$_SESSION["nama"] = $nama;
$_SESSION["email"] = $email;
$_SESSION[$key_pesan] = "Akun berhasil diubah.";

header("Location: " . $balik);
exit;
