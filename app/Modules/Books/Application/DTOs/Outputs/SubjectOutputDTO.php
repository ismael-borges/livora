<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\DTOs\Outputs;

use App\Modules\Books\Domain\SubjectModel;

final readonly class SubjectOutputDTO
{
    public function __construct(
        public int $id,
        public string $description,
        public int $booksCount,
    ) {
    }

    public static function fromModel(SubjectModel $model): self
    {
        return new self(
            id: (int) $model->getKey(),
            description: $model->description,
            booksCount: (int) ($model->getAttribute('books_count') ?? 0),
        );
    }
}
