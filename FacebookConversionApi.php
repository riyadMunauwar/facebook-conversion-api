<?php

declare(strict_types=1);

namespace Riyad\FacebookConversionApi;

use Riyad\FacebookConversionApi\Client\HttpClient;
use Riyad\FacebookConversionApi\Config\Config;
use Riyad\FacebookConversionApi\Events\Event;
use Riyad\FacebookConversionApi\Exceptions\ValidationException;
use Riyad\FacebookConversionApi\ValueObjects\UserData;

final class FacebookConversionApi
{
    private Config $config;
    private HttpClient $httpClient;
    private ?UserData $defaultUserData = null;

    public function __construct(Config $config, ?HttpClient $httpClient = null)
    {
        $this->config = $config;
        $this->httpClient = $httpClient ?? new HttpClient();
    }

    public function setDefaultUserData(UserData $userData): self
    {
        $this->defaultUserData = $userData;
        return $this;
    }

    public function sendEvent(Event $event): array
    {
        $this->mergeDefaultUserData($event);
        $event->validate();

        return $this->send([$event]);
    }

    public function sendEvents(array $events): array
    {
        if (empty($events)) {
            throw new ValidationException('Events array cannot be empty');
        }

        foreach ($events as $event) {
            if (!$event instanceof Event) {
                throw new ValidationException('All items must be instances of Event');
            }
            $this->mergeDefaultUserData($event);
            $event->validate();
        }

        return $this->send($events);
    }

    private function send(array $events): array
    {
        $payload = [
            'data' => array_map(fn(Event $event) => $event->toArray(), $events),
        ];

        if ($this->config->isTestMode() && $this->config->getTestEventCode()) {
            $payload['test_event_code'] = $this->config->getTestEventCode();
        }

        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->config->getAccessToken(),
        ];

        return $this->httpClient->post(
            $this->config->getApiUrl(),
            $payload,
            $headers,
            $this->config->getTimeout()
        );
    }

    private function mergeDefaultUserData(Event $event): void
    {
        if ($this->defaultUserData === null) {
            return;
        }

        $defaultData = $this->defaultUserData->toArray();
        $eventUserData = $event->getUserData();
        $eventData = $eventUserData->toArray();

        foreach ($defaultData as $key => $value) {
            if (!isset($eventData[$key])) {
                $method = $this->getSetterMethod($key);
                if (method_exists($eventUserData, $method)) {
                    $eventUserData->$method($value);
                }
            }
        }
    }

    private function getSetterMethod(string $key): string
    {
        $mapping = [
            'em' => 'setEmail',
            'ph' => 'setPhone',
            'fn' => 'setFirstName',
            'ln' => 'setLastName',
            'ct' => 'setCity',
            'st' => 'setState',
            'zp' => 'setZipCode',
            'country' => 'setCountry',
            'external_id' => 'setExternalId',
            'client_ip_address' => 'setClientIpAddress',
            'client_user_agent' => 'setClientUserAgent',
            'fbp' => 'setFbp',
            'fbc' => 'setFbc',
        ];

        return $mapping[$key] ?? '';
    }
}