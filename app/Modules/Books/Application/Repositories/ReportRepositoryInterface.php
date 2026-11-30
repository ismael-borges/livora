<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\Repositories;

use App\Modules\Books\Domain\ReportModel;
use Illuminate\Support\Collection;

interface ReportRepositoryInterface
{
    public function create(): ReportModel;

    public function findById(int $id): ?ReportModel;

    public function latest(int $limit = 10): Collection;

    public function markAsProcessing(ReportModel $report): void;

    public function updateProgress(ReportModel $report, int $progress): void;

    public function markAsCompleted(ReportModel $report, string $filePath): void;

    public function markAsFailed(ReportModel $report, string $message): void;
}
