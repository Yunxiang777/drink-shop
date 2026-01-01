<?php

namespace App\Drink;

use App\Contract\Drink;

class GreenTea implements Drink
{
    public function getName(): string
    {
        return 'GreenTea';
    }

    public function getPrice(): int
    {
        return 25;
    }
}
