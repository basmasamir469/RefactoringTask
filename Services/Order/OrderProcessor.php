<?php

namespace Services\Order;

use DateTime;
use Enums\CustomerTypeEnum;
use InvalidArgumentException;
use Models\Customer;
use Models\Log;
use Models\Order;
use Services\Notification\NotificationProcessor;
use Services\Order\OrderPrices;

class OrderProcessor
{
    /** @var Log[] */
    public array $log = [];

    public function __construct(private OrderPrices $order_prices, private NotificationProcessor $notification) {}

    public function process(
        ?Customer $customer,
        array $items,
        ?string $couponCode,
        bool $express,
        bool $giftWrap,
        bool $isTest
    ): float {

        if (!$customer) {
            $this->log[] = new Log('fail', 'No customer');
            throw new InvalidArgumentException('Customer not found');
        }

        if (count($items) == 0) {
            $this->log[] = new Log('fail', 'No items');
            throw new InvalidArgumentException('Order must contain items');

        }

        $prices = $this->order_prices->calculateTotal($customer, $items, $couponCode, $express, $giftWrap);
        $total = $prices['total'];

        if (!$isTest) {
            $customer->orders[] = new Order($total, $items, DateTime());
                 
            $customer->points = $customer->type->getCustomerPoints($customer->points, $total);

            $message = "Hi {$customer->name}, your total is {$total} EGP. Shipping to {$customer->street}, {$customer->city}, {$customer->zip}, {$customer->country}";

            $this->notification->sendEmail(
                $customer->email,
                "Order confirmed",
                $message
            );

            $this->log[] = new Log(
                'success',
                "Order processed for {$customer->email} total={$total}"
            );
        }

        return $total;
    }
}
