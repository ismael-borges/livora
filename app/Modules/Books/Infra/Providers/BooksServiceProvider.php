<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\Providers;

use App\Modules\Books\Application\Contracts\ReportFileWriterInterface;
use App\Modules\Books\Application\Repositories\AuthorRepositoryInterface;
use App\Modules\Books\Application\Repositories\BookRepositoryInterface;
use App\Modules\Books\Application\Repositories\BooksReportViewRepositoryInterface;
use App\Modules\Books\Application\Repositories\ReportRepositoryInterface;
use App\Modules\Books\Application\Repositories\SubjectRepositoryInterface;
use App\Modules\Books\Infra\Repositories\BooksReportViewRepository;
use App\Modules\Books\Infra\Repositories\EloquentAuthorRepository;
use App\Modules\Books\Infra\Repositories\EloquentBookRepository;
use App\Modules\Books\Infra\Repositories\EloquentReportRepository;
use App\Modules\Books\Infra\Repositories\EloquentSubjectRepository;
use App\Modules\Books\Infra\Services\PublicReportFileWriter;
use Illuminate\Support\ServiceProvider;

class BooksServiceProvider extends ServiceProvider
{
    public array $bindings = [
        BookRepositoryInterface::class => EloquentBookRepository::class,
        AuthorRepositoryInterface::class => EloquentAuthorRepository::class,
        SubjectRepositoryInterface::class => EloquentSubjectRepository::class,
        ReportRepositoryInterface::class => EloquentReportRepository::class,
        BooksReportViewRepositoryInterface::class => BooksReportViewRepository::class,
        ReportFileWriterInterface::class => PublicReportFileWriter::class,
    ];
}
