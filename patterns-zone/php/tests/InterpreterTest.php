<?php

declare(strict_types=1);

namespace PatternsZone\Tests;

use PatternsZone\Behavioral\Interpreter\AndExpression;
use PatternsZone\Behavioral\Interpreter\CategoryExpression;
use PatternsZone\Behavioral\Interpreter\NameExpression;
use PatternsZone\Behavioral\Interpreter\OrExpression;
use PatternsZone\Behavioral\Interpreter\PriceExpression;
use PatternsZone\Behavioral\Interpreter\SearchQueryParser;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(SearchQueryParser::class)]
#[CoversClass(PriceExpression::class)]
#[CoversClass(CategoryExpression::class)]
#[CoversClass(NameExpression::class)]
#[CoversClass(AndExpression::class)]
#[CoversClass(OrExpression::class)]
class InterpreterTest extends TestCase
{
    /** @var array<int, array<string, mixed>> */
    private array $products;

    protected function setUp(): void
    {
        $this->products = [
            ['name' => 'PHP Guide', 'category' => 'book', 'price' => 29.99, 'stock' => 10],
            ['name' => 'Design Patterns', 'category' => 'book', 'price' => 39.99, 'stock' => 15],
            ['name' => 'Laptop', 'category' => 'electronics', 'price' => 999.99, 'stock' => 5],
            ['name' => 'Mouse', 'category' => 'electronics', 'price' => 25.99, 'stock' => 20],
            ['name' => 'PHP Mug', 'category' => 'merch', 'price' => 12.50, 'stock' => 50],
        ];
    }

    public function testPriceTerminalExpression(): void
    {
        $parser = new SearchQueryParser();
        $result = $parser->parse('price < 30')->interpret($this->products);

        $this->assertSame(['PHP Guide', 'Mouse', 'PHP Mug'], array_column($result, 'name'));
    }

    public function testCategoryAndPrice(): void
    {
        $parser = new SearchQueryParser();
        $result = $parser->parse('category = book AND price < 35')->interpret($this->products);

        $this->assertSame(['PHP Guide'], array_column($result, 'name'));
    }

    public function testNameOrPrice(): void
    {
        $parser = new SearchQueryParser();
        $result = $parser->parse('name ~ php OR price > 500')->interpret($this->products);

        $names = array_column($result, 'name');
        sort($names);

        $this->assertSame(['Laptop', 'PHP Guide', 'PHP Mug'], $names);
    }

    public function testAndHasPriorityOverOr(): void
    {
        $parser = new SearchQueryParser();
        // Reads as: category = book AND (price < 35) OR (category = merch)
        // AND has higher precedence: (book AND price<35) OR merch
        $result = $parser->parse('category = book AND price < 35 OR category = merch')->interpret($this->products);

        $this->assertSame(['PHP Guide', 'PHP Mug'], array_column($result, 'name'));
    }

    public function testEmptyResult(): void
    {
        $parser = new SearchQueryParser();
        $result = $parser->parse('price > 10000')->interpret($this->products);

        $this->assertSame([], $result);
    }

    public function testUnknownFieldThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new SearchQueryParser())->parse('color = red');
    }

    public function testNonNumericPriceThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new SearchQueryParser())->parse('price < cheap');
    }

    public function testEmptyQueryThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new SearchQueryParser())->parse('   ');
    }
}
