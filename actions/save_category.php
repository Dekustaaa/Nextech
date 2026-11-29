<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../repositories/categories.php";
require_once __DIR__ . "/../validations.php";

require_admin();

$nama = input_text($_POST, "category_name");
$deskripsi = input_text($_POST, "cat_description");
$image = input_text($_POST, "image");
$id = input_number($_POST, "category_id");

$error = validate_category($_POST);
if ($error !== null) {
    $_SESSION["admin_pesan"] = $error;
    header("Location: /PWL-SAS/views/admin/categories.php");
    exit;
}

if ($id > 0) {
    update_category($conn, $id, $nama, $deskripsi, $image);
    $_SESSION["admin_pesan"] = "Kategori berhasil diubah.";
} else {
    save_category($conn, $nama, $deskripsi, $image);
    $_SESSION["admin_pesan"] = "Kategori berhasil ditambah.";
}

header("Location: /PWL-SAS/views/admin/categories.php");
exit;
