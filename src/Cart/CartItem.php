<?php

namespace App\Cart;

class CartItem
{
    public function __construct(
        public string $sku,
        public int $qty
    ) {}
}
