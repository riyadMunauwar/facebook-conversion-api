<?php

declare(strict_types=1);

namespace Riyad\FacebookConversionApi\ValueObjects;

final class UserData
{
    private ?string $email = null;
    private ?string $phone = null;
    private ?string $firstName = null;
    private ?string $lastName = null;
    private ?string $city = null;
    private ?string $state = null;
    private ?string $zipCode = null;
    private ?string $country = null;
    private ?string $externalId = null;
    private ?string $clientIpAddress = null;
    private ?string $clientUserAgent = null;
    private ?string $fbp = null;
    private ?string $fbc = null;

    public function setEmail(string $email): self
    {
        $this->email = $this->hashData($email);
        return $this;
    }

    public function setPhone(string $phone): self
    {
        $this->phone = $this->hashData($phone);
        return $this;
    }

    public function setFirstName(string $firstName): self
    {
        $this->firstName = $this->hashData($firstName);
        return $this;
    }

    public function setLastName(string $lastName): self
    {
        $this->lastName = $this->hashData($lastName);
        return $this;
    }

    public function setCity(string $city): self
    {
        $this->city = $this->hashData($city);
        return $this;
    }

    public function setState(string $state): self
    {
        $this->state = $this->hashData($state);
        return $this;
    }

    public function setZipCode(string $zipCode): self
    {
        $this->zipCode = $this->hashData($zipCode);
        return $this;
    }

    public function setCountry(string $country): self
    {
        $this->country = $this->hashData($country);
        return $this;
    }

    public function setExternalId(string $externalId): self
    {
        $this->externalId = $this->hashData($externalId);
        return $this;
    }

    public function setClientIpAddress(string $ip): self
    {
        $this->clientIpAddress = $ip;
        return $this;
    }

    public function setClientUserAgent(string $userAgent): self
    {
        $this->clientUserAgent = $userAgent;
        return $this;
    }

    public function setFbp(string $fbp): self
    {
        $this->fbp = $fbp;
        return $this;
    }

    public function setFbc(string $fbc): self
    {
        $this->fbc = $fbc;
        return $this;
    }

    public function toArray(): array
    {
        return array_filter([
            'em' => $this->email,
            'ph' => $this->phone,
            'fn' => $this->firstName,
            'ln' => $this->lastName,
            'ct' => $this->city,
            'st' => $this->state,
            'zp' => $this->zipCode,
            'country' => $this->country,
            'external_id' => $this->externalId,
            'client_ip_address' => $this->clientIpAddress,
            'client_user_agent' => $this->clientUserAgent,
            'fbp' => $this->fbp,
            'fbc' => $this->fbc,
        ], fn($value) => $value !== null);
    }

    private function hashData(string $data): string
    {
        return hash('sha256', strtolower(trim($data)));
    }
}