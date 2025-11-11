<?php

declare(strict_types=1);

namespace Riyad\FacebookConversionApi\ValueObjects;

final class CustomData
{
    private ?float $value = null;
    private ?string $currency = null;
    private ?string $contentName = null;
    private ?string $contentCategory = null;
    private array $contentIds = [];
    private array $contents = [];
    private ?string $contentType = null;
    private ?string $orderId = null;
    private ?string $predictedLtv = null;
    private ?int $numItems = null;
    private ?string $searchString = null;
    private ?string $status = null;

    public function setValue(float $value): self
    {
        $this->value = $value;
        return $this;
    }

    public function setCurrency(string $currency): self
    {
        $this->currency = strtoupper($currency);
        return $this;
    }

    public function setContentName(string $contentName): self
    {
        $this->contentName = $contentName;
        return $this;
    }

    public function setContentCategory(string $contentCategory): self
    {
        $this->contentCategory = $contentCategory;
        return $this;
    }

    public function setContentIds(array $contentIds): self
    {
        $this->contentIds = $contentIds;
        return $this;
    }

    public function setContents(array $contents): self
    {
        $this->contents = $contents;
        return $this;
    }

    public function setContentType(string $contentType): self
    {
        $this->contentType = $contentType;
        return $this;
    }

    public function setOrderId(string $orderId): self
    {
        $this->orderId = $orderId;
        return $this;
    }

    public function setPredictedLtv(string $predictedLtv): self
    {
        $this->predictedLtv = $predictedLtv;
        return $this;
    }

    public function setNumItems(int $numItems): self
    {
        $this->numItems = $numItems;
        return $this;
    }

    public function setSearchString(string $searchString): self
    {
        $this->searchString = $searchString;
        return $this;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function toArray(): array
    {
        return array_filter([
            'value' => $this->value,
            'currency' => $this->currency,
            'content_name' => $this->contentName,
            'content_category' => $this->contentCategory,
            'content_ids' => !empty($this->contentIds) ? $this->contentIds : null,
            'contents' => !empty($this->contents) ? $this->contents : null,
            'content_type' => $this->contentType,
            'order_id' => $this->orderId,
            'predicted_ltv' => $this->predictedLtv,
            'num_items' => $this->numItems,
            'search_string' => $this->searchString,
            'status' => $this->status,
        ], fn($value) => $value !== null);
    }
}