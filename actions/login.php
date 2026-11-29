<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../validations.php";

$email = input_text($_POST, "email");
$password = (string)($_POST["password"] ?? "");
$origin = input_text($_POST, "origin");
if ($origin === "") {
    $origin = "user";
}

$error = validate_login($_POST);
if ($error !== null) {
    $_SESSION["auth_message"] = $error;
    if ($origin == "admin") {
        header("Location: /PWL-SAS/views/admin/login.php");
    } else {
        header("Location: /PWL-SAS/views/auth/login.php");
    }
    exit;
}

$user = get_user_by_email($conn, $email);

if (!$user || $user["password_hash"] != $password) {
    $_SESSION["auth_message"] = "Email atau password salah.";
    if ($origin == "admin") {
        header("Location: /PWL-SAS/views/admin/login.php");
    } else {
        header("Location: /PWL-SAS/views/auth/login.php");
    }
    exit;
}

if ($origin == "admin" && $user["role_id"] != 1) {
    $_SESSION["auth_message"] = "Account ini bukan admin.";
    header("Location: /PWL-SAS/views/admin/login.php");
    exit;
}

$_SESSION["user_id"] = $user["user_id"];
$_SESSION["role_id"] = $user["role_id"];
$_SESSION["name"] = $user["full_name"];
$_SESSION["email"] = $user["email"];
session_regenerate_id(true);

if ($user["role_id"] == 1) {
    header("Location: /PWL-SAS/views/admin/dashboard.php");
} else {
    header("Location: /PWL-SAS/mainpage.php");
}
exit;
