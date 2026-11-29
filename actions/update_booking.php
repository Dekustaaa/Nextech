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
    $_SESSION["admin_pesan"] = $error;
    header("Location: /PWL-SAS/views/admin/booking.php");
    exit;
}

$teknisi_lama = 0;
$status_lama = "";

$stmt = mysqli_prepare($conn, "SELECT technician_id, status FROM bookings WHERE booking_id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($res)) {
        $teknisi_lama = (int)($row["technician_id"] ?? 0);
        $status_lama = $row["status"] ?? "";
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

$teknisi_akhir = $technician_id > 0 ? $technician_id : $teknisi_lama;
$status_akhir = $status != "" ? $status : $status_lama;

if (in_array($status_akhir, ["Selesai", "Dibatalkan"], true)) {

    if ($teknisi_akhir > 0) {
        release_idle_technician($conn, $teknisi_akhir, $id);
    }
    if ($technician_id > 0 && $teknisi_lama > 0 && $teknisi_lama !== $teknisi_akhir) {
        release_idle_technician($conn, $teknisi_lama, $id);
    }
} else {
    if ($teknisi_akhir > 0) {
        mark_technician_busy($conn, $teknisi_akhir);
    }
    if ($technician_id > 0 && $teknisi_lama > 0 && $teknisi_lama !== $teknisi_akhir) {
        release_idle_technician($conn, $teknisi_lama, $id);
    }
}

$_SESSION["admin_pesan"] = "Booking berhasil diubah.";
header("Location: /PWL-SAS/views/admin/booking.php");
exit;
