<?php

namespace Enums;

enum CountryEnum : string
{
    case EGYPT = "EG";
    case SAUDIARABIA = "SA";
    case UnitedArabEmirates = "AE";

    public static function getTax(self $value) : float 
    {
        return match ($value) {
            self::EGYPT => 0.14,
            self::SAUDIARABIA => 0.15,
            self::UnitedArabEmirates => 0.05,
            default => 0.10
        };
    }

    public function getShippingPrice(bool $express, string $city): float
    {
        return match ($this) {
            self::EGYPT => ($express ? 80 : 40) - (
                $city === "Cairo" || $city === "Giza" ? 10 : 0
            ),
            self::SAUDIARABIA, self::UnitedArabEmirates => $express ? 250 : 150,
        };
    }
}

