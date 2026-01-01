<?php

namespace App\Factory;

use App\Contract\Drink;
use App\Drink\MilkTea;
use App\Drink\GreenTea;
use App\Drink\Coffee;
use Exception;

class DrinkFactory
{

    public static function create(string $sku): Drink
    {
        return match ($sku) {
            'milk_tea'  => new MilkTea(),
            'green_tea' => new GreenTea(),
            'coffee'    => new Coffee(),
            default     => throw new Exception('未知的飲料'),
        };
    }
}
