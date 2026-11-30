<?php

declare(strict_types=1);

namespace App\Modules\Books\Domain\Exceptions;

use RuntimeException;

class ReportNotFoundException extends RuntimeException
{
    public static function withId(int $id): self
    {
        return new self("Relatório #{$id} não foi encontrado.");
    }
}
