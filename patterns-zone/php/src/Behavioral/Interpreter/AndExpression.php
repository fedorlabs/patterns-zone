<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Interpreter;

/**
 * Non-terminal Expression - логическое И.
 *
 * Оставляет товары, которые проходят оба подвыражения.
 */
class AndExpression implements Expression
{
    public function __construct(
        private readonly Expression $left,
        private readonly Expression $right,
    ) {
    }

    public function interpret(array $products): array
    {
        return $this->right->interpret($this->left->interpret($products));
    }
}
