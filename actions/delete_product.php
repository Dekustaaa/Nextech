<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../repositories/products.php";
require_once __DIR__ . "/../validations.php";

require_admin();

$id = input_number($_GET, "id");
if (validate_id($id)) {
    delete_product($conn, $id);
    $_SESSION["admin_message"] = "Products berhasil dihapus.";
}

header("Location: /PWL-SAS/views/admin/products.php");
exit;
