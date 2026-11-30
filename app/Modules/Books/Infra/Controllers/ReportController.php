<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Books\Application\CommandHandler\CreateReportCommandHandler;
use App\Modules\Books\Application\QueryHandler\GetReportByIdQueryHandler;
use App\Modules\Books\Application\QueryHandler\ListReportsQueryHandler;
use App\Modules\Books\Infra\Jobs\GenerateBooksReportJob;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ReportController extends Controller
{
    public function __construct(
        private readonly ListReportsQueryHandler $list,
        private readonly GetReportByIdQueryHandler $getById,
        private readonly CreateReportCommandHandler $create,
    ) {
    }

    public function index(): View
    {
        return view('reports.index', ['reports' => $this->list->handle()]);
    }

    public function store(): RedirectResponse
    {
        $report = $this->create->handle();

        GenerateBooksReportJob::dispatch($report->id);

        return redirect()->route('reports.show', $report->id);
    }

    public function show(int $report): View
    {
        return view('reports.show', ['report' => $this->getById->handle($report)]);
    }

    public function status(int $report): JsonResponse
    {
        $dto = $this->getById->handle($report);

        return response()->json([
            'status' => $dto->status,
            'statusLabel' => $dto->statusLabel,
            'progress' => $dto->progress,
            'finished' => $dto->isFinished(),
            'url' => $dto->filePath ? asset($dto->filePath) : null,
            'error' => $dto->errorMessage,
        ]);
    }
}
