<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Interpreter;

/**
 * Search language parser - builds an expression tree from a query string.
 *
 * Grammar:
 *   query    := orExpr
 *   orExpr   := andExpr (OR andExpr)*
 *   andExpr  := term (AND term)*
 *   term     := price OP number | category = word | name ~ word
 *   OP       := < | <= | > | >= | =
 *
 * Example: "price < 100 AND category = book OR name ~ php"
 * AND has precedence over OR.
 */
class SearchQueryParser
{
    /** @var list<string> */
    private array $tokens = [];

    private int $position = 0;

    public function parse(string $query): Expression
    {
        $this->tokens = preg_split('/\s+/', trim($query)) ?: [];
        $this->position = 0;

        if ($this->tokens === [''] || $this->tokens === []) {
            throw new \InvalidArgumentException('Empty search query');
        }

        $expression = $this->parseOr();

        if ($this->peek() !== null) {
            throw new \InvalidArgumentException("Unexpected token: {$this->tokens[$this->position]}");
        }

        return $expression;
    }

    private function parseOr(): Expression
    {
        $left = $this->parseAnd();

        while ($this->peek() === 'OR') {
            $this->consume();
            $left = new OrExpression($left, $this->parseAnd());
        }

        return $left;
    }

    private function parseAnd(): Expression
    {
        $left = $this->parseTerm();

        while ($this->peek() === 'AND') {
            $this->consume();
            $left = new AndExpression($left, $this->parseTerm());
        }

        return $left;
    }

    private function parseTerm(): Expression
    {
        $field = $this->consume();
        $operator = $this->consume();
        $value = $this->consume();

        return match (mb_strtolower($field)) {
            'price', 'stock' => $this->createNumericExpression($field, $operator, $value),
            'category' => $operator === '='
                ? new CategoryExpression($value)
                : throw new \InvalidArgumentException("category supports only '=', got '{$operator}'"),
            'name' => $operator === '~'
                ? new NameExpression($value)
                : throw new \InvalidArgumentException("name supports only '~', got '{$operator}'"),
            default => throw new \InvalidArgumentException("Unknown field: {$field}"),
        };
    }

    private function createNumericExpression(string $field, string $operator, string $value): Expression
    {
        if (!is_numeric($value)) {
            throw new \InvalidArgumentException("Field {$field} must be numeric, got '{$value}'");
        }

        if ($field !== 'price') {
            throw new \InvalidArgumentException("Numeric comparisons are only supported for price, got {$field}");
        }

        return new PriceExpression($operator, (float) $value);
    }

    private function peek(): ?string
    {
        return $this->tokens[$this->position] ?? null;
    }

    private function consume(): string
    {
        $token = $this->tokens[$this->position] ?? null;

        if ($token === null) {
            throw new \InvalidArgumentException('Unexpected end of query');
        }

        $this->position++;

        return $token;
    }
}
