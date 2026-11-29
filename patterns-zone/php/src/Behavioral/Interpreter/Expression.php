<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Interpreter;

/**
 * Interpreter Pattern - Abstract Expression.
 *
 * Определяет операцию interpret() для всех узлов грамматики.
 * Контекст - список товаров; интерпретация выражения возвращает
 * отфильтрованный список.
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
