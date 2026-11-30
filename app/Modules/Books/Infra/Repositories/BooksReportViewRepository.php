<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\Repositories;

use App\Modules\Books\Application\Repositories\BooksReportViewRepositoryInterface;
use Illuminate\Support\Facades\DB;

final class BooksReportViewRepository implements BooksReportViewRepositoryInterface
{
    public function fetchRows(): array
    {
        return DB::table('vw_books_by_author_report')
            ->orderBy('author_name')
            ->orderBy('book_title')
            ->orderBy('subject')
            ->get()
            ->map(fn ($row) => (array) $row)
            ->all();
    }
}
