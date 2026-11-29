<?php

function init_cart() {
    
    if (!isset($_SESSION["cart"])) {
        $_SESSION["cart"] = [];
    }
    if (!isset($_SESSION["services"])) {
        $_SESSION["services"] = [];
    }
}

function get_cart_items($conn) {
    $content = [];
    foreach ($_SESSION["cart"] as $id => $count) {
        $id = (int)$id;
        
        $products = get_product_by_id($conn, $id);
        if (!$products) {
            continue;
        }
        
        $subtotal = $products["price"] * $count;
        $content[] = [
            "type" => "product",
            "id" => $id,
            "name" => $products["product_name"],
            "description" => $products["description"],
            "gambar" => $products["url"],
            "price" => $products["price"],
            "qty" => $count,
            "subtotal" => $subtotal
        ];
    }
    foreach ($_SESSION["services"] as $id => $count) {
        $id = (int)$id;
        
        $services = get_service_by_id($conn, $id);
        if (!$services) {
            continue;
        }
        $subtotal = $services["base_price"] * $count;
        $content[] = [
            "type" => "services",
            "id" => $id,
            "name" => $services["service_name"],
            "description" => $services["description"],
            "gambar" => "",
            "price" => $services["base_price"],
            "qty" => $count,
            "subtotal" => $subtotal
        ];
    }
    return $content;
}

function calculate_cart($content) {
    $products = 0;
    $services = 0;
    $product_count = 0;
    $service_count = 0;
    
    foreach ($content as $item) {
        if ($item["type"] == "product") {
            $products += $item["subtotal"];
            $product_count++;
        } else {
            $services += $item["subtotal"];
            $service_count++;
        }
    }
    return [
        "product" => $products,
        "services" => $services,
        "total" => $products + $services,
        "product_count" => $product_count,
        "service_count" => $service_count
    ];
}
