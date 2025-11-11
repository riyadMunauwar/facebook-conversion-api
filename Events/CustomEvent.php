<?php

declare(strict_types=1);

namespace Riyad\FacebookConversionApi\Events;

use Riyad\FacebookConversionApi\Exceptions\ValidationException;

final class CustomEvent extends Event
{
    private string $customEventName;

    public function __construct(string $eventName)
    {
        if (empty($eventName)) {
            throw new ValidationException('Custom event name cannot be empty');
        }
        $this->customEventName = $eventName;
        parent::__construct();
    }

    public function getEventName(): string
    {
        return $this->customEventName;
    }
}