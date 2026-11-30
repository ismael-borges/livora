<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\Jobs;

use App\Modules\Books\Application\CommandHandler\GenerateBooksReportCommandHandler;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class GenerateBooksReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public function __construct(public readonly int $reportId)
    {
    }

    public function handle(GenerateBooksReportCommandHandler $handler): void
    {
        $handler->handle($this->reportId);
    }

    public function failed(Throwable $exception): void
    {
        app(GenerateBooksReportCommandHandler::class)->fail($this->reportId, $exception->getMessage());
    }
}
