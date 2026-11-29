<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Interpreter;

/**
 * Terminal Expression - точное совпадение категории.
 */
class CategoryExpression implements Expression
{
    public function __construct(
        private readonly string $category,
    ) {
    }

    public function interpret(array $products): array
    {
        return array_values(array_filter(
            $products,
            fn (array $product): bool => isset($product['category'])
                && mb_strtolower((string) $product['category']) === mb_strtolower($this->category),
        ));
    }
}
