<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\CommandHandler;

use App\Modules\Books\Application\Contracts\ReportFileWriterInterface;
use App\Modules\Books\Application\Repositories\BooksReportViewRepositoryInterface;
use App\Modules\Books\Application\Repositories\ReportRepositoryInterface;
use App\Modules\Books\Domain\Exceptions\ReportNotFoundException;
use App\Modules\Books\Domain\ReportModel;
use App\Modules\Books\Domain\ValueObjects\Money;

final class GenerateBooksReportCommandHandler
{
    public function __construct(
        private readonly ReportRepositoryInterface $reports,
        private readonly BooksReportViewRepositoryInterface $viewRepository,
        private readonly ReportFileWriterInterface $fileWriter,
    ) {
    }

    public function handle(int $reportId): void
    {
        $report = $this->findOrFail($reportId);

        $this->reports->markAsProcessing($report);
        $this->pause();

        $rows = $this->viewRepository->fetchRows();
        $this->reports->updateProgress($report, 20);
        $this->pause();

        $authors = $this->groupByAuthor($rows);
        $this->reports->updateProgress($report, 40);
        $this->pause();

        $total = count($authors);
        $done = 0;
        foreach ($authors as $authorId => $author) {
            $authors[$authorId] = $this->summarize($author);
            $done++;
            $this->reports->updateProgress($report, 40 + (int) floor(($done / max($total, 1)) * 50));
            $this->pause();
        }

        $path = $this->fileWriter->write("books-report-{$report->id}.html", [
            'authors' => array_values($authors),
            'totalBooks' => count(array_unique(array_column($rows, 'book_id'))),
            'generatedAt' => now()->format('d/m/Y H:i:s'),
        ]);
        $this->reports->updateProgress($report, 95);

        $this->reports->markAsCompleted($report, $path);
    }

    public function fail(int $reportId, string $message): void
    {
        $report = $this->reports->findById($reportId);

        if ($report !== null && $report->status !== ReportModel::STATUS_COMPLETED) {
            $this->reports->markAsFailed($report, $message);
        }
    }

    private function findOrFail(int $reportId): ReportModel
    {
        return $this->reports->findById($reportId)
            ?? throw ReportNotFoundException::withId($reportId);
    }

    private function groupByAuthor(array $rows): array
    {
        $authors = [];

        foreach ($rows as $row) {
            $authorId = (int) $row['author_id'];
            $bookId = (int) $row['book_id'];

            $authors[$authorId] ??= ['name' => $row['author_name'], 'books' => []];

            $authors[$authorId]['books'][$bookId] ??= [
                'title' => $row['book_title'],
                'publisher' => $row['publisher'],
                'edition' => (int) $row['edition'],
                'year' => $row['publication_year'],
                'price' => (float) $row['price'],
                'subjects' => [],
            ];

            if ($row['subject'] !== null) {
                $authors[$authorId]['books'][$bookId]['subjects'][] = $row['subject'];
            }
        }

        return $authors;
    }

    private function summarize(array $author): array
    {
        $books = array_map(function (array $book) {
            $book['priceFormatted'] = (string) new Money($book['price']);

            return $book;
        }, array_values($author['books']));

        $sum = array_sum(array_column($books, 'price'));

        return [
            'name' => $author['name'],
            'books' => $books,
            'totalBooks' => count($books),
            'totalFormatted' => (string) new Money($sum),
        ];
    }

    private function pause(): void
    {
        $delay = (int) config('reports.step_delay_ms', 0);

        if ($delay > 0) {
            usleep($delay * 1000);
        }
    }
}
