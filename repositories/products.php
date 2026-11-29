<?php

function get_products($conn) {
    
    $sql = "SELECT products.*, categories.category_name, categories.image, categories.cat_description,
                   brands.brand_name, brands.brand_slug
            FROM products
            LEFT JOIN categories ON products.category_id = categories.category_id
            LEFT JOIN brands ON products.brand_id = brands.brand_id
            ORDER BY products.product_id ASC";
    $result = mysqli_query($conn, $sql);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

function get_product_by_id($conn, $id) {
    
    $id = (int)$id;
    $sql = "SELECT products.*, categories.category_name, categories.image, categories.cat_description,
                   brands.brand_name, brands.brand_slug
            FROM products
            LEFT JOIN categories ON products.category_id = categories.category_id
            LEFT JOIN brands ON products.brand_id = brands.brand_id
            WHERE products.product_id = $id";
    $query = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($query);
}

function get_products_by_keyword($conn, $keyword) {
    $keyword = trim($keyword);
    if ($keyword === "") {
        return get_products($conn);
    }
    
    $like = "%" . $keyword . "%";
    $stmt = mysqli_prepare($conn, "SELECT products.*, categories.category_name, categories.image, categories.cat_description,
                   brands.brand_name, brands.brand_slug
            FROM products
            LEFT JOIN categories ON products.category_id = categories.category_id
            LEFT JOIN brands ON products.brand_id = brands.brand_id
            WHERE products.product_name LIKE ? OR products.description LIKE ? OR categories.category_name LIKE ? OR brands.brand_name LIKE ?
            ORDER BY products.product_id ASC");
    mysqli_stmt_bind_param($stmt, "ssss", $like, $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $data;
}

function get_products_by_category($conn, $category, $brand_slug = "") {
    $category = (int)$category;
    $brand_slug = trim($brand_slug);

    
    $sql = "SELECT products.*, categories.category_name, categories.image, categories.cat_description,
                   brands.brand_name, brands.brand_slug
            FROM products
            LEFT JOIN categories ON products.category_id = categories.category_id
            LEFT JOIN brands ON products.brand_id = brands.brand_id
            WHERE products.category_id = ?";
    if ($brand_slug !== "") {
        $sql .= " AND brands.brand_slug = ?";
    }
    $sql .= " ORDER BY products.product_id ASC";

    $stmt = mysqli_prepare($conn, $sql);
    if ($brand_slug !== "") {
        mysqli_stmt_bind_param($stmt, "is", $category, $brand_slug);
    } else {
        mysqli_stmt_bind_param($stmt, "i", $category);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $data;
}

function delete_product($conn, $id) {
    $id = (int)$id;
    $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE product_id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function get_products_by_budget($conn, $budget, $category) {
    
    $budget = (int)$budget;
    $category = (int)$category;
    if ($category > 0) {
        $sql = "SELECT * FROM products WHERE price <= $budget AND category_id = $category ORDER BY price DESC";
    } else {
        $sql = "SELECT * FROM products WHERE price <= $budget ORDER BY price DESC";
    }
    $query = mysqli_query($conn, $sql);
    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }
    return $data;
}

function get_cheapest_products($conn, $category) {
    
    $category = (int)$category;
    if ($category > 0) {
        $sql = "SELECT * FROM products WHERE category_id = $category ORDER BY price ASC LIMIT 1";
    } else {
        $sql = "SELECT * FROM products ORDER BY price ASC LIMIT 1";
    }
    $query = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($query);
}

function save_product($conn, $name, $category, $price, $stock, $description, $url, $badge) {
    
    $category = (int)$category;
    $price = (int)$price;
    $stock = (int)$stock;
    $stmt = mysqli_prepare($conn, "INSERT INTO products (category_id, product_name, price, stock, description, url, badge) VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isiisss", $category, $name, $price, $stock, $description, $url, $badge);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function update_product($conn, $id, $name, $category, $price, $stock, $description, $url, $badge) {
    
    $id = (int)$id;
    $category = (int)$category;
    $price = (int)$price;
    $stock = (int)$stock;
    $stmt = mysqli_prepare($conn, "UPDATE products SET category_id=?, product_name=?, price=?, stock=?, description=?, url=?, badge=? WHERE product_id=?");
    mysqli_stmt_bind_param($stmt, "isiisssi", $category, $name, $price, $stock, $description, $url, $badge, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}
