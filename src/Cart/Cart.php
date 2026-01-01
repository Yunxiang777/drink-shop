<?php

namespace App\Cart;

class Cart
{

    private array $items = [];

    public function add(string $sku, int $qty = 1): void
    {
        $this->items[] = new CartItem($sku, $qty);
    }

    public function getItems(): array
    {
        return $this->items;
    }
}
