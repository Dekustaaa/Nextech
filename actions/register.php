<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../validations.php";

$nama = input_text($_POST, "nama");
$email = input_text($_POST, "email");
$password = (string)($_POST["password"] ?? "");

$error = validate_register($_POST);
if ($error !== null) {
    $_SESSION["auth_pesan"] = $error;
    header("Location: /PWL-SAS/views/auth/register.php");
    exit;
}

if (get_user_by_email($conn, $email)) {
    $_SESSION["auth_pesan"] = "Email sudah dipakai.";
    header("Location: /PWL-SAS/views/auth/register.php");
    exit;
}

if (register_user($conn, $nama, $email, $password)) {
    $_SESSION["auth_pesan"] = "Registrasi berhasil, silakan login.";
    header("Location: /PWL-SAS/views/auth/login.php");
} else {
    $_SESSION["auth_pesan"] = "Registrasi gagal.";
    header("Location: /PWL-SAS/views/auth/register.php");
}
exit;
