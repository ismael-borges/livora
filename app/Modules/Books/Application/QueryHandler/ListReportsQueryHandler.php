<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\QueryHandler;

use App\Modules\Books\Application\DTOs\Outputs\ReportOutputDTO;
use App\Modules\Books\Application\Repositories\ReportRepositoryInterface;

final class ListReportsQueryHandler
{
    public function __construct(private readonly ReportRepositoryInterface $reports)
    {
    }

    public function handle(int $limit = 10): array
    {
        return $this->reports->latest($limit)
            ->map(ReportOutputDTO::fromModel(...))
            ->all();
    }
}
