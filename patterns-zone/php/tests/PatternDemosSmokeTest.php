<?php

declare(strict_types=1);

namespace PatternsZone\Tests;

use PatternsZone\Behavioral\ChainOfResponsibility\ValidationDemo;
use PatternsZone\Behavioral\Interpreter\SearchInterpreterDemo;
use PatternsZone\Behavioral\Iterator\ProductIteratorDemo;
use PatternsZone\Behavioral\Mediator\ChatDemo;
use PatternsZone\Behavioral\Memento\OrderMementoDemo;
use PatternsZone\Behavioral\Strategy\PricingDemo;
use PatternsZone\Behavioral\TemplateMethod\ReportDemo;
use PatternsZone\Behavioral\Visitor\VisitorDemo;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Smoke tests for the standalone demo classes: each demo must
 * run without errors and produce output.
 */
#[CoversNothing]
class PatternDemosSmokeTest extends TestCase
{
    /**
     * @return iterable<string, array{callable(): void}>
     */
    public static function demoProvider(): iterable
    {
        yield 'Interpreter' => [static fn () => (new SearchInterpreterDemo())->demonstrateInterpreter()];

        yield 'Memento' => [static fn () => (new OrderMementoDemo())->demonstrateMemento()];

        yield 'Iterator' => [static fn () => (new ProductIteratorDemo())->demonstrateIterators()];

        yield 'Visitor' => [static fn () => (new VisitorDemo())->demonstrateVisitor()];

        yield 'Chain of Responsibility' => [static fn () => (new ValidationDemo())->demonstrateValidation()];

        yield 'Mediator' => [static fn () => (new ChatDemo())->demonstrateChat()];

        yield 'Template Method' => [static fn () => (new ReportDemo())->demonstrateReports()];

        yield 'Strategy' => [static fn () => (new PricingDemo())->demonstratePricing()];
    }

    #[DataProvider('demoProvider')]
    public function testDemoProducesOutput(callable $demo): void
    {
        ob_start();
        $demo();
        $output = ob_get_clean();

        if (!\is_string($output)) {
            self::fail('Failed to capture demo output.');
        }

        $this->assertNotEmpty($output);
    }
}
