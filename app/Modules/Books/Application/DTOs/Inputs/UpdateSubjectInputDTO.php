<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\DTOs\Inputs;

final readonly class UpdateSubjectInputDTO
{
    public function __construct(
        public int $id,
        public string $description,
    ) {
    }
}
