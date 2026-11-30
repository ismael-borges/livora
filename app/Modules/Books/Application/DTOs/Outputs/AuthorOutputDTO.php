<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\DTOs\Outputs;

use App\Modules\Books\Domain\AuthorModel;

final readonly class AuthorOutputDTO
{
    public function __construct(
        public int $id,
        public string $name,
        public int $booksCount,
    ) {
    }

    public static function fromModel(AuthorModel $model): self
    {
        return new self(
            id: (int) $model->getKey(),
            name: $model->name,
            booksCount: (int) ($model->getAttribute('books_count') ?? 0),
        );
    }
}
