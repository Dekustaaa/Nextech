<?php
session_start();
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../validations.php";

require_login();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: /PWL-SAS/mainpage.php");
    exit;
}

$error = validate_payment($_POST);
if ($error !== null) {
    $_SESSION["checkout_error"] = $error;
    header("Location: /PWL-SAS/views/checkout.php");
    exit;
}

$no_order = input_text($_POST, "no_order");
$metode = input_text($_POST, "metode");
$total = input_number($_POST, "total");

$_SESSION["pesanan"] = [
    "no_order" => $no_order,
    "metode" => $metode,
    "total" => $total,
    "tanggal" => date("d-m-Y H:i")
];

$_SESSION["cart"] = [];
$_SESSION["layanan"] = [];

header("Location: /PWL-SAS/views/payment_success.php");
exit;
