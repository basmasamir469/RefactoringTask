<?php

namespace Models;

use DateTime;
use Models\Customer;
use Models\Item;

class Order
{
    
    public function __construct(public float $total,
    public array $items,
    public DateTime $date)
    {
    }
}
