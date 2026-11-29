<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Interpreter;

/**
 * Terminal Expression - exact category match.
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
                && \is_string($product['category'])
                && mb_strtolower($product['category']) === mb_strtolower($this->category),
        ));
    }
}
