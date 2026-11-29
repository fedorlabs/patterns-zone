<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Interpreter;

/**
 * Interpreter Pattern demonstration.
 *
 * A search language for the product catalog: a query string is parsed
 * into an expression tree that filters the product list.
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
            echo "Query: {$query}\n";
            $result = $parser->parse($query)->interpret($products);

            foreach ($result as $product) {
                $name = $product['name'] ?? '';
                $category = $product['category'] ?? '';
                $price = $product['price'] ?? 0;

                if (\is_scalar($name) && \is_scalar($category) && \is_scalar($price)) {
                    echo "  - {$name} ({$category}), {$price}€\n";
                }
            }

            if ($result === []) {
                echo "  (nothing found)\n";
            }

            echo "\n";
        }
    }
}
