<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\DTOs\Inputs;

final readonly class CreateAuthorInputDTO
{
    public function __construct(
        public string $name,
    ) {
    }
}
