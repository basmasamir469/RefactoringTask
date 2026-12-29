<?php

namespace Services\Order;

use Enums\CustomerTypeEnum;
use Models\Customer;

class OrderShippingPrice
{
    private const FREE_SHIPPING_ORDER_TOTAL_THRESHOLD = 1000;
    private const SHIPPING_INCLUDED_WEIGHT = 10;
    private const EXTRA_WEIGHT_SURCHARGE_PER_KG = 5;

    public function calculateShippingPrice(
        Customer $customer,
        bool $express,
        array $items,
        float $total
    ): float {
        if ($total > self::FREE_SHIPPING_ORDER_TOTAL_THRESHOLD && $customer->type != CustomerTypeEnum::REGULAR) {
            return 0;
        }

        $shipping = $customer->country->getShippingPrice($express, $customer->city);
        $weight = 0;

        foreach ($items as $item) {
            $weight += $item->category->getWeightPerItem() * $item->qty;
        }

        if ($weight > self::SHIPPING_INCLUDED_WEIGHT) {
            $shipping += ($weight - self::SHIPPING_INCLUDED_WEIGHT) * self::EXTRA_WEIGHT_SURCHARGE_PER_KG;
        }

        return $shipping;
    }
}
