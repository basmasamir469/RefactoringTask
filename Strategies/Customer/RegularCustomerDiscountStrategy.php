<?php

namespace Strategies\Customer;

use Enums\CustomerTypeEnum;
use Models\Customer;

class RegularCustomerDiscountStrategy implements DiscountStrategy
{
    private const DISCOUNT_THRESHOLD = 500;

    public function calculateDiscount(float $amount , Customer $customer)
    {
        $discount = 0;
        if ($amount > self::DISCOUNT_THRESHOLD) {
               $discount = $amount * CustomerTypeEnum::getDiscountPercentage($customer->type);
          }
        return $discount;
    }
}
