<?php

namespace Strategies\Customer;

use Models\Customer;

interface DiscountStrategy
{
    public function calculateDiscount(float $amount , Customer $customer);
}
