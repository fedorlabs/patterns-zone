<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Iterator;

use PatternsZone\Creational\Factory\Products\Book;
use PatternsZone\Creational\Factory\Products\Clothing;
use PatternsZone\Creational\Factory\Products\Electronics;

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
            $product = match ($productData['type']) {
                'book' => new Book($productData['name'], $productData['price'], 'Описание книги', 'Автор', '978-5-0000-0000-0', 300),
                'electronics' => new Electronics($productData['name'], $productData['price'], 'Описание электроники', 'Brand', 'Model-1', 24),
                'clothing' => new Clothing($productData['name'], $productData['price'], 'Описание одежды', 'M', 'Чёрный', 'Хлопок'),
                default => throw new \InvalidArgumentException("Unknown product type: {$productData['type']}"),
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
            if (!$product instanceof \PatternsZone\Creational\Factory\Products\Product) {
                continue;
            }

            echo "{$product->getName()} - {$product->getPrice()}€ ({$product->getType()})\n";
        }
        echo "\n";
    }

    private function demonstrateTypeIterator(ProductCollection $collection): void
    {
        echo "--- Type Iterator (Books only) ---\n";
        $iterator = ProductIteratorFactory::createIterator('type', $collection, 'book');

        foreach ($iterator as $product) {
            if (!$product instanceof \PatternsZone\Creational\Factory\Products\Product) {
                continue;
            }

            echo "{$product->getName()} - {$product->getPrice()}€\n";
        }
        echo "\n";
    }

    private function demonstratePriceRangeIterator(ProductCollection $collection): void
    {
        echo "--- Price Range Iterator (20-50€) ---\n";
        $iterator = ProductIteratorFactory::createIterator('price_range', $collection, 20.0, 50.0);

        foreach ($iterator as $product) {
            if (!$product instanceof \PatternsZone\Creational\Factory\Products\Product) {
                continue;
            }

            echo "{$product->getName()} - {$product->getPrice()}€\n";
        }
        echo "\n";
    }

    private function demonstrateInStockIterator(ProductCollection $collection): void
    {
        echo "--- In Stock Iterator ---\n";
        $iterator = ProductIteratorFactory::createIterator('in_stock', $collection);

        foreach ($iterator as $product) {
            if (!$product instanceof \PatternsZone\Creational\Factory\Products\Product) {
                continue;
            }

            echo "{$product->getName()} - {$product->getPrice()}€ (Stock: {$product->getStock()})\n";
        }
        echo "\n";
    }

    private function demonstrateReverseIterator(ProductCollection $collection): void
    {
        echo "--- Reverse Iterator ---\n";
        $iterator = ProductIteratorFactory::createIterator('reverse', $collection);

        foreach ($iterator as $product) {
            if (!$product instanceof \PatternsZone\Creational\Factory\Products\Product) {
                continue;
            }

            echo "{$product->getName()} - {$product->getPrice()}€\n";
        }
        echo "\n";
    }

    private function demonstrateSortedIterator(ProductCollection $collection): void
    {
        echo "--- Sorted by Price (Ascending) ---\n";
        $iterator = ProductIteratorFactory::createIterator('sorted_by_price', $collection, true);

        foreach ($iterator as $product) {
            if (!$product instanceof \PatternsZone\Creational\Factory\Products\Product) {
                continue;
            }

            echo "{$product->getName()} - {$product->getPrice()}€\n";
        }
        echo "\n";
    }
}
