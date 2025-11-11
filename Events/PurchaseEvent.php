<?php

declare(strict_types=1);

namespace Riyad\FacebookConversionApi\Events;

use Riyad\FacebookConversionApi\Events\Event;
use Riyad\FacebookConversionApi\Exceptions\ValidationException;

final class PurchaseEvent extends Event
{
    public function getEventName(): string
    {
        return 'Purchase';
    }

    public function validate(): void
    {
        parent::validate();

        if ($this->customData === null) {
            throw new ValidationException('Custom data is required for Purchase event');
        }

        $customDataArray = $this->customData->toArray();

        if (!isset($customDataArray['value']) || !isset($customDataArray['currency'])) {
            throw new ValidationException('Value and currency are required for Purchase event');
        }
    }
}