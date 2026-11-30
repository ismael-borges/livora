<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\Repositories;

interface BooksReportViewRepositoryInterface
{
    public function fetchRows(): array;
}
