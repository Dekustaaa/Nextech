<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../repositories/categories.php";
require_once __DIR__ . "/../validations.php";

require_admin();

$id = input_number($_GET, "id");
if (validate_id($id)) {
    delete_category($conn, $id);
    $_SESSION["admin_message"] = "Categories berhasil dihapus.";
}

header("Location: /PWL-SAS/views/admin/categories.php");
exit;
