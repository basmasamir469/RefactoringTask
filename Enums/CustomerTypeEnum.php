<?php

namespace Enums;

use Models\Customer;

enum CustomerTypeEnum : string
{
    case REGULAR = "regular";
    case GOLD = "gold";
    case PLATINUM = "platinum";
    case EMPLOYEE = "employee";

  public static function getDiscountPercentage(self $value) : float 
   {
    return match ($value) {
           CustomerTypeEnum::REGULAR => 0.02,
           CustomerTypeEnum::PLATINUM => 0.1,
           CustomerTypeEnum::EMPLOYEE => 0.3,
           CustomerTypeEnum::GOLD => 0.05
       };
    }

    public function getCustomerPoints(int $points , float $total) : int {
        return match ($this) {
            self::EMPLOYEE => 0,
            self::GOLD, self::PLATINUM ,self::REGULAR => $points + (int) floor($total / 10),
        };
    }
}

