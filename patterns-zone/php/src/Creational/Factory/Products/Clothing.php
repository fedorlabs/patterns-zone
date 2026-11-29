<?php

declare(strict_types=1);

namespace PatternsZone\Creational\Factory\Products;

/**
 * Concrete Product - Clothing.
 */
class Clothing extends Product
{
    private string $size;

    private string $color;

    private string $material;

    public function __construct(string $name, float $price, string $description, string $size, string $color, string $material)
    {
        parent::__construct($name, $price, $description);
        $this->size = $size;
        $this->color = $color;
        $this->material = $material;
    }

    public function getType(): string
    {
        return 'clothing';
    }

    public function getDetails(): array
    {
        return [
            'size' => $this->size,
            'color' => $this->color,
            'material' => $this->material,
        ];
    }

    public function getSize(): string
    {
        return $this->size;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function getMaterial(): string
    {
        return $this->material;
    }
}
