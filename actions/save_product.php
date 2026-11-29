<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../repositories/products.php";
require_once __DIR__ . "/../validations.php";

require_admin();

$name = input_text($_POST, "product_name");
$category = input_number($_POST, "category_id");
$price = input_number($_POST, "price");
$stock = input_number($_POST, "stock");
$description = input_text($_POST, "description");
$url = input_text($_POST, "url");
$badge = input_text($_POST, "badge");
$id = input_number($_POST, "product_id");

$error = validate_product($_POST);
if ($error !== null) {
    $_SESSION["admin_message"] = $error;
    header("Location: /PWL-SAS/views/admin/products.php");
    exit;
}

if ($id > 0) {
    update_product($conn, $id, $name, $category, $price, $stock, $description, $url, $badge);
    $_SESSION["admin_message"] = "Products berhasil diubah.";
} else {
    save_product($conn, $name, $category, $price, $stock, $description, $url, $badge);
    $_SESSION["admin_message"] = "Products berhasil ditambah.";
}

header("Location: /PWL-SAS/views/admin/products.php");
exit;
