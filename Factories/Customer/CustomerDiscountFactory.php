<?php

namespace Factories\Customer;

use Enums\CustomerTypeEnum;
use InvalidArgumentException;
use Strategies\Customer\DiscountStrategy;
use Strategies\Customer\EmployeeCustomerDiscountStrategy;
use Strategies\Customer\GoldCustomerDiscountStrategy;
use Strategies\Customer\PlatinumCustomerDiscountStrategy;
use Strategies\Customer\RegularCustomerDiscountStrategy;

class CustomerDiscountFactory
{
    public static function make(CustomerTypeEnum $type): DiscountStrategy
    {
        return match ($type) {
            CustomerTypeEnum::EMPLOYEE => new EmployeeCustomerDiscountStrategy(),
            CustomerTypeEnum::REGULAR => new RegularCustomerDiscountStrategy(),
            CustomerTypeEnum::PLATINUM => new PlatinumCustomerDiscountStrategy(),
            CustomerTypeEnum::GOLD => new GoldCustomerDiscountStrategy(),
            default => throw new InvalidArgumentException(
                'Unsupported Customer type'
            ),
        };
    }
}