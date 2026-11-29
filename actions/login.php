<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../validations.php";

$email = input_text($_POST, "email");
$password = (string)($_POST["password"] ?? "");
$asal = input_text($_POST, "asal");
if ($asal === "") {
    $asal = "user";
}

$error = validate_login($_POST);
if ($error !== null) {
    $_SESSION["auth_pesan"] = $error;
    if ($asal == "admin") {
        header("Location: /PWL-SAS/views/admin/login.php");
    } else {
        header("Location: /PWL-SAS/views/auth/login.php");
    }
    exit;
}

$user = get_user_by_email($conn, $email);

if (!$user || $user["password_hash"] != $password) {
    $_SESSION["auth_pesan"] = "Email atau password salah.";
    if ($asal == "admin") {
        header("Location: /PWL-SAS/views/admin/login.php");
    } else {
        header("Location: /PWL-SAS/views/auth/login.php");
    }
    exit;
}

if ($asal == "admin" && $user["role_id"] != 1) {
    $_SESSION["auth_pesan"] = "Akun ini bukan admin.";
    header("Location: /PWL-SAS/views/admin/login.php");
    exit;
}

$_SESSION["user_id"] = $user["user_id"];
$_SESSION["role_id"] = $user["role_id"];
$_SESSION["nama"] = $user["full_name"];
$_SESSION["email"] = $user["email"];
session_regenerate_id(true);

if ($user["role_id"] == 1) {
    header("Location: /PWL-SAS/views/admin/dashboard.php");
} else {
    header("Location: /PWL-SAS/mainpage.php");
}
exit;
