<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\DTOs\Outputs;

use App\Modules\Books\Domain\BookModel;
use App\Modules\Books\Domain\ValueObjects\Money;

final readonly class BookOutputDTO
{
    public function __construct(
        public int $id,
        public string $title,
        public string $publisher,
        public int $edition,
        public string $publicationYear,
        public float $price,
        public string $priceFormatted,
        public string $priceInput,
        public array $authors,
        public array $subjects,
    ) {
    }

    public static function fromModel(BookModel $book): self
    {
        $money = new Money((float) $book->price);

        return new self(
            id: (int) $book->id,
            title: $book->title,
            publisher: $book->publisher,
            edition: (int) $book->edition,
            publicationYear: $book->publication_year,
            price: $money->amount,
            priceFormatted: (string) $money,
            priceInput: $money->formatted(),
            authors: $book->authors->pluck('name', 'id')->all(),
            subjects: $book->subjects->pluck('description', 'id')->all(),
        );
    }
}
