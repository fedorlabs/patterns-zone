<?php

declare(strict_types=1);

namespace PatternsZone\Creational\Factory\Products;

/**
 * Concrete Product - Electronics.
 */
class Electronics extends Product
{
    private string $brand;

    private string $model;

    private int $warranty; // months

    public function __construct(string $name, float $price, string $description, string $brand, string $model, int $warranty)
    {
        parent::__construct($name, $price, $description);
        $this->brand = $brand;
        $this->model = $model;
        $this->warranty = $warranty;
    }

    public function getType(): string
    {
        return 'electronics';
    }

    public function getDetails(): array
    {
        return [
            'brand' => $this->brand,
            'model' => $this->model,
            'warranty' => $this->warranty,
        ];
    }

    public function getBrand(): string
    {
        return $this->brand;
    }

    public function getModel(): string
    {
        return $this->model;
    }

    public function getWarranty(): int
    {
        return $this->warranty;
    }
}
