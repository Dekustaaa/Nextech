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
$method = input_text($_POST, "method");
$total = input_number($_POST, "total");

$_SESSION["order"] = [
    "no_order" => $no_order,
    "method" => $method,
    "total" => $total,
    "date" => date("d-m-Y H:i")
];

$_SESSION["cart"] = [];
$_SESSION["services"] = [];

header("Location: /PWL-SAS/views/payment_success.php");
exit;
