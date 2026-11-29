<?php

function get_technicians($conn) {
    
    $query = mysqli_query($conn, "SELECT * FROM technicians WHERE status = 'tersedia' ORDER BY rating DESC");
    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }
    return $data;
}

function get_auto_technician($conn) {
    
    $query = mysqli_query($conn, "SELECT * FROM technicians WHERE status = 'tersedia' ORDER BY rating DESC LIMIT 1");
    return mysqli_fetch_assoc($query);
}

function is_technician_available($conn, $id) {
    
    $id = (int)$id;
    $query = mysqli_query($conn, "SELECT * FROM technicians WHERE technician_id = $id AND status = 'tersedia'");
    return mysqli_fetch_assoc($query);
}

function mark_technician_busy($conn, $id) {
    
    $id = (int)$id;
    mysqli_query($conn, "UPDATE technicians SET status = 'sibuk' WHERE technician_id = $id");
}

function mark_technician_available($conn, $id) {
    
    $id = (int)$id;
    mysqli_query($conn, "UPDATE technicians SET status = 'tersedia' WHERE technician_id = $id");
}

function release_idle_technician($conn, $id, $exclude_booking_id = 0) {
    $id = (int)$id;
    $exclude_booking_id = (int)$exclude_booking_id;
    if ($id <= 0) {
        return;
    }
    
    
    $sql = "SELECT COUNT(*) AS count FROM bookings
            WHERE technician_id = $id
            AND booking_id != $exclude_booking_id
            AND status NOT IN ('Completed', 'Cancelled')";
    $query = mysqli_query($conn, $sql);
    if (!$query) {
        return;
    }
    $row = mysqli_fetch_assoc($query);
    if ((int)($row["count"] ?? 0) === 0) {
        mark_technician_available($conn, $id);
    }
}

function get_latest_booking($conn) {
    
    $sql = "SELECT b.no_booking, b.status, b.created_at, s.service_name, t.technician_name
            FROM bookings b
            LEFT JOIN services s ON b.service_id = s.service_id
            LEFT JOIN technicians t ON b.technician_id = t.technician_id
            ORDER BY b.created_at DESC
            LIMIT 5";
    $query = mysqli_query($conn, $sql);
    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }
    return $data;
}

function save_booking($conn, $no_booking, $name, $phone, $service_id, $technician_id, $address, $date, $time, $complaint) {
    
    
    $service_id = (int)$service_id;
    $technician_id = (int)$technician_id;
    if ($technician_id > 0) {
        $stmt = mysqli_prepare($conn, "INSERT INTO bookings (no_booking, customer_name, phone, service_id, technician_id, address, tanggal, jam, keluhan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssiissss", $no_booking, $name, $phone, $service_id, $technician_id, $address, $date, $time, $complaint);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO bookings (no_booking, customer_name, phone, service_id, technician_id, address, tanggal, jam, keluhan) VALUES (?, ?, ?, ?, NULL, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssissss", $no_booking, $name, $phone, $service_id, $address, $date, $time, $complaint);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }
}

function time_ago($time) {
    
    $difference = time() - strtotime($time);
    if ($difference < 60) {
        return "New saja";
    }
    if ($difference < 3600) {
        return floor($difference / 60) . " menit lalu";
    }
    if ($difference < 86400) {
        return floor($difference / 3600) . " time lalu";
    }
    return floor($difference / 86400) . " hari lalu";
}
