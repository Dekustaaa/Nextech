<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../repositories/technicians.php";
require_once __DIR__ . "/../validations.php";

require_admin();

$name = input_text($_POST, "name");
$phone = input_text($_POST, "phone");
$service_id = input_number($_POST, "service_id");
$technician_id = input_number($_POST, "technician_id");
$address = input_text($_POST, "address");
$date = input_text($_POST, "date");
$time = input_text($_POST, "time");
$complaint = input_text($_POST, "complaint");

$error = validate_booking($_POST, "All kolom wajib diisi.");
if ($error !== null) {
    $_SESSION["admin_message"] = $error;
    header("Location: /PWL-SAS/views/admin/booking.php");
    exit;
}

$no_booking = "BK-" . date("ymdHis");
save_booking($conn, $no_booking, $name, $phone, $service_id, $technician_id, $address, $date, $time, $complaint);

if ($technician_id > 0) {
    mark_technician_busy($conn, $technician_id);
}

$_SESSION["admin_message"] = "Booking $no_booking berhasil dibuat.";
header("Location: /PWL-SAS/views/admin/booking.php");
exit;
