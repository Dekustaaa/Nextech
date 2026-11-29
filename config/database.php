<?php

$host = "localhost";
$root = "root";
$pass = "";
$dbname = "techhub";

$conn = mysqli_connect($host, $root, $pass, $dbname);

if (!$conn) {
    die("Koneksi failed: " . mysqli_connect_error());
}
