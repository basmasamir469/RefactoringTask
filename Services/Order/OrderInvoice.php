<?php

namespace Services\Order;

use Models\Customer;

class OrderInvoice
{
    public function __construct(private OrderPrices $order_prices) {}
    public function printInvoice(
        Customer $customer,
        array $items,
        string $couponCode = null,
        bool $express,
        bool $giftWrap

    ): string {
        $out = "INVOICE\n";
        $out .= "{$customer->name}\n";
        $out .= "{$customer->street}, {$customer->city}, {$customer->zip}, {$customer->country->value}\n";
        $out .= "----------------\n";

        foreach ($items as $i) {
            $out .= "{$i->name} x{$i->qty} = " . ($i->price * $i->qty) . "\n";
        }

       // Fixed the subtotal calculation inconsistency by using the calculateTotal method from the OrderPrices class to ensure consistent pricing results.
       
        $prices = $this->order_prices->calculateTotal($customer, $items, $couponCode, $express, $giftWrap);

        $out .= "Items price: {$prices['items_price']} EGP\n";
        $out .= "Discount: -{$prices['discount']} EGP\n";
        $out .= "Price after discount: {$prices['price_after_discount']} EGP\n";
        $out .= "Shipping: {$prices['shipping']} EGP\n";
        $out .= "Subtotal: {$prices['subtotal']} EGP\n";
        $out .= "Tax: {$prices['tax']} EGP\n";
        $out .= "Gift wrap: {$prices['gift_wrap_price']} EGP\n";
        $out .= "TOTAL: {$prices['total']} EGP\n";

        return $out;
    }
}
