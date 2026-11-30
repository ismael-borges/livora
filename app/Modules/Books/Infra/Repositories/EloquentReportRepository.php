<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\Repositories;

use App\Modules\Books\Application\Repositories\ReportRepositoryInterface;
use App\Modules\Books\Domain\ReportModel;
use Illuminate\Support\Collection;

final class EloquentReportRepository implements ReportRepositoryInterface
{
    public function create(): ReportModel
    {
        return ReportModel::create([
            'status' => ReportModel::STATUS_PENDING,
            'progress' => 0,
        ]);
    }

    public function findById(int $id): ?ReportModel
    {
        return ReportModel::find($id);
    }

    public function latest(int $limit = 10): Collection
    {
        return ReportModel::orderByDesc('id')->limit($limit)->get();
    }

    public function markAsProcessing(ReportModel $report): void
    {
        $report->update(['status' => ReportModel::STATUS_PROCESSING, 'progress' => 5]);
    }

    public function updateProgress(ReportModel $report, int $progress): void
    {
        $report->update(['progress' => min($progress, 99)]);
    }

    public function markAsCompleted(ReportModel $report, string $filePath): void
    {
        $report->update([
            'status' => ReportModel::STATUS_COMPLETED,
            'progress' => 100,
            'file_path' => $filePath,
            'error_message' => null,
            'finished_at' => now(),
        ]);
    }

    public function markAsFailed(ReportModel $report, string $message): void
    {
        $report->update([
            'status' => ReportModel::STATUS_FAILED,
            'error_message' => mb_substr($message, 0, 500),
            'finished_at' => now(),
        ]);
    }
}
