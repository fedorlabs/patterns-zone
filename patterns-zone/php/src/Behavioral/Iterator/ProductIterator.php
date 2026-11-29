<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Iterator;

use PatternsZone\Creational\Factory\Products\Product;

/**
 * Iterator Pattern - Product Iterator.
 *
 * Provides a way to access elements of an aggregate object sequentially
 * without exposing its internal representation.
 */

// Iterator interface
/**
 * @extends \Iterator<int, Product|null>
 */
interface ProductIteratorInterface extends \Iterator
{
    public function current(): ?Product;

    public function key(): int;

    public function next(): void;

    public function rewind(): void;

    public function valid(): bool;
}

// Collection interface
interface ProductCollectionInterface
{
    public function createIterator(): ProductIteratorInterface;

    public function addProduct(Product $product): void;

    public function removeProduct(Product $product): void;

    public function getProduct(int $index): ?Product;

    public function count(): int;
}

// Concrete product collection
class ProductCollection implements ProductCollectionInterface
{
    /** @var array<Product> */
    private array $products = [];

    public function addProduct(Product $product): void
    {
        $this->products[] = $product;
    }

    public function removeProduct(Product $product): void
    {
        $this->products = array_filter($this->products, function ($p) use ($product) {
            return $p !== $product;
        });
        $this->products = array_values($this->products); // Reindex
    }

    public function getProduct(int $index): ?Product
    {
        return $this->products[$index] ?? null;
    }

    public function count(): int
    {
        return \count($this->products);
    }

    public function createIterator(): ProductIteratorInterface
    {
        return new ProductIterator($this);
    }

    /**
     * @return array<Product>
     */
    public function getProducts(): array
    {
        return $this->products;
    }
}

// Base iterator
class ProductIterator implements ProductIteratorInterface
{
    private ProductCollection $collection;

    private int $position = 0;

    public function __construct(ProductCollection $collection)
    {
        $this->collection = $collection;
    }

    public function current(): ?Product
    {
        return $this->collection->getProduct($this->position);
    }

    public function key(): int
    {
        return $this->position;
    }

    public function next(): void
    {
        $this->position++;
    }

    public function rewind(): void
    {
        $this->position = 0;
    }

    public function valid(): bool
    {
        return $this->position < $this->collection->count();
    }
}

// Iterator by product type
class ProductTypeIterator implements ProductIteratorInterface
{
    private ProductCollection $collection;

    private string $type;

    private int $position = 0;

    /** @var array<Product> */
    private array $filteredProducts = [];

    public function __construct(ProductCollection $collection, string $type)
    {
        $this->collection = $collection;
        $this->type = $type;
        $this->filterProducts();
    }

    public function current(): ?Product
    {
        return $this->filteredProducts[$this->position] ?? null;
    }

    public function key(): int
    {
        return $this->position;
    }

    public function next(): void
    {
        $this->position++;
    }

    public function rewind(): void
    {
        $this->position = 0;
    }

    public function valid(): bool
    {
        return $this->position < \count($this->filteredProducts);
    }

    private function filterProducts(): void
    {
        $this->filteredProducts = array_filter(
            $this->collection->getProducts(),
            fn ($product) => $product->getType() === $this->type,
        );
        $this->filteredProducts = array_values($this->filteredProducts);
    }
}

// Iterator by price range
class PriceRangeIterator implements ProductIteratorInterface
{
    private ProductCollection $collection;

    private float $minPrice;

    private float $maxPrice;

    private int $position = 0;

    /** @var array<Product> */
    private array $filteredProducts = [];

    public function __construct(ProductCollection $collection, float $minPrice, float $maxPrice)
    {
        $this->collection = $collection;
        $this->minPrice = $minPrice;
        $this->maxPrice = $maxPrice;
        $this->filterProducts();
    }

    public function current(): ?Product
    {
        return $this->filteredProducts[$this->position] ?? null;
    }

    public function key(): int
    {
        return $this->position;
    }

    public function next(): void
    {
        $this->position++;
    }

    public function rewind(): void
    {
        $this->position = 0;
    }

    public function valid(): bool
    {
        return $this->position < \count($this->filteredProducts);
    }

    private function filterProducts(): void
    {
        $this->filteredProducts = array_filter(
            $this->collection->getProducts(),
            fn ($product) => $product->getPrice() >= $this->minPrice && $product->getPrice() <= $this->maxPrice,
        );
        $this->filteredProducts = array_values($this->filteredProducts);
    }
}

// Iterator by stock availability
class InStockIterator implements ProductIteratorInterface
{
    private ProductCollection $collection;

    private int $position = 0;

    /** @var array<Product> */
    private array $filteredProducts = [];

    public function __construct(ProductCollection $collection)
    {
        $this->collection = $collection;
        $this->filterProducts();
    }

    public function current(): ?Product
    {
        return $this->filteredProducts[$this->position] ?? null;
    }

    public function key(): int
    {
        return $this->position;
    }

    public function next(): void
    {
        $this->position++;
    }

    public function rewind(): void
    {
        $this->position = 0;
    }

    public function valid(): bool
    {
        return $this->position < \count($this->filteredProducts);
    }

    private function filterProducts(): void
    {
        $this->filteredProducts = array_filter(
            $this->collection->getProducts(),
            fn ($product) => $product->isInStock(),
        );
        $this->filteredProducts = array_values($this->filteredProducts);
    }
}

// Reverse iterator
class ReverseProductIterator implements ProductIteratorInterface
{
    private ProductCollection $collection;

    private int $position;

    /** @var array<Product> */
    private array $products;

    public function __construct(ProductCollection $collection)
    {
        $this->collection = $collection;
        $this->products = array_reverse($this->collection->getProducts());
        $this->position = 0;
    }

    public function current(): ?Product
    {
        return $this->products[$this->position] ?? null;
    }

    public function key(): int
    {
        return $this->position;
    }

    public function next(): void
    {
        $this->position++;
    }

    public function rewind(): void
    {
        $this->position = 0;
    }

    public function valid(): bool
    {
        return $this->position < \count($this->products);
    }
}

// Iterator sorted by price
class SortedByPriceIterator implements ProductIteratorInterface
{
    private ProductCollection $collection;

    private bool $ascending;

    private int $position = 0;

    /** @var array<Product> */
    private array $sortedProducts = [];

    public function __construct(ProductCollection $collection, bool $ascending = true)
    {
        $this->collection = $collection;
        $this->ascending = $ascending;
        $this->sortProducts();
    }

    public function current(): ?Product
    {
        return $this->sortedProducts[$this->position] ?? null;
    }

    public function key(): int
    {
        return $this->position;
    }

    public function next(): void
    {
        $this->position++;
    }

    public function rewind(): void
    {
        $this->position = 0;
    }

    public function valid(): bool
    {
        return $this->position < \count($this->sortedProducts);
    }

    private function sortProducts(): void
    {
        $this->sortedProducts = $this->collection->getProducts();

        usort($this->sortedProducts, function ($a, $b) {
            $result = $a->getPrice() <=> $b->getPrice();

            return $this->ascending ? $result : -$result;
        });
    }
}

// Iterator factory
class ProductIteratorFactory
{
    public static function createIterator(string $type, ProductCollection $collection, mixed ...$args): ProductIteratorInterface
    {
        return match ($type) {
            'default' => new ProductIterator($collection),
            'type' => new ProductTypeIterator($collection, self::stringArg($args, 0)),
            'price_range' => new PriceRangeIterator($collection, self::floatArg($args, 0), self::floatArg($args, 1)),
            'in_stock' => new InStockIterator($collection),
            'reverse' => new ReverseProductIterator($collection),
            'sorted_by_price' => new SortedByPriceIterator($collection, self::boolArg($args, 0, true)),
            default => throw new \InvalidArgumentException("Unknown iterator type: {$type}")
        };
    }

    /**
     * @param array<int|string, mixed> $args
     */
    private static function stringArg(array $args, int $index): string
    {
        $value = $args[$index] ?? null;

        if (!\is_string($value)) {
            throw new \InvalidArgumentException("Iterator argument #{$index} must be a string");
        }

        return $value;
    }

    /**
     * @param array<int|string, mixed> $args
     */
    private static function floatArg(array $args, int $index): float
    {
        $value = $args[$index] ?? null;

        if (!\is_int($value) && !\is_float($value)) {
            throw new \InvalidArgumentException("Iterator argument #{$index} must be a number");
        }

        return (float) $value;
    }

    /**
     * @param array<int|string, mixed> $args
     */
    private static function boolArg(array $args, int $index, bool $default): bool
    {
        $value = $args[$index] ?? $default;

        if (!\is_bool($value)) {
            throw new \InvalidArgumentException("Iterator argument #{$index} must be a boolean");
        }

        return $value;
    }
}

// Demo class
