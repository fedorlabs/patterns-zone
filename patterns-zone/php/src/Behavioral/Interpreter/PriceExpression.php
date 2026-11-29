<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Interpreter;

/**
 * Terminal Expression - сравнение цены.
 *
 * Поддерживает операторы <, <=, >, >=, =.
 */
class PriceExpression implements Expression
{
    public function __construct(
        private readonly string $operator,
        private readonly float $value,
    ) {
    }

    public function interpret(array $products): array
    {
        return array_values(array_filter(
            $products,
            fn (array $product): bool => isset($product['price'])
                && is_numeric($product['price'])
                && $this->compare((float) $product['price']),
        ));
    }

    private function compare(float $price): bool
    {
        return match ($this->operator) {
            '<' => $price < $this->value,
            '<=' => $price <= $this->value,
            '>' => $price > $this->value,
            '>=' => $price >= $this->value,
            '=' => abs($price - $this->value) < PHP_FLOAT_EPSILON,
            default => throw new \InvalidArgumentException("Неподдерживаемый оператор цены: {$this->operator}"),
        };
    }
}
