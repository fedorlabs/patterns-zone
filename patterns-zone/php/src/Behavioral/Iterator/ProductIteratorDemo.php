<?php

namespace PatternsZone\Behavioral\Iterator;

use PatternsZone\Behavioral\Iterator\ProductIterator\ProductIteratorDemo as BaseProductIteratorDemo;

/**
 * Демонстрационный класс для Iterator Pattern
 */
class ProductIteratorDemo
{
    public function demonstrateIterators(): void
    {
        $demo = new BaseProductIteratorDemo();
        $demo->demonstrateIterators();
    }
}
