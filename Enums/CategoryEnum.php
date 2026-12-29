<?php

namespace Enums;

enum CategoryEnum: string
{
    case ELECTRONICS = "electronics";
    case BOOKS = "books";
    case OTHER = "other";

    public function getWeightPerItem(): float
    {
        return match ($this) {
            self::ELECTRONICS => 2.0,
            self::BOOKS => 0.5,
            self::OTHER => 1.0,
        };
    }
}
