<?php

namespace App\Contract;

interface Drink
{
    public function getName(): string;
    public function getPrice(): int;
}
