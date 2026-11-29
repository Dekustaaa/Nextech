<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../repositories/technicians.php";
require_once __DIR__ . "/../validations.php";

require_login();

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: /PWL-SAS/views/technician_booking.php");
    exit;
}

$name = input_text($_POST, 'name');
$phone = input_text($_POST, 'phone');
$service_id = input_number($_POST, 'service_id');
$technician_id = input_number($_POST, 'technician_id');
$address = input_text($_POST, 'address');
$date = input_text($_POST, 'date');
$time = input_text($_POST, 'time');
$complaint = input_text($_POST, 'complaint');

$error = validate_booking($_POST);
if ($error !== null) {
    $_SESSION['booking_message'] = ['failure', $error];
    header("Location: /PWL-SAS/views/technician_booking.php");
    exit;
}

if ($technician_id == 0) {
    $auto = get_auto_technician($conn);
    $technician_id = $auto ? (int)$auto['technician_id'] : 0;
} else {
    
    $check = is_technician_available($conn, $technician_id);
    if (!$check) {
        $_SESSION['booking_message'] = ['failure', 'Technicians that selected sudah no available. Silakan choose that lain.'];
        header("Location: /PWL-SAS/views/technician_booking.php");
        exit;
    }
}

$no_booking = "BK-" . date("ymdHis");

if (!save_booking($conn, $no_booking, $name, $phone, $service_id, $technician_id, $address, $date, $time, $complaint)) {
    $_SESSION['booking_message'] = ['failure', 'Failed menyimpan booking.'];
    header("Location: /PWL-SAS/views/technician_booking.php");
    exit;
}

    if ($technician_id > 0) {
    mark_technician_busy($conn, $technician_id);
}

$_SESSION['booking_message'] = ['success', "Permintaan berhasil dikirim! Nomor booking You: $no_booking"];
header("Location: /PWL-SAS/views/technician_booking.php");
exit;
