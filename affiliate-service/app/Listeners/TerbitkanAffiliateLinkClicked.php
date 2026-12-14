<?php

namespace App\Listeners;

use App\Events\AffiliateLinkClicked;
use App\Messaging\RabbitPublisher;

class TerbitkanAffiliateLinkClicked
{
    public function __construct(
        private RabbitPublisher $publisher
    ) {
    }

    public function handle(AffiliateLinkClicked $event): void
    {
        $this->publisher->publish(
            $event->payload(),
            config('rabbitmq.click_queue'),
            config('rabbitmq.click_routing_key'),
            'AffiliateLinkClicked'
        );
    }
}
