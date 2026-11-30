<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\CommandHandler;

use App\Modules\Books\Application\DTOs\Outputs\ReportOutputDTO;
use App\Modules\Books\Application\Repositories\ReportRepositoryInterface;

final class CreateReportCommandHandler
{
    public function __construct(private readonly ReportRepositoryInterface $reports)
    {
    }

    public function handle(): ReportOutputDTO
    {
        return ReportOutputDTO::fromModel($this->reports->create());
    }
}
