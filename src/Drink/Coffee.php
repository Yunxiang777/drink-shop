<?php

namespace App\Drink;

use App\Contract\Drink;

class Coffee implements Drink
{
    public function getName(): string
    {
        return 'Coffee';
    }

    public function getPrice(): int
    {
        return 125;
    }
}
