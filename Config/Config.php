<?php

declare(strict_types=1);

namespace Riyad\FacebookConversionApi\Config;

final class Config
{
    private string $accessToken;
    private string $pixelId;
    private bool $testMode;
    private ?string $testEventCode;
    private int $timeout;
    private string $apiVersion;

    public function __construct(
        string $accessToken,
        string $pixelId,
        bool $testMode = false,
        ?string $testEventCode = null,
        int $timeout = 30,
        string $apiVersion = 'v21.0'
    ) {
        $this->accessToken = $accessToken;
        $this->pixelId = $pixelId;
        $this->testMode = $testMode;
        $this->testEventCode = $testEventCode;
        $this->timeout = $timeout;
        $this->apiVersion = $apiVersion;
    }

    public function getAccessToken(): string
    {
        return $this->accessToken;
    }

    public function getPixelId(): string
    {
        return $this->pixelId;
    }

    public function isTestMode(): bool
    {
        return $this->testMode;
    }

    public function getTestEventCode(): ?string
    {
        return $this->testEventCode;
    }

    public function getTimeout(): int
    {
        return $this->timeout;
    }

    public function getApiVersion(): string
    {
        return $this->apiVersion;
    }

    public function getApiUrl(): string
    {
        return "https://graph.facebook.com/{$this->apiVersion}/{$this->pixelId}/events";
    }
}