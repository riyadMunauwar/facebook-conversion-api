<?php

declare(strict_types=1);

namespace Riyad\FacebookConversionApi\Events;

use Riyad\FacebookConversionApi\Exceptions\ValidationException;
use Riyad\FacebookConversionApi\ValueObjects\UserData;
use Riyad\FacebookConversionApi\ValueObjects\CustomData;

abstract class Event
{
    protected string $eventName;
    protected int $eventTime;
    protected string $eventSourceUrl;
    protected string $actionSource = 'website';
    protected UserData $userData;
    protected ?CustomData $customData = null;
    protected ?string $eventId = null;

    public function __construct()
    {
        $this->eventTime = time();
        $this->userData = new UserData();
        $this->eventId = $this->generateEventId();
    }

    abstract public function getEventName(): string;

    public function setEventTime(int $timestamp): self
    {
        $this->eventTime = $timestamp;
        return $this;
    }

    public function setEventSourceUrl(string $url): self
    {
        $this->eventSourceUrl = $url;
        return $this;
    }

    public function setActionSource(string $actionSource): self
    {
        $this->actionSource = $actionSource;
        return $this;
    }

    public function setUserData(UserData $userData): self
    {
        $this->userData = $userData;
        return $this;
    }

    public function setCustomData(CustomData $customData): self
    {
        $this->customData = $customData;
        return $this;
    }

    public function setEventId(string $eventId): self
    {
        $this->eventId = $eventId;
        return $this;
    }

    public function getUserData(): UserData
    {
        return $this->userData;
    }

    public function getCustomData(): CustomData
    {
        if ($this->customData === null) {
            $this->customData = new CustomData();
        }
        return $this->customData;
    }

    public function validate(): void
    {
        if (empty($this->userData->toArray())) {
            throw new ValidationException('User data is required');
        }
    }

    public function toArray(): array
    {
        $data = [
            'event_name' => $this->getEventName(),
            'event_time' => $this->eventTime,
            'action_source' => $this->actionSource,
            'user_data' => $this->userData->toArray(),
        ];

        if (isset($this->eventSourceUrl)) {
            $data['event_source_url'] = $this->eventSourceUrl;
        }

        if ($this->customData !== null && !empty($this->customData->toArray())) {
            $data['custom_data'] = $this->customData->toArray();
        }

        if ($this->eventId !== null) {
            $data['event_id'] = $this->eventId;
        }

        return $data;
    }

    private function generateEventId(): string
    {
        return uniqid('evt_', true) . '_' . bin2hex(random_bytes(8));
    }
}