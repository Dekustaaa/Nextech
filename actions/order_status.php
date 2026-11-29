<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../repositories/orders.php";
require_once __DIR__ . "/../validations.php";

require_admin();

$id = input_number($_POST, "order_id");
$status = input_text($_POST, "status");
$bayar = input_text($_POST, "payment_status");

$error = validate_order_status($_POST);
if ($error !== null) {
    $_SESSION["admin_pesan"] = $error;
    header("Location: /PWL-SAS/views/admin/orders.php");
    exit;
}

if ($status !== "") {
    update_order_status($conn, $id, $status);
}
if ($bayar !== "") {
    update_payment_status($conn, $id, $bayar);
}

$_SESSION["admin_pesan"] = "Pesanan berhasil diubah.";
header("Location: /PWL-SAS/views/admin/orders.php");
exit;
