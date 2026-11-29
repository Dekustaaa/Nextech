<?php
session_start();

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/technicians.php";
require_once __DIR__ . "/../repositories/services.php";
require_once __DIR__ . "/../validations.php";

$tujuan = "/PWL-SAS/pages/technician/";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . $tujuan);
    exit;
}

$nama          = input_text($_POST, 'nama');
$telepon       = input_text($_POST, 'telepon');
$service_id    = input_number($_POST, 'service_id');
$technician_id = input_number($_POST, 'technician_id');
$alamat        = input_text($_POST, 'alamat');
$tanggal       = input_text($_POST, 'tanggal');
$jam           = input_text($_POST, 'jam');
$keluhan       = input_text($_POST, 'keluhan');

$simpan_lama = function () use ($tujuan) {
    $_SESSION['booking_old'] = $_POST;
    header("Location: " . $tujuan);
    exit;
};

$error = validate_booking($_POST);
if ($error !== null) {
    $_SESSION['booking_error'] = $error;
    $simpan_lama();
}

$service = get_service_by_id($conn, $service_id);
if (!$service) {
    $_SESSION['booking_error'] = 'Layanan yang dipilih tidak ditemukan.';
    $simpan_lama();
}

if ($technician_id <= 0) {
    $otomatis = get_auto_technician($conn);
    $technician_id = $otomatis ? (int)$otomatis['technician_id'] : 0;
} else {
    $cek = is_technician_available($conn, $technician_id);
    if (!$cek) {
        $_SESSION['booking_error'] = 'Teknisi yang dipilih sudah tidak tersedia. Silakan pilih teknisi lain.';
        $simpan_lama();
    }
}

$no_booking = "BK-" . date("ymdHis");

if (!save_booking($conn, $no_booking, $nama, $telepon, $service_id, $technician_id, $alamat, $tanggal, $jam, $keluhan)) {
    $_SESSION['booking_error'] = 'Gagal menyimpan permintaan booking. Silakan coba lagi.';
    $simpan_lama();
}

if ($technician_id > 0) {
    mark_technician_busy($conn, $technician_id);
}

$teknisi = $technician_id > 0 ? is_technician_available($conn, $technician_id) : null;
$nama_teknisi = $teknisi['technician_name'] ?? 'Pilih otomatis';

if (!$teknisi && $technician_id > 0) {
    $query = mysqli_query($conn, "SELECT technician_name FROM technicians WHERE technician_id = " . (int)$technician_id);
    $row = mysqli_fetch_assoc($query);
    $nama_teknisi = $row['technician_name'] ?? 'Teknisi';
}

$_SESSION['booking_sukses'] = [
    'kode'     => $no_booking,
    'nama'     => $nama,
    'teknisi'  => $nama_teknisi,
    'layanan'  => $service['service_name'],
    'jadwal'   => date('d/m/Y', strtotime($tanggal)) . ', ' . substr($jam, 0, 5),
];

header("Location: " . $tujuan);
exit;
