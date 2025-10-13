<?php

namespace PatternsZone\Behavioral\Memento;

use PatternsZone\Behavioral\Memento\OrderMemento\OrderMementoDemo as BaseOrderMementoDemo;

/**
 * Демонстрационный класс для Memento Pattern
 */
class OrderMementoDemo
{
    public function demonstrateMemento(): void
    {
        $demo = new BaseOrderMementoDemo();
        $demo->demonstrateMemento();
    }
}
