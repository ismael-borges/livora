<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\DTOs\Outputs;

use App\Modules\Books\Domain\ReportModel;

final readonly class ReportOutputDTO
{
    public function __construct(
        public int $id,
        public string $status,
        public string $statusLabel,
        public int $progress,
        public ?string $filePath,
        public ?string $errorMessage,
        public string $createdAt,
        public ?string $finishedAt,
    ) {
    }

    public static function fromModel(ReportModel $report): self
    {
        return new self(
            id: (int) $report->id,
            status: $report->status,
            statusLabel: match ($report->status) {
                ReportModel::STATUS_PENDING => 'Na fila',
                ReportModel::STATUS_PROCESSING => 'Gerando',
                ReportModel::STATUS_COMPLETED => 'Concluído',
                ReportModel::STATUS_FAILED => 'Falhou',
                default => $report->status,
            },
            progress: (int) $report->progress,
            filePath: $report->file_path,
            errorMessage: $report->error_message,
            createdAt: $report->created_at->format('d/m/Y H:i:s'),
            finishedAt: $report->finished_at?->format('d/m/Y H:i:s'),
        );
    }

    public function isFinished(): bool
    {
        return in_array($this->status, [ReportModel::STATUS_COMPLETED, ReportModel::STATUS_FAILED], true);
    }
}
