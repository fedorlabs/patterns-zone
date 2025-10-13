<?php

namespace PatternsZone\Behavioral\Visitor;

use PatternsZone\Behavioral\Visitor\ReportVisitor\VisitorDemo as BaseVisitorDemo;

/**
 * Демонстрационный класс для Visitor Pattern
 */
class VisitorDemo
{
    public function demonstrateVisitor(): void
    {
        $demo = new BaseVisitorDemo();
        $demo->demonstrateVisitor();
    }
}
