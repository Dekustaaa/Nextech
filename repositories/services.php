<?php

function get_services($conn) {
    
    $query = mysqli_query($conn, "SELECT * FROM services ORDER BY service_id ASC");
    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }
    return $data;
}

function get_service_by_id($conn, $id) {
    
    $id = (int)$id;
    $query = mysqli_query($conn, "SELECT * FROM services WHERE service_id = $id");
    return mysqli_fetch_assoc($query);
}
