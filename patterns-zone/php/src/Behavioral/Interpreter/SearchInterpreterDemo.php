<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Interpreter;

/**
 * Демонстрация Interpreter Pattern.
 *
 * Поисковый язык для каталога товаров: строка запроса разбирается
 * в дерево выражений, которое фильтрует список товаров.
 */
class SearchInterpreterDemo
{
    public function demonstrateInterpreter(): void
    {
        $products = [
            ['name' => 'PHP Guide', 'category' => 'book', 'price' => 29.99, 'stock' => 10],
            ['name' => 'Design Patterns', 'category' => 'book', 'price' => 39.99, 'stock' => 15],
            ['name' => 'Laptop', 'category' => 'electronics', 'price' => 999.99, 'stock' => 5],
            ['name' => 'Mouse', 'category' => 'electronics', 'price' => 25.99, 'stock' => 20],
            ['name' => 'PHP Mug', 'category' => 'merch', 'price' => 12.50, 'stock' => 50],
        ];

        $parser = new SearchQueryParser();

        $queries = [
            'price < 40',
            'category = book AND price < 35',
            'name ~ php OR price > 500',
        ];

        foreach ($queries as $query) {
            echo "Запрос: {$query}\n";
            $result = $parser->parse($query)->interpret($products);

            foreach ($result as $product) {
                echo "  - {$product['name']} ({$product['category']}), {$product['price']}€\n";
            }

            if ($result === []) {
                echo "  (ничего не найдено)\n";
            }

            echo "\n";
        }
    }
}
