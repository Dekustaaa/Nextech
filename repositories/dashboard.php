<?php

function get_scalar($conn, $sql) {
    
    $query = mysqli_query($conn, $sql);
    $row   = mysqli_fetch_row($query);
    return $row ? (float) $row[0] : 0;
}

function format_rupiah($number) {
    
    return "Rp " . number_format($number, 0, ',', '.');
}

function format_compact($number) {
    
    if ($number >= 1000000000) {
        return "Rp " . number_format($number / 1000000000, 1, ',', '.') . " M";
    }
    if ($number >= 1000000) {
        return "Rp " . number_format($number / 1000000, 1, ',', '.') . " jt";
    }
    return "Rp " . number_format($number, 0, ',', '.');
}

function get_status_color($status) {
    
    if ($status == 'Pending' || $status == 'Menunggu') {
        return 'bg-amber-100 text-amber-700';
    }
    if ($status == 'Dikonfirmasi' || $status == 'Diproses') {
        return 'bg-blue-100 text-blue-700';
    }
    if ($status == 'Dikirim' || $status == 'Completed') {
        return 'bg-emerald-100 text-emerald-700';
    }
    if ($status == 'Cancelled') {
        return 'bg-red-100 text-red-600';
    }
    return 'bg-slate-100 text-slate-600';
}

function total_orders($conn) {
    
    return get_scalar($conn, "SELECT (SELECT COUNT(*) FROM orders) + (SELECT COUNT(*) FROM bookings)");
}

function todays_orders($conn) {
    
    return get_scalar($conn, "SELECT
        (SELECT COUNT(*) FROM orders   WHERE DATE(order_date) = CURDATE()) +
        (SELECT COUNT(*) FROM bookings WHERE DATE(created_at) = CURDATE())");
}

function monthly_revenue($conn) {
    
    return get_scalar($conn, "SELECT COALESCE(SUM(total_amount), 0) FROM orders
                                    WHERE MONTH(order_date) = MONTH(CURDATE())
                                    AND YEAR(order_date) = YEAR(CURDATE())
                                    AND status <> 'Cancelled'");
}

function total_technicians($conn) {
    return get_scalar($conn, "SELECT COUNT(*) FROM technicians");
}

function available_technicians($conn) {
    
    return get_scalar($conn, "SELECT COUNT(*) FROM technicians WHERE status = 'tersedia'");
}

function total_customers($conn) {
    
    return get_scalar($conn, "SELECT COUNT(*) FROM users WHERE role_id = 2");
}

function total_products($conn) {
    return get_scalar($conn, "SELECT COUNT(*) FROM products");
}

function top_products($conn) {
    
    $sql = "SELECT p.product_name, SUM(oi.quantity) AS terjual
            FROM order_items oi
            JOIN products p ON oi.product_id = p.product_id
            GROUP BY p.product_id
            ORDER BY terjual DESC
            LIMIT 1";
    $query = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($query);
}

function latest_orders($conn) {
    
    
    $sql = "(SELECT CONCAT('ORD-', o.order_id) AS kode,
                    u.full_name AS customers,
                    COALESCE((SELECT p.product_name
                              FROM order_items oi
                              JOIN products p ON oi.product_id = p.product_id
                              WHERE oi.order_id = o.order_id
                              LIMIT 1), '-') AS item,
                    o.status AS status,
                    o.total_amount AS total,
                    o.order_date AS time
             FROM orders o
             JOIN users u ON o.user_id = u.user_id)
            UNION ALL
            (SELECT b.no_booking,
                    b.customer_name,
                    s.service_name,
                    b.status,
                    s.base_price,
                    b.created_at
             FROM bookings b
             JOIN services s ON b.service_id = s.service_id)
            ORDER BY time DESC
            LIMIT 5";

    $query = mysqli_query($conn, $sql);
    $data  = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }
    return $data;
}

function popular_services($conn) {
    
    $sql = "SELECT s.service_name, s.base_price, COUNT(b.booking_id) AS booking_count
            FROM services s
            LEFT JOIN bookings b ON s.service_id = b.service_id
            GROUP BY s.service_id
            ORDER BY booking_count DESC
            LIMIT 5";
    $query = mysqli_query($conn, $sql);
    $data  = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }
    return $data;
}

function get_admin($conn) {
    
    $query = mysqli_query($conn, "SELECT full_name, email FROM users WHERE role_id = 1 LIMIT 1");
    return mysqli_fetch_assoc($query);
}