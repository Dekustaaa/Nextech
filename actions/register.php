<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../validations.php";

$name = input_text($_POST, "name");
$email = input_text($_POST, "email");
$password = (string)($_POST["password"] ?? "");

$error = validate_register($_POST);
if ($error !== null) {
    $_SESSION["auth_message"] = $error;
    header("Location: /PWL-SAS/views/auth/register.php");
    exit;
}

if (get_user_by_email($conn, $email)) {
    $_SESSION["auth_message"] = "Email sudah dipakai.";
    header("Location: /PWL-SAS/views/auth/register.php");
    exit;
}

if (register_user($conn, $name, $email, $password)) {
    $_SESSION["auth_message"] = "Registrasi berhasil, silakan login.";
    header("Location: /PWL-SAS/views/auth/login.php");
} else {
    $_SESSION["auth_message"] = "Registrasi failed.";
    header("Location: /PWL-SAS/views/auth/register.php");
}
exit;
