<?php

namespace Models;

class Log
{
    public function __construct(
        public string $type,
        public string $message
    ) {}
}
