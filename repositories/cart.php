<?php

function init_cart() {
    
    if (!isset($_SESSION["cart"])) {
        $_SESSION["cart"] = [];
    }
    if (!isset($_SESSION["layanan"])) {
        $_SESSION["layanan"] = [];
    }
}

function get_cart_items($conn) {
    $isi = [];
    foreach ($_SESSION["cart"] as $id => $jumlah) {
        $id = (int)$id;
        
        $produk = get_product_by_id($conn, $id);
        if (!$produk) {
            continue;
        }
        
        $subtotal = $produk["price"] * $jumlah;
        $isi[] = [
            "jenis" => "produk",
            "id" => $id,
            "nama" => $produk["product_name"],
            "deskripsi" => $produk["description"],
            "gambar" => $produk["url"],
            "harga" => $produk["price"],
            "qty" => $jumlah,
            "subtotal" => $subtotal
        ];
    }
    foreach ($_SESSION["layanan"] as $id => $jumlah) {
        $id = (int)$id;
        
        $layanan = get_service_by_id($conn, $id);
        if (!$layanan) {
            continue;
        }
        $subtotal = $layanan["base_price"] * $jumlah;
        $isi[] = [
            "jenis" => "layanan",
            "id" => $id,
            "nama" => $layanan["service_name"],
            "deskripsi" => $layanan["description"],
            "gambar" => "",
            "harga" => $layanan["base_price"],
            "qty" => $jumlah,
            "subtotal" => $subtotal
        ];
    }
    return $isi;
}

function calculate_cart($isi) {
    $produk = 0;
    $layanan = 0;
    $jml_produk = 0;
    $jml_layanan = 0;
    
    foreach ($isi as $item) {
        if ($item["jenis"] == "produk") {
            $produk += $item["subtotal"];
            $jml_produk++;
        } else {
            $layanan += $item["subtotal"];
            $jml_layanan++;
        }
    }
    return [
        "produk" => $produk,
        "layanan" => $layanan,
        "total" => $produk + $layanan,
        "jml_produk" => $jml_produk,
        "jml_layanan" => $jml_layanan
    ];
}
