<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: /PWL-SAS/views/auth/login.php");
    exit;
}
