<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Iterator;

use PatternsZone\Creational\Factory\Products\Product;

/**
 * Iterator Pattern - Product Iterator.
 *
 * Предоставляет способ последовательного доступа к элементам агрегированного объекта
 * без раскрытия его внутреннего представления.
 */

// Интерфейс итератора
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

// Интерфейс коллекции
interface ProductCollectionInterface
{
    public function createIterator(): ProductIteratorInterface;

    public function addProduct(Product $product): void;

    public function removeProduct(Product $product): void;

    public function getProduct(int $index): ?Product;

    public function count(): int;
}

// Конкретная коллекция продуктов
class ProductCollection implements ProductCollectionInterface
{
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
        $this->products = array_values($this->products); // Переиндексация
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

    public function getProducts(): array
    {
        return $this->products;
    }
}

// Базовый итератор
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

// Итератор по типу продукта
class ProductTypeIterator implements ProductIteratorInterface
{
    private ProductCollection $collection;

    private string $type;

    private int $position = 0;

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

// Итератор по ценовому диапазону
class PriceRangeIterator implements ProductIteratorInterface
{
    private ProductCollection $collection;

    private float $minPrice;

    private float $maxPrice;

    private int $position = 0;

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

// Итератор по наличию на складе
class InStockIterator implements ProductIteratorInterface
{
    private ProductCollection $collection;

    private int $position = 0;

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

// Обратный итератор
class ReverseProductIterator implements ProductIteratorInterface
{
    private ProductCollection $collection;

    private int $position;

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

// Итератор с сортировкой по цене
class SortedByPriceIterator implements ProductIteratorInterface
{
    private ProductCollection $collection;

    private bool $ascending;

    private int $position = 0;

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

// Фабрика итераторов
class ProductIteratorFactory
{
    public static function createIterator(string $type, ProductCollection $collection, mixed ...$args): ProductIteratorInterface
    {
        return match ($type) {
            'default' => new ProductIterator($collection),
            'type' => new ProductTypeIterator($collection, $args[0]),
            'price_range' => new PriceRangeIterator($collection, $args[0], $args[1]),
            'in_stock' => new InStockIterator($collection),
            'reverse' => new ReverseProductIterator($collection),
            'sorted_by_price' => new SortedByPriceIterator($collection, $args[0] ?? true),
            default => throw new \InvalidArgumentException("Unknown iterator type: {$type}")
        };
    }
}

// Демонстрационный класс
