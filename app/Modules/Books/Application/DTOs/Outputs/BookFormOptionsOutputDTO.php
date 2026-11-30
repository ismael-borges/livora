<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\DTOs\Outputs;

final readonly class BookFormOptionsOutputDTO
{
    public function __construct(
        public array $authors,
        public array $subjects,
    ) {
    }
}
