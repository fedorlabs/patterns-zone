<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Interpreter;

/**
 * Terminal Expression - substring search in product names.
 */
class NameExpression implements Expression
{
    public function __construct(
        private readonly string $needle,
    ) {
    }

    public function interpret(array $products): array
    {
        return array_values(array_filter(
            $products,
            fn (array $product): bool => isset($product['name'])
                && \is_string($product['name'])
                && mb_stripos($product['name'], $this->needle) !== false,
        ));
    }
}
