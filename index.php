<?php
session_start();
?>
<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <title>飲料店</title>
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

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
        }

        .card h2 {
            margin: 0 0 10px;
            font-size: 20px;
        }

        .card p {
            color: #666;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            text-align: center;
            background: #4f46e5;
            color: #fff;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            transition: background 0.2s;
        }

        .btn:hover {
            background: #4338ca;
        }

        .cart-link {
            display: block;
            margin-top: 30px;
            text-align: center;
            font-weight: bold;
            text-decoration: none;
            color: #4f46e5;
        }

        .cart-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>🧋 飲料店</h1>

        <div class="products">
            <div class="card">
                <h2>奶茶</h2>
                <p>香濃順口的經典奶茶</p>
                <a class="btn" href="add_to_cart.php?sku=milk_tea">加入購物車</a>
            </div>

            <div class="card">
                <h2>綠茶</h2>
                <p>清新回甘的原味綠茶</p>
                <a class="btn" href="add_to_cart.php?sku=green_tea">加入購物車</a>
            </div>

            <div class="card">
                <h2>咖啡</h2>
                <p>提神必備的濃郁咖啡</p>
                <a class="btn" href="add_to_cart.php?sku=coffee">加入購物車</a>
            </div>
        </div>

        <a class="cart-link" href="cart.php">🛒 查看購物車</a>
    </div>

</body>

</html>