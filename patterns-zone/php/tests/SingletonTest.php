<?php

declare(strict_types=1);

namespace PatternsZone\Tests;

use PatternsZone\Creational\Singleton\DatabaseConnection;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DatabaseConnection::class)]
class SingletonTest extends TestCase
{
    public function testSingletonReturnsSameInstance(): void
    {
        $db1 = DatabaseConnection::getInstance();
        $db2 = DatabaseConnection::getInstance();

        $this->assertSame($db1, $db2);
    }

    public function testSingletonCannotBeCloned(): void
    {
        $db1 = DatabaseConnection::getInstance();

        $this->expectException(\Error::class);
        // @phpstan-ignore expr.resultUnused (expecting an Error when cloning)
        clone $db1;
    }
}
