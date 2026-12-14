<?php

namespace App\Listeners;

use App\Events\CreatorIdentityTerdaftar;
use App\Messaging\RabbitPublisher;

class TerbitkanCreatorIdentityTerdaftar
{
    public function __construct(
        private RabbitPublisher $publisher
    ) {
    }

    public function handle(CreatorIdentityTerdaftar $event): void
    {
        $this->publisher->publish(
            $event->payload(),
            config('rabbitmq.identity_queue'),
            config('rabbitmq.identity_routing_key'),
            'CreatorIdentityTerdaftar'
        );
    }
}
