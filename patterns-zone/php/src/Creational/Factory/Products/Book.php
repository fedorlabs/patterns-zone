<?php

declare(strict_types=1);

namespace PatternsZone\Creational\Factory\Products;

/**
 * Concrete Product - Book.
 */
class Book extends Product
{
    private string $author;

    private string $isbn;

    private int $pages;

    public function __construct(string $name, float $price, string $description, string $author, string $isbn, int $pages)
    {
        parent::__construct($name, $price, $description);
        $this->author = $author;
        $this->isbn = $isbn;
        $this->pages = $pages;
    }

    public function getType(): string
    {
        return 'book';
    }

    public function getDetails(): array
    {
        return [
            'author' => $this->author,
            'isbn' => $this->isbn,
            'pages' => $this->pages,
        ];
    }

    public function getAuthor(): string
    {
        return $this->author;
    }

    public function getIsbn(): string
    {
        return $this->isbn;
    }

    public function getPages(): int
    {
        return $this->pages;
    }
}
