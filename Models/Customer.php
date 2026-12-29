<?php

namespace Models;

use Enums\CountryEnum;
use Enums\CustomerTypeEnum;
use Models\Order;

class Customer
{
    public array $orders = []; 
    public int $points = 0;

    public function __construct(
        public string $name,
        public CustomerTypeEnum $type, 
        public string $email,
        public string $street,
        public string $city,
        public CountryEnum $country,
        public string $zip,
        public int $joinedYear
    ) {}
}