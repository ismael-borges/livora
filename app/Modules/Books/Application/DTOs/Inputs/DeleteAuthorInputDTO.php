<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\DTOs\Inputs;

final readonly class DeleteAuthorInputDTO
{
    public function __construct(
        public int $id,
    ) {
    }
}
