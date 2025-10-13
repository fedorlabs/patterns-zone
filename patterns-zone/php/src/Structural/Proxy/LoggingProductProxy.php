<?php

namespace PatternsZone\Structural\Proxy;

use PatternsZone\Structural\Proxy\ProductProxy\LoggingProductProxy as BaseLoggingProductProxy;

/**
 * Демонстрационный класс для Proxy Pattern
 */
class LoggingProductProxy
{
    private BaseLoggingProductProxy $proxy;

    public function __construct(string $sku)
    {
        $this->proxy = new BaseLoggingProductProxy($sku);
    }

    public function getName(): string
    {
        return $this->proxy->getName();
    }

    public function getPrice(): float
    {
        return $this->proxy->getPrice();
    }

    public function getDescription(): string
    {
        return $this->proxy->getDescription();
    }

    public function getSku(): string
    {
        return $this->proxy->getSku();
    }

    public function getStock(): int
    {
        return $this->proxy->getStock();
    }

    public function isInStock(): bool
    {
        return $this->proxy->isInStock();
    }

    public function getType(): string
    {
        return $this->proxy->getType();
    }

    public function getDetails(): array
    {
        return $this->proxy->getDetails();
    }

    public function getAccessLog(): array
    {
        return $this->proxy->getAccessLog();
    }
}
