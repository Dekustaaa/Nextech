<?php
session_start();

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/technicians.php";
require_once __DIR__ . "/../repositories/services.php";
require_once __DIR__ . "/../validations.php";

$destination = "/PWL-SAS/pages/technician/";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . $destination);
    exit;
}

$name          = input_text($_POST, 'name');
$phone       = input_text($_POST, 'phone');
$service_id    = input_number($_POST, 'service_id');
$technician_id = input_number($_POST, 'technician_id');
$address        = input_text($_POST, 'address');
$date       = input_text($_POST, 'date');
$time           = input_text($_POST, 'time');
$complaint       = input_text($_POST, 'complaint');

$old_save = function () use ($destination) {
    $_SESSION['booking_old'] = $_POST;
    header("Location: " . $destination);
    exit;
};

$error = validate_booking($_POST);
if ($error !== null) {
    $_SESSION['booking_error'] = $error;
    $old_save();
}

$service = get_service_by_id($conn, $service_id);
if (!$service) {
    $_SESSION['booking_error'] = 'Services that selected no found.';
    $old_save();
}

if ($technician_id <= 0) {
    $automatic = get_auto_technician($conn);
    $technician_id = $automatic ? (int)$automatic['technician_id'] : 0;
} else {
    $check = is_technician_available($conn, $technician_id);
    if (!$check) {
        $_SESSION['booking_error'] = 'Technicians that selected sudah no available. Silakan choose technicians lain.';
        $old_save();
    }
}

$no_booking = "BK-" . date("ymdHis");

if (!save_booking($conn, $no_booking, $name, $phone, $service_id, $technician_id, $address, $date, $time, $complaint)) {
    $_SESSION['booking_error'] = 'Failed menyimpan permintaan booking. Silakan coba lagi.';
    $old_save();
}

if ($technician_id > 0) {
    mark_technician_busy($conn, $technician_id);
}

$technicians = $technician_id > 0 ? is_technician_available($conn, $technician_id) : null;
$technician_name = $technicians['technician_name'] ?? 'Choose otomatis';

if (!$technicians && $technician_id > 0) {
    $query = mysqli_query($conn, "SELECT technician_name FROM technicians WHERE technician_id = " . (int)$technician_id);
    $row = mysqli_fetch_assoc($query);
    $technician_name = $row['technician_name'] ?? 'Technicians';
}

$_SESSION['booking_sukses'] = [
    'kode'     => $no_booking,
    'name'     => $name,
    'technicians'  => $technician_name,
    'services'  => $service['service_name'],
    'schedule'   => date('d/m/Y', strtotime($date)) . ', ' . substr($time, 0, 5),
];

header("Location: " . $destination);
exit;
