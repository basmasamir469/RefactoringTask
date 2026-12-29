<?php

namespace Services\Notification;

class NotificationProcessor

{
    public function sendEmail( string $to,
        string $subject,
        string $body     
    ): void 
    {
        echo "EMAIL to={$to} subject={$subject} body={$body}" . PHP_EOL;
    }
}