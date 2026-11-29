<?php
session_start();
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../validations.php";

require_login();

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}
if (!isset($_SESSION["services"])) {
    $_SESSION["services"] = [];
}

$action = input_text($_GET, "action");
$type = input_text($_GET, "type");
$id = input_number($_GET, "id");

if ($type == "services") {
    $key = "services";
} else {
    $key = "cart";
}

if (validate_id($id)) {
    if ($action == "add") {
        if (isset($_SESSION[$key][$id])) {
            $_SESSION[$key][$id]++;
        } else {
            $_SESSION[$key][$id] = 1;
        }
    }
    if ($action == "decrease") {
        if (isset($_SESSION[$key][$id])) {
            $_SESSION[$key][$id]--;
            if ($_SESSION[$key][$id] <= 0) {
                unset($_SESSION[$key][$id]);
            }
        }
    }
    if ($action == "delete") {
        unset($_SESSION[$key][$id]);
    }
}

$back = $_SERVER["HTTP_REFERER"] ?? "/PWL-SAS/mainpage.php";
header("Location: " . $back);
exit;
