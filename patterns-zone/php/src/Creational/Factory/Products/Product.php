<?php

declare(strict_types=1);

namespace PatternsZone\Creational\Factory\Products;

/**
 * Abstract Product Class.
 *
 * Базовый класс для всех продуктов в интернет-магазине.
 */
abstract class Product
{
    protected string $name;

    protected float $price;

    protected string $description;

    protected string $sku;

    protected int $stock;

    public function __construct(string $name, float $price, string $description, string $sku = '')
    {
        $this->name = $name;
        $this->price = $price;
        $this->description = $description;
        $this->sku = $sku ?: $this->generateSku();
        $this->stock = 0;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getSku(): string
    {
        return $this->sku;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function setStock(int $stock): void
    {
        $this->stock = $stock;
    }

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    abstract public function getType(): string;

    abstract public function getDetails(): array;

    private function generateSku(): string
    {
        return strtoupper(substr(md5($this->name . time()), 0, 8));
    }
}
