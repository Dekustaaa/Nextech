<?php
session_start();

$method = htmlspecialchars($_POST['method'] ?? 'Kartu kredit');

$_SESSION['cart']    = [];
$_SESSION['services'] = [];

echo "<script>
    alert('Payment with $method berhasil! Terima kasih.');
    window.location = '../mainpage.php';
</script>";