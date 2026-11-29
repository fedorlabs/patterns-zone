<?php

declare(strict_types=1);

namespace PatternsZone\Creational\Factory;

use PatternsZone\Creational\Factory\Products\Book;
use PatternsZone\Creational\Factory\Products\Clothing;
use PatternsZone\Creational\Factory\Products\Electronics;
use PatternsZone\Creational\Factory\Products\Product;

/**
 * Factory Pattern - Product Factory.
 *
 * Создает различные типы продуктов без указания их конкретных классов.
 * Полезно для расширения типов продуктов без изменения существующего кода.
 */
class ProductFactory
{
    public static function createProduct(string $type, array $data): Product
    {
        return match ($type) {
            'book' => new Book(
                $data['name'],
                $data['price'],
                $data['description'],
                $data['author'] ?? '',
                $data['isbn'] ?? '',
                $data['pages'] ?? 0,
            ),
            'electronics' => new Electronics(
                $data['name'],
                $data['price'],
                $data['description'],
                $data['brand'] ?? '',
                $data['model'] ?? '',
                $data['warranty'] ?? 12,
            ),
            'clothing' => new Clothing(
                $data['name'],
                $data['price'],
                $data['description'],
                $data['size'] ?? '',
                $data['color'] ?? '',
                $data['material'] ?? '',
            ),
            default => throw new \InvalidArgumentException("Unknown product type: {$type}")
        };
    }

    public static function getSupportedTypes(): array
    {
        return ['book', 'electronics', 'clothing'];
    }
}
