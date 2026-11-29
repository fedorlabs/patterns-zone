<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Interpreter;

/**
 * Non-terminal Expression - логическое ИЛИ.
 *
 * Объединяет результаты обоих подвыражений без дубликатов.
 */
class OrExpression implements Expression
{
    public function __construct(
        private readonly Expression $left,
        private readonly Expression $right,
    ) {
    }

    public function interpret(array $products): array
    {
        $merged = array_merge(
            $this->left->interpret($products),
            $this->right->interpret($products),
        );

        $unique = [];
        foreach ($merged as $product) {
            $key = json_encode($product);
            $unique[$key] = $product;
        }

        return array_values($unique);
    }
}
