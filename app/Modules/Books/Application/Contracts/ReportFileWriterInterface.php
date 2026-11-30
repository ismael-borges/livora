<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\Contracts;

interface ReportFileWriterInterface
{
    public function write(string $filename, array $data): string;
}
