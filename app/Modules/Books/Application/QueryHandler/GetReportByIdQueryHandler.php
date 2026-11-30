<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\QueryHandler;

use App\Modules\Books\Application\DTOs\Outputs\ReportOutputDTO;
use App\Modules\Books\Application\Repositories\ReportRepositoryInterface;
use App\Modules\Books\Domain\Exceptions\ReportNotFoundException;

final class GetReportByIdQueryHandler
{
    public function __construct(private readonly ReportRepositoryInterface $reports)
    {
    }

    public function handle(int $id): ReportOutputDTO
    {
        $report = $this->reports->findById($id)
            ?? throw ReportNotFoundException::withId($id);

        return ReportOutputDTO::fromModel($report);
    }
}
