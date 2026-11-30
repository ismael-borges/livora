<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\DTOs\Inputs;

final readonly class DeleteSubjectInputDTO
{
    public function __construct(
        public int $id,
    ) {
    }
}
