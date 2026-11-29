<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../repositories/products.php";
require_once __DIR__ . "/../validations.php";

require_admin();

$nama = input_text($_POST, "product_name");
$kategori = input_number($_POST, "category_id");
$harga = input_number($_POST, "price");
$stok = input_number($_POST, "stock");
$deskripsi = input_text($_POST, "description");
$url = input_text($_POST, "url");
$badge = input_text($_POST, "badge");
$id = input_number($_POST, "product_id");

$error = validate_product($_POST);
if ($error !== null) {
    $_SESSION["admin_pesan"] = $error;
    header("Location: /PWL-SAS/views/admin/products.php");
    exit;
}

if ($id > 0) {
    update_product($conn, $id, $nama, $kategori, $harga, $stok, $deskripsi, $url, $badge);
    $_SESSION["admin_pesan"] = "Produk berhasil diubah.";
} else {
    save_product($conn, $nama, $kategori, $harga, $stok, $deskripsi, $url, $badge);
    $_SESSION["admin_pesan"] = "Produk berhasil ditambah.";
}

header("Location: /PWL-SAS/views/admin/products.php");
exit;
