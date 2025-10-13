<?php

namespace PatternsZone\Tests;

use PHPUnit\Framework\TestCase;
use PatternsZone\Creational\Singleton\DatabaseConnection;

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
        
        $this->expectException(\Exception::class);
        $db1->__clone();
    }
}
