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

$nama = input_text($_POST, 'nama');
$telepon = input_text($_POST, 'telepon');
$service_id = input_number($_POST, 'service_id');
$technician_id = input_number($_POST, 'technician_id');
$alamat = input_text($_POST, 'alamat');
$tanggal = input_text($_POST, 'tanggal');
$jam = input_text($_POST, 'jam');
$keluhan = input_text($_POST, 'keluhan');

$error = validate_booking($_POST);
if ($error !== null) {
    $_SESSION['pesan_booking'] = ['gagal', $error];
    header("Location: /PWL-SAS/views/technician_booking.php");
    exit;
}

if ($technician_id == 0) {
    $auto = get_auto_technician($conn);
    $technician_id = $auto ? (int)$auto['technician_id'] : 0;
} else {
    
    $cek = is_technician_available($conn, $technician_id);
    if (!$cek) {
        $_SESSION['pesan_booking'] = ['gagal', 'Teknisi yang dipilih sudah tidak tersedia. Silakan pilih yang lain.'];
        header("Location: /PWL-SAS/views/technician_booking.php");
        exit;
    }
}

$no_booking = "BK-" . date("ymdHis");

if (!save_booking($conn, $no_booking, $nama, $telepon, $service_id, $technician_id, $alamat, $tanggal, $jam, $keluhan)) {
    $_SESSION['pesan_booking'] = ['gagal', 'Gagal menyimpan booking.'];
    header("Location: /PWL-SAS/views/technician_booking.php");
    exit;
}

    if ($technician_id > 0) {
    mark_technician_busy($conn, $technician_id);
}

$_SESSION['pesan_booking'] = ['sukses', "Permintaan berhasil dikirim! Nomor booking Anda: $no_booking"];
header("Location: /PWL-SAS/views/technician_booking.php");
exit;
