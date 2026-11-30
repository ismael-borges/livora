<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\DTOs\Inputs;

final readonly class UpdateBookInputDTO
{
    public function __construct(
        public int $id,
        public string $title,
        public string $publisher,
        public int $edition,
        public string $publicationYear,
        public float $price,
        public array $authorIds,
        public array $subjectIds,
    ) {
    }
}
