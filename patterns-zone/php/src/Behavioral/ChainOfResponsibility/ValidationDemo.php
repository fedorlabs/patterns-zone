<?php

namespace PatternsZone\Behavioral\ChainOfResponsibility;

use PatternsZone\Behavioral\ChainOfResponsibility\ValidationChain\ValidationDemo as BaseValidationDemo;

/**
 * Демонстрационный класс для Chain of Responsibility Pattern
 */
class ValidationDemo
{
    public function demonstrateValidation(): void
    {
        $demo = new BaseValidationDemo();
        $demo->demonstrateValidation();
    }
}
