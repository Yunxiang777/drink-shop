<?php
session_start();

$sku = $_GET['sku'] ?? null;

if (!$sku) {
    die('沒有商品');
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// 如果已存在就數量 +1
if (isset($_SESSION['cart'][$sku])) {
    $_SESSION['cart'][$sku]++;
} else {
    $_SESSION['cart'][$sku] = 1;
}

header('Location: cart.php');
exit;
