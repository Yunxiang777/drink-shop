<?php

namespace App\Service;

use App\Factory\DrinkFactory;

class CheckoutService
{
    public function checkout(array $cart): array
    {
        $items = [];
        $total = 0;

        foreach ($cart as $sku => $qty) {
            $drink = DrinkFactory::create($sku);

            $subtotal = $drink->getPrice() * $qty;

            $items[] = [
                'name'     => $drink->getName(),
                'price'    => $drink->getPrice(),
                'qty'      => $qty,
                'subtotal' => $subtotal,
            ];

            $total += $subtotal;
        }

        return [
            'items' => $items,
            'total' => $total,
        ];
    }
}
