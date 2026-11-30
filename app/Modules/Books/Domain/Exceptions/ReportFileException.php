<?php

declare(strict_types=1);

namespace App\Modules\Books\Domain\Exceptions;

use RuntimeException;

class ReportFileException extends RuntimeException
{
    public static function notWritable(string $directory): self
    {
        return new self("Não foi possível gravar na pasta do relatório: {$directory}");
    }

    public static function writeFailed(string $path): self
    {
        return new self("Falha ao gravar o arquivo do relatório: {$path}");
    }
}
