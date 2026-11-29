<?php

function get_categories($conn) {
    $query = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_id ASC");
    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }
    return $data;
}

function get_category_by_id($conn, $id) {
    
    $id = (int)$id;
    $query = mysqli_query($conn, "SELECT * FROM categories WHERE category_id = $id");
    return mysqli_fetch_assoc($query);
}

function save_category($conn, $nama, $deskripsi, $image) {
    
    $stmt = mysqli_prepare($conn, "INSERT INTO categories (category_name, cat_description, image) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $nama, $deskripsi, $image);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function update_category($conn, $id, $nama, $deskripsi, $image) {
    
    $id = (int)$id;
    $stmt = mysqli_prepare($conn, "UPDATE categories SET category_name=?, cat_description=?, image=? WHERE category_id=?");
    mysqli_stmt_bind_param($stmt, "sssi", $nama, $deskripsi, $image, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function delete_category($conn, $id) {
    
    $id = (int)$id;
    $stmt = mysqli_prepare($conn, "DELETE FROM categories WHERE category_id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}
