<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../repositories/ratings.php";
require_once __DIR__ . "/../validations.php";

require_login();

$product_id = input_number($_POST, "product_id");
$rating = input_number($_POST, "rating");
$review = input_text($_POST, "review");
$balik = "/PWL-SAS/views/products/laptop.php?id=" . $product_id;

if (!validate_id($product_id)) {
    header("Location: /PWL-SAS/mainpage.php");
    exit;
}

$error = validate_rating($_POST);
if ($error !== null) {
    $_SESSION["rating_pesan"] = $error;
    $_SESSION["rating_status"] = "error";
    header("Location: " . $balik);
    exit;
}

if (save_rating($conn, $product_id, $_SESSION["user_id"], $rating, $review)) {
    $_SESSION["rating_pesan"] = "Terima kasih, rating kamu sudah disimpan.";
    $_SESSION["rating_status"] = "ok";
} else {
    $_SESSION["rating_pesan"] = "Rating gagal disimpan.";
    $_SESSION["rating_status"] = "error";
}

header("Location: " . $balik);
exit;
