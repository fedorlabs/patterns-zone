<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Interpreter;

/**
 * Interpreter Pattern - Abstract Expression.
 *
 * Defines the interpret() operation for all grammar nodes.
 * The context is a list of products; interpreting an expression returns
 * a filtered list.
 */
interface Expression
{
    /**
     * @param array<int, array<string, mixed>> $products
     *
     * @return array<int, array<string, mixed>>
     */
    public function interpret(array $products): array;
}
