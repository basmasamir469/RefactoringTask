<?php

namespace Enums;

use Models\Customer;

enum CouponCodeEnum: string
{
    case WELCOME10 = "WELCOME10";
    case BLACKFRIDAY = "BLACKFRIDAY";

    private const WELCOME_DISCOUNT_PERCENTAGE = 0.1;
    private const BLACK_FRIDAY_DISCOUNT_AMOUNT = 50;
    private const BLACK_FRIDAY_MONTH = 11;

    public function calculateDiscountAfterCoupon(
        Customer $customer,
        float $total,
        float $discount
    ): float {
        return match ($this) {
            self::WELCOME10 => count($customer->orders) === 0
                ? $discount + $total * self::WELCOME_DISCOUNT_PERCENTAGE
                : $discount,
            self::BLACKFRIDAY => (int) date('n') === self::BLACK_FRIDAY_MONTH
                ? $discount + self::BLACK_FRIDAY_DISCOUNT_AMOUNT
                : $discount,
        };
    }
}
