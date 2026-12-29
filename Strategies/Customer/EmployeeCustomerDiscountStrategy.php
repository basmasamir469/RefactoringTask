<?php

namespace Strategies\Customer;

use Models\Customer;

class EmployeeCustomerDiscountStrategy implements DiscountStrategy
{
    public function calculateDiscount(float $amount , Customer $customer)
    {
        return $amount * 0.3;
    }
}
