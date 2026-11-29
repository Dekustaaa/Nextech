<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../repositories/technicians.php";
require_once __DIR__ . "/../validations.php";

require_admin();

$id = input_number($_POST, "booking_id");
$technician_id = input_number($_POST, "technician_id");
$status = input_text($_POST, "status");

$error = validate_booking_update($_POST);
if ($error !== null) {
    $_SESSION["admin_message"] = $error;
    header("Location: /PWL-SAS/views/admin/booking.php");
    exit;
}

$old_technician = 0;
$old_status = "";

$stmt = mysqli_prepare($conn, "SELECT technician_id, status FROM bookings WHERE booking_id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($res)) {
        $old_technician = (int)($row["technician_id"] ?? 0);
        $old_status = $row["status"] ?? "";
    }
    mysqli_stmt_close($stmt);
}

if ($technician_id > 0) {
    $stmt = mysqli_prepare($conn, "UPDATE bookings SET technician_id=? WHERE booking_id=?");
    mysqli_stmt_bind_param($stmt, "ii", $technician_id, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

if ($status != "") {
    $stmt = mysqli_prepare($conn, "UPDATE bookings SET status=? WHERE booking_id=?");
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

$final_technician = $technician_id > 0 ? $technician_id : $old_technician;
$final_status = $status != "" ? $status : $old_status;

if (in_array($final_status, ["Completed", "Cancelled"], true)) {

    if ($final_technician > 0) {
        release_idle_technician($conn, $final_technician, $id);
    }
    if ($technician_id > 0 && $old_technician > 0 && $old_technician !== $final_technician) {
        release_idle_technician($conn, $old_technician, $id);
    }
} else {
    if ($final_technician > 0) {
        mark_technician_busy($conn, $final_technician);
    }
    if ($technician_id > 0 && $old_technician > 0 && $old_technician !== $final_technician) {
        release_idle_technician($conn, $old_technician, $id);
    }
}

$_SESSION["admin_message"] = "Booking berhasil diubah.";
header("Location: /PWL-SAS/views/admin/booking.php");
exit;
