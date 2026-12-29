<?php

namespace Strategies\Customer;

use Enums\CustomerTypeEnum;
use Models\Customer;

class GoldCustomerDiscountStrategy implements DiscountStrategy
{
    private const LONG_TERM_CUSTOMER_YEARS = 5;
    private const LONG_TERM_CUSTOMER_DISCOUNT_PERCENTAGE = 0.02;

     public function calculateDiscount(float $amount , Customer $customer)
     {
         $discount = $amount * CustomerTypeEnum::getDiscountPercentage($customer->type);

         if ((int) date('Y') - $customer->joinedYear > self::LONG_TERM_CUSTOMER_YEARS) {
             $discount = $discount + $amount * self::LONG_TERM_CUSTOMER_DISCOUNT_PERCENTAGE;
         }
         return $discount;
     }
}
