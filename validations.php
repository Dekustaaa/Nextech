<?php



function input_text($data, $key) {
    return trim((string)($data[$key] ?? ""));
}


function input_number($data, $key) {
    return (int)($data[$key] ?? 0);
}


function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}


function validate_phone($phone) {
    return preg_match('/^[0-9+()\-\s]{8,20}$/', $phone) === 1;
}


function validate_date($date) {
    $date = DateTime::createFromFormat("!Y-m-d", $date);
    return $date !== false && $date->format("Y-m-d") === $date;
}


function validate_time($time) {
    return preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $time) === 1;
}


function validate_id($id) {
    return (int)$id > 0;
}


function validate_choice($value, $items) {
    return in_array($value, $items, true);
}


function get_booking_statuses() {
    return ["Menunggu", "Dikonfirmasi", "Completed", "Cancelled"];
}


function get_order_statuses() {
    return ["Pending", "Diproses", "Dikirim", "Completed", "Cancelled"];
}


function get_payment_statuses() {
    return ["Pending", "Lunas", "Failed"];
}




function validate_login($input) {
    $email = input_text($input, "email");
    $password = (string)($input["password"] ?? "");

    if ($email === "" || $password === "") {
        return "Email and password wajib diisi.";
    }
    if (!validate_email($email)) {
        return "Format email no valid.";
    }
    return null;
}


function validate_register($input) {
    $name = input_text($input, "name");
    $email = input_text($input, "email");
    $password = (string)($input["password"] ?? "");

    if ($name === "" || $email === "" || $password === "") {
        return "All kolom wajib diisi.";
    }
    if (!validate_email($email)) {
        return "Format email no valid.";
    }
    if (strlen($password) < 6) {
        return "Password minimal 6 karakter.";
    }
    return null;
}


function validate_profile($input) {
    $name = input_text($input, "name");
    $email = input_text($input, "email");
    $phone = input_text($input, "phone");
    $password = (string)($input["password"] ?? "");

    if ($name === "" || $email === "") {
        return "Name and email wajib diisi.";
    }
    if (!validate_email($email)) {
        return "Format email no valid.";
    }
    if ($phone !== "" && !validate_phone($phone)) {
        return "Format nomor phone no valid.";
    }
    if ($password !== "" && strlen($password) < 6) {
        return "Password minimal 6 karakter.";
    }
    return null;
}


function validate_category($input) {
    $name = input_text($input, "category_name");

    if ($name === "") {
        return "Name category wajib diisi.";
    }
    return null;
}


function validate_product($input) {
    $name = input_text($input, "product_name");
    $category = input_number($input, "category_id");
    $price = input_number($input, "price");
    $stock = input_number($input, "stock");

    if ($name === "" || $category <= 0) {
        return "Name and category wajib diisi.";
    }
    if ($price < 0) {
        return "Price no boleh negatif.";
    }
    if ($stock < 0) {
        return "Stock no boleh negatif.";
    }
    return null;
}


function validate_booking($input, $required_message = "All kolom bertanda wajib harus diisi.") {
    $name = input_text($input, "name");
    $phone = input_text($input, "phone");
    $service_id = input_number($input, "service_id");
    $address = input_text($input, "address");
    $date = input_text($input, "date");
    $time = input_text($input, "time");

    if ($name === "" || $phone === "" || $service_id <= 0 || $address === "" || $date === "" || $time === "") {
        return $required_message;
    }
    if (!validate_date($date)) {
        return "Format date kunjungan no valid.";
    }
    if (!validate_time($time)) {
        return "Format time kunjungan no valid.";
    }
    if ($date < date("Y-m-d")) {
        return "Date kunjungan no boleh in masa lalu.";
    }
    if (!validate_phone($phone)) {
        return "Format nomor phone no valid.";
    }
    return null;
}


function validate_rating($input) {
    $rating = input_number($input, "rating");

    if ($rating < 1 || $rating > 5) {
        return "Choose rating bintang 1 sampai 5.";
    }
    return null;
}


function validate_booking_update($input) {
    $id = input_number($input, "booking_id");
    $technician_id = input_number($input, "technician_id");
    $status = input_text($input, "status");

    if (!validate_id($id)) {
        return "Data booking no valid.";
    }
    if ($technician_id < 0) {
        return "Data technicians no valid.";
    }
    if ($status !== "" && !validate_choice($status, get_booking_statuses())) {
        return "Status booking no valid.";
    }
    return null;
}


function validate_payment($input) {
    $no_order = input_text($input, "no_order");
    $method = input_text($input, "method");
    $total = input_number($input, "total");

    if ($no_order === "") {
        return "Nomor orders no valid.";
    }
    if ($total < 0) {
        return "Total payment no valid.";
    }
    if (!validate_choice($method, ["Kartu kredit", "Transfer bank", "E-wallet"])) {
        return "Method payment no valid.";
    }
    return null;
}


function validate_order_status($input) {
    $id = input_number($input, "order_id");
    $status = input_text($input, "status");
    $payment = input_text($input, "payment_status");

    if (!validate_id($id)) {
        return "Data orders no valid.";
    }
    if ($status !== "" && !validate_choice($status, get_order_statuses())) {
        return "Status orders no valid.";
    }
    if ($payment !== "" && !validate_choice($payment, get_payment_statuses())) {
        return "Status payment no valid.";
    }
    return null;
}
