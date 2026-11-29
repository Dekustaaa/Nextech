<?php
session_start();
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../validations.php";

require_login();

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}
if (!isset($_SESSION["layanan"])) {
    $_SESSION["layanan"] = [];
}

$aksi = input_text($_GET, "aksi");
$jenis = input_text($_GET, "jenis");
$id = input_number($_GET, "id");

if ($jenis == "layanan") {
    $key = "layanan";
} else {
    $key = "cart";
}

if (validate_id($id)) {
    if ($aksi == "tambah") {
        if (isset($_SESSION[$key][$id])) {
            $_SESSION[$key][$id]++;
        } else {
            $_SESSION[$key][$id] = 1;
        }
    }
    if ($aksi == "kurang") {
        if (isset($_SESSION[$key][$id])) {
            $_SESSION[$key][$id]--;
            if ($_SESSION[$key][$id] <= 0) {
                unset($_SESSION[$key][$id]);
            }
        }
    }
    if ($aksi == "hapus") {
        unset($_SESSION[$key][$id]);
    }
}

$kembali = $_SERVER["HTTP_REFERER"] ?? "/PWL-SAS/mainpage.php";
header("Location: " . $kembali);
exit;
