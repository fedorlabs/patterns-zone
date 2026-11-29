<?php

declare(strict_types=1);

namespace PatternsZone\Tests;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

/**
 * Smoke test for the main DemoRunner: verifies that the full
 * demonstration of all 23 patterns runs without errors and
 * actually mentions every pattern in its output.
 */
#[CoversNothing]
class DemoRunnerSmokeTest extends TestCase
{
    private static ?string $demoOutput = null;

    public function testDemoRunnerRunsWithoutErrors(): void
    {
        $output = $this->demoOutput();

        $this->assertNotEmpty($output);
        $this->assertStringContainsString(
            'All patterns successfully demonstrated',
            $output,
        );
    }

    public function testAll23PatternsAreDemonstrated(): void
    {
        $markers = [
            'Singleton', 'Factory', 'Builder', 'Prototype', 'Abstract Factory',
            'Adapter', 'Bridge', 'Composite', 'Decorator', 'Facade', 'Flyweight', 'Proxy',
            'Observer', 'Strategy', 'Command', 'State', 'Template Method',
            'Chain of Responsibility', 'Iterator', 'Mediator', 'Memento',
            'Visitor', 'Interpreter',
        ];

        $output = $this->demoOutput();

        foreach ($markers as $marker) {
            $this->assertStringContainsStringIgnoringCase(
                $marker,
                $output,
                "Pattern '{$marker}' is missing in the demo output",
            );
        }
    }

    /**
     * Runs the demo once (the DemoRunner file auto-runs on require
     * under the CLI SAPI) and caches the captured output.
     */
    private function demoOutput(): string
    {
        if (self::$demoOutput === null) {
            ob_start();

            require \dirname(__DIR__) . '/examples/DemoRunner.php';
            $output = ob_get_clean();

            if (!\is_string($output)) {
                self::fail('Failed to capture demo output.');
            }

            self::$demoOutput = $output;
        }

        return self::$demoOutput;
    }
}
