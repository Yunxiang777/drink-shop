<?php
session_start();

require_once 'src/Contract/Drink.php';
require_once 'src/Drink/MilkTea.php';
require_once 'src/Drink/GreenTea.php';
require_once 'src/Drink/Coffee.php';
require_once 'src/Factory/DrinkFactory.php';
require_once 'src/Service/CheckoutService.php';

use App\Service\CheckoutService;

$cart = $_SESSION['cart'] ?? [];

$service = new CheckoutService();
$result = $service->checkout($cart);

// 結帳完成，清空購物車
$_SESSION['cart'] = [];
?>
<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <title>結帳</title>
    <style>
    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        background: #f5f6f8;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 900px;
        margin: 40px auto;
        padding: 20px;
    }

    h1 {
        text-align: center;
        margin-bottom: 30px;
    }

    .card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 16px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }

    .row {
        display: flex;
        justify-content: space-between;
    }

    .total {
        font-size: 20px;
        font-weight: bold;
        text-align: right;
    }

    .btn {
        display: inline-block;
        background: #16a34a;
        color: #fff;
        padding: 12px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 16px;
        margin-top: 20px;
    }

    .empty {
        text-align: center;
        color: #666;
    }
    </style>
</head>

<body>

    <div class="container">
        <h1>💰 結帳</h1>

        <?php if (empty($result['items'])): ?>
        <div class="card empty">
            購物車是空的
        </div>
        <?php else: ?>
        <?php foreach ($result['items'] as $item): ?>
        <div class="card">
            <div class="row">
                <span><?= $item['name'] ?> × <?= $item['qty'] ?></span>
                <span><?= $item['subtotal'] ?> 元</span>
            </div>
        </div>
        <?php endforeach; ?>

        <div class="card total">
            總金額：<?= $result['total'] ?> 元
        </div>

        <a class="btn" href="index.php">✅ 結帳完成，回首頁</a>
        <?php endif; ?>
    </div>

</body>

</html>