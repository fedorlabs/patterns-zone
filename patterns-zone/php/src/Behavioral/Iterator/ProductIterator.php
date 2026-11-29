<?php

namespace PatternsZone\Behavioral\Iterator;

use PatternsZone\Creational\Factory\Products\Product;

/**
 * Iterator Pattern - Product Iterator
 *
 * Предоставляет способ последовательного доступа к элементам агрегированного объекта
 * без раскрытия его внутреннего представления.
 */

// Интерфейс итератора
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
        return count($this->products);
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
        return $this->position < count($this->filteredProducts);
    }

    private function filterProducts(): void
    {
        $this->filteredProducts = array_filter(
            $this->collection->getProducts(),
            fn ($product) => $product->getType() === $this->type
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
        return $this->position < count($this->filteredProducts);
    }

    private function filterProducts(): void
    {
        $this->filteredProducts = array_filter(
            $this->collection->getProducts(),
            fn ($product) => $product->getPrice() >= $this->minPrice && $product->getPrice() <= $this->maxPrice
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
        return $this->position < count($this->filteredProducts);
    }

    private function filterProducts(): void
    {
        $this->filteredProducts = array_filter(
            $this->collection->getProducts(),
            fn ($product) => $product->isInStock()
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
        return $this->position < count($this->products);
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
        return $this->position < count($this->sortedProducts);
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
    public static function createIterator(string $type, ProductCollection $collection, ...$args): ProductIteratorInterface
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
class ProductIteratorDemo
{
    public function demonstrateIterators(): void
    {
        echo "=== ДЕМОНСТРАЦИЯ ИТЕРАТОРОВ ===\n\n";

        // Создаем коллекцию продуктов
        $collection = new ProductCollection();

        // Добавляем продукты (используем симуляцию)
        $this->addSampleProducts($collection);

        // Демонстрируем различные итераторы
        $this->demonstrateDefaultIterator($collection);
        $this->demonstrateTypeIterator($collection);
        $this->demonstratePriceRangeIterator($collection);
        $this->demonstrateInStockIterator($collection);
        $this->demonstrateReverseIterator($collection);
        $this->demonstrateSortedIterator($collection);
    }

    private function addSampleProducts(ProductCollection $collection): void
    {
        // Создаем тестовые продукты
        $products = [
            ['type' => 'book', 'name' => 'PHP Guide', 'price' => 29.99, 'stock' => 10],
            ['type' => 'electronics', 'name' => 'Laptop', 'price' => 999.99, 'stock' => 5],
            ['type' => 'clothing', 'name' => 'T-Shirt', 'price' => 19.99, 'stock' => 0],
            ['type' => 'book', 'name' => 'Design Patterns', 'price' => 39.99, 'stock' => 15],
            ['type' => 'electronics', 'name' => 'Mouse', 'price' => 25.99, 'stock' => 20],
            ['type' => 'clothing', 'name' => 'Jeans', 'price' => 79.99, 'stock' => 8],
        ];

        foreach ($products as $productData) {
            // Создаем простой объект продукта для демонстрации
            $product = new class ($productData['name'], $productData['price'], $productData['type']) {
                private string $name;
                private float $price;
                private string $type;
                private int $stock;

                public function __construct(string $name, float $price, string $type)
                {
                    $this->name = $name;
                    $this->price = $price;
                    $this->type = $type;
                }

                public function getName(): string
                {
                    return $this->name;
                }
                public function getPrice(): float
                {
                    return $this->price;
                }
                public function getType(): string
                {
                    return $this->type;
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
            };

            $product->setStock($productData['stock']);
            $collection->addProduct($product);
        }
    }

    private function demonstrateDefaultIterator(ProductCollection $collection): void
    {
        echo "--- Default Iterator ---\n";
        $iterator = ProductIteratorFactory::createIterator('default', $collection);

        foreach ($iterator as $product) {
            echo "{$product->getName()} - {$product->getPrice()}€ ({$product->getType()})\n";
        }
        echo "\n";
    }

    private function demonstrateTypeIterator(ProductCollection $collection): void
    {
        echo "--- Type Iterator (Books only) ---\n";
        $iterator = ProductIteratorFactory::createIterator('type', $collection, 'book');

        foreach ($iterator as $product) {
            echo "{$product->getName()} - {$product->getPrice()}€\n";
        }
        echo "\n";
    }

    private function demonstratePriceRangeIterator(ProductCollection $collection): void
    {
        echo "--- Price Range Iterator (20-50€) ---\n";
        $iterator = ProductIteratorFactory::createIterator('price_range', $collection, 20.0, 50.0);

        foreach ($iterator as $product) {
            echo "{$product->getName()} - {$product->getPrice()}€\n";
        }
        echo "\n";
    }

    private function demonstrateInStockIterator(ProductCollection $collection): void
    {
        echo "--- In Stock Iterator ---\n";
        $iterator = ProductIteratorFactory::createIterator('in_stock', $collection);

        foreach ($iterator as $product) {
            echo "{$product->getName()} - {$product->getPrice()}€ (Stock: {$product->getStock()})\n";
        }
        echo "\n";
    }

    private function demonstrateReverseIterator(ProductCollection $collection): void
    {
        echo "--- Reverse Iterator ---\n";
        $iterator = ProductIteratorFactory::createIterator('reverse', $collection);

        foreach ($iterator as $product) {
            echo "{$product->getName()} - {$product->getPrice()}€\n";
        }
        echo "\n";
    }

    private function demonstrateSortedIterator(ProductCollection $collection): void
    {
        echo "--- Sorted by Price (Ascending) ---\n";
        $iterator = ProductIteratorFactory::createIterator('sorted_by_price', $collection, true);

        foreach ($iterator as $product) {
            echo "{$product->getName()} - {$product->getPrice()}€\n";
        }
        echo "\n";
    }
}
