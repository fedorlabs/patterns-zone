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
 * Creates various product types without specifying their concrete classes.
 * Useful for adding product types without changing existing code.
 */
class ProductFactory
{
    /**
     * @param array<string, mixed> $data
     */
    public static function createProduct(string $type, array $data): Product
    {
        return match ($type) {
            'book' => new Book(
                self::stringValue($data, 'name'),
                self::floatValue($data, 'price'),
                self::stringValue($data, 'description'),
                self::stringValue($data, 'author'),
                self::stringValue($data, 'isbn'),
                self::intValue($data, 'pages'),
            ),
            'electronics' => new Electronics(
                self::stringValue($data, 'name'),
                self::floatValue($data, 'price'),
                self::stringValue($data, 'description'),
                self::stringValue($data, 'brand'),
                self::stringValue($data, 'model'),
                self::intValue($data, 'warranty', 12),
            ),
            'clothing' => new Clothing(
                self::stringValue($data, 'name'),
                self::floatValue($data, 'price'),
                self::stringValue($data, 'description'),
                self::stringValue($data, 'size'),
                self::stringValue($data, 'color'),
                self::stringValue($data, 'material'),
            ),
            default => throw new \InvalidArgumentException("Unknown product type: {$type}")
        };
    }

    /**
     * @return array<string>
     */
    public static function getSupportedTypes(): array
    {
        return ['book', 'electronics', 'clothing'];
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function stringValue(array $data, string $key): string
    {
        $value = $data[$key] ?? '';

        return \is_string($value) ? $value : '';
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function floatValue(array $data, string $key): float
    {
        $value = $data[$key] ?? 0.0;

        return \is_int($value) || \is_float($value) ? (float) $value : 0.0;
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function intValue(array $data, string $key, int $default = 0): int
    {
        $value = $data[$key] ?? $default;

        return \is_int($value) ? $value : $default;
    }
}
