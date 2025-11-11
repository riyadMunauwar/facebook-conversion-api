<?php

declare(strict_types=1);

namespace Riyad\FacebookConversionApi\Events;

use Riyad\FacebookConversionApi\Events\Event;

final class InitiateCheckoutEvent extends Event
{
    public function getEventName(): string
    {
        return 'InitiateCheckout';
    }
}