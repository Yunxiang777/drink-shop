<?php
session_start();

$cart = $_SESSION['cart'] ?? [];
?>
<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <title>購物車</title>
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

    .item {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .item span {
        font-size: 16px;
    }

    .actions {
        margin-top: 30px;
        display: flex;
        justify-content: space-between;
    }

    .btn {
        display: inline-block;
        text-align: center;
        background: #4f46e5;
        color: #fff;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
    }

    .btn.secondary {
        background: #6b7280;
    }

    .btn:hover {
        opacity: 0.9;
    }

    .empty {
        text-align: center;
        color: #666;
    }
    </style>
</head>

<body>

    <div class="container">
        <h1>🛒 購物車</h1>

        <?php if (empty($cart)): ?>
        <div class="card empty">
            購物車是空的
        </div>
        <?php else: ?>
        <?php foreach ($cart as $sku => $qty): ?>
        <div class="card">
            <div class="item">
                <span>商品代碼：<?= htmlspecialchars($sku) ?></span>
                <span>數量：<?= $qty ?></span>
            </div>
        </div>
        <?php endforeach; ?>

        <div class="actions">
            <a class="btn secondary" href="index.php">← 繼續點餐</a>
            <a class="btn" href="checkout.php">💰 前往結帳</a>
        </div>
        <?php endif; ?>
    </div>

</body>

</html>