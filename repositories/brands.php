<?php


function get_brands($conn) {
    $query = mysqli_query($conn, "SELECT * FROM brands ORDER BY brand_name ASC");
    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }
    return $data;
}

function get_brands_by_category($conn, $category_id) {
    $category_id = (int)$category_id;
    
    $sql = "SELECT b.*
            FROM brands b
            INNER JOIN category_brands cb ON b.brand_id = cb.brand_id
            WHERE cb.category_id = $category_id
            ORDER BY b.brand_id ASC";
    $query = mysqli_query($conn, $sql);
    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }
    return $data;
}

function get_brand_by_slug($conn, $slug) {
    $slug = trim($slug);
    if ($slug === "") {
        return null;
    }
    
    $stmt = mysqli_prepare($conn, "SELECT * FROM brands WHERE brand_slug = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $slug);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $row;
}


function get_categories_with_brands($conn) {
    $sql = "SELECT c.*, b.brand_id, b.brand_name, b.brand_slug
            FROM categories c
            LEFT JOIN category_brands cb ON c.category_id = cb.category_id
            LEFT JOIN brands b ON cb.brand_id = b.brand_id
            ORDER BY c.category_id ASC, b.brand_id ASC";
    $query = mysqli_query($conn, $sql);
    $data = [];

    
    
    while ($row = mysqli_fetch_assoc($query)) {
        $id = (int)$row['category_id'];
        if (!isset($data[$id])) {
            $data[$id] = [
                'category_id'    => $id,
                'category_name'  => $row['category_name'],
                'cat_description'=> $row['cat_description'],
                'image'          => $row['image'],
                'brands'         => [],
            ];
        }
        if (!empty($row['brand_id'])) {
            $data[$id]['brands'][] = [
                'brand_id'   => (int)$row['brand_id'],
                'brand_name' => $row['brand_name'],
                'brand_slug' => $row['brand_slug'],
            ];
        }
    }

    return array_values($data);
}


function get_categories_by_brand($conn, $slug) {
    
    $brand = get_brand_by_slug($conn, $slug);
    if (!$brand) {
        return [];
    }
    $brand_id = (int)$brand['brand_id'];
    $sql = "SELECT c.*
            FROM categories c
            INNER JOIN category_brands cb ON c.category_id = cb.category_id
            WHERE cb.brand_id = $brand_id
            ORDER BY c.category_id ASC";
    $query = mysqli_query($conn, $sql);
    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }
    return $data;
}
