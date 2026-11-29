<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../validations.php";

require_login();

$id = (int)$_SESSION["user_id"];
$name = input_text($_POST, "name");
$email = input_text($_POST, "email");
$phone = input_text($_POST, "phone");
$password = (string)($_POST["password"] ?? "");
$admin_back = "/PWL-SAS/views/admin/profile.php";
$user_back = "/PWL-SAS/views/profile.php";
$back = ($_SESSION["role_id"] ?? 2) == 1 ? $admin_back : $user_back;
$message_key = ($_SESSION["role_id"] ?? 2) == 1 ? "admin_message" : "user_pesan";

$error = validate_profile($_POST);
if ($error !== null) {
    $_SESSION[$message_key] = $error;
    header("Location: " . $back);
    exit;
}

$check = get_user_by_email($conn, $email);
if ($check && $check["user_id"] != $id) {
    $_SESSION[$message_key] = "Email sudah dipakai.";
    header("Location: " . $back);
    exit;
}

update_account($conn, $id, $name, $email, $phone, $password);
$_SESSION["name"] = $name;
$_SESSION["email"] = $email;
$_SESSION[$message_key] = "Account berhasil diubah.";

header("Location: " . $back);
exit;
