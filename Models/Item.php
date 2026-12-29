<?php

namespace Models;

use Enums\CategoryEnum;

class Item
{
    public function __construct(
        public string $sku,
        public string $name,
        public float $price,
        public int $qty,
        public CategoryEnum $category
    ) {}
}
