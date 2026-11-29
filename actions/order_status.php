<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../repositories/orders.php";
require_once __DIR__ . "/../validations.php";

require_admin();

$id = input_number($_POST, "order_id");
$status = input_text($_POST, "status");
$payment = input_text($_POST, "payment_status");

$error = validate_order_status($_POST);
if ($error !== null) {
    $_SESSION["admin_message"] = $error;
    header("Location: /PWL-SAS/views/admin/orders.php");
    exit;
}

if ($status !== "") {
    update_order_status($conn, $id, $status);
}
if ($payment !== "") {
    update_payment_status($conn, $id, $payment);
}

$_SESSION["admin_message"] = "Orders berhasil diubah.";
header("Location: /PWL-SAS/views/admin/orders.php");
exit;
