<?php

namespace App\Drink;

use App\Contract\Drink;

class MilkTea implements Drink
{
    public function getName(): string
    {
        return 'MilkTea';
    }

    public function getPrice(): int
    {
        return 50;
    }
}
