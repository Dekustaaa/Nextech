<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../repositories/categories.php";
require_once __DIR__ . "/../validations.php";

require_admin();

$name = input_text($_POST, "category_name");
$description = input_text($_POST, "cat_description");
$image = input_text($_POST, "image");
$id = input_number($_POST, "category_id");

$error = validate_category($_POST);
if ($error !== null) {
    $_SESSION["admin_message"] = $error;
    header("Location: /PWL-SAS/views/admin/categories.php");
    exit;
}

if ($id > 0) {
    update_category($conn, $id, $name, $description, $image);
    $_SESSION["admin_message"] = "Categories berhasil diubah.";
} else {
    save_category($conn, $name, $description, $image);
    $_SESSION["admin_message"] = "Categories berhasil ditambah.";
}

header("Location: /PWL-SAS/views/admin/categories.php");
exit;
