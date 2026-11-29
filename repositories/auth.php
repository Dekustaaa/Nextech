<?php

function get_user_by_email($conn, $email) {
    
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email=? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $row;
}

function register_user($conn, $nama, $email, $password) {
    
    $stmt = mysqli_prepare($conn, "INSERT INTO users (role_id, full_name, email, password_hash) VALUES (2, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $password);
    $ok = mysqli_stmt_execute($stmt);
    $id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
    if ($ok) {
        
        $stmt2 = mysqli_prepare($conn, "INSERT INTO user_profiles (user_id) VALUES (?)");
        mysqli_stmt_bind_param($stmt2, "i", $id);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_close($stmt2);
    }
    return $ok;
}

function get_user_by_id($conn, $id) {
    $id = (int)$id;
    $query = mysqli_query($conn, "SELECT * FROM users WHERE user_id = $id");
    return mysqli_fetch_assoc($query);
}

function update_account($conn, $id, $nama, $email, $telepon, $password) {
    $id = (int)$id;
    
    if ($password != "") {
        $stmt = mysqli_prepare($conn, "UPDATE users SET full_name=?, email=?, phone_number=?, password_hash=? WHERE user_id=?");
        mysqli_stmt_bind_param($stmt, "ssssi", $nama, $email, $telepon, $password, $id);
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE users SET full_name=?, email=?, phone_number=? WHERE user_id=?");
        mysqli_stmt_bind_param($stmt, "sssi", $nama, $email, $telepon, $id);
    }
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function require_admin() {
    
    if (!isset($_SESSION["user_id"]) || ($_SESSION["role_id"] ?? 0) != 1) {
        
        header("Location: /PWL-SAS/views/admin/login.php");
        exit;
    }
}

function require_login() {
    
    if (!isset($_SESSION["user_id"])) {
        
        $_SESSION["auth_pesan"] = "Silakan login dulu untuk mengakses halaman ini.";
        header("Location: /PWL-SAS/views/auth/login.php");
        exit;
    }
}
