<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Modules\Books\Application\CommandHandler\GenerateBooksReportCommandHandler;
use App\Modules\Books\Application\Repositories\BooksReportViewRepositoryInterface;
use App\Modules\Books\Domain\ReportModel;
use App\Modules\Books\Infra\Jobs\GenerateBooksReportJob;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Queue;
use RuntimeException;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private function newReport(): ReportModel
    {
        return ReportModel::create(['status' => ReportModel::STATUS_PENDING, 'progress' => 0]);
    }

    public function test_requesting_a_report_queues_the_job(): void
    {
        Queue::fake();

        $this->post(route('reports.store'))->assertRedirect();

        $report = ReportModel::firstOrFail();
        $this->assertSame(ReportModel::STATUS_PENDING, $report->status);
        Queue::assertPushed(GenerateBooksReportJob::class, fn ($job) => $job->reportId === $report->id);
    }

    public function test_report_is_generated_grouped_by_author_from_the_view(): void
    {
        $this->seed(DatabaseSeeder::class);
        $report = $this->newReport();

        app(GenerateBooksReportCommandHandler::class)->handle($report->id);

        $report->refresh();
        $path = public_path((string) $report->file_path);

        try {
            $this->assertSame(ReportModel::STATUS_COMPLETED, $report->status);
            $this->assertSame(100, $report->progress);
            $this->assertFileExists($path);
            $this->assertStringEndsWith('.pdf', $path);
            $this->assertStringStartsWith('%PDF', File::get($path));
        } finally {
            File::delete($path);
        }
    }

    public function test_status_endpoint_returns_progress_as_json(): void
    {
        $report = $this->newReport();

        $this->getJson(route('reports.status', $report->id))
            ->assertOk()
            ->assertJsonPath('status', 'pending')
            ->assertJsonPath('progress', 0)
            ->assertJsonPath('finished', false)
            ->assertJsonPath('url', null);
    }

    public function test_status_endpoint_returns_404_for_unknown_report(): void
    {
        $this->getJson(route('reports.status', 9999))->assertNotFound();
    }

    public function test_failed_job_marks_report_as_failed(): void
    {
        $report = $this->newReport();

        (new GenerateBooksReportJob($report->id))->failed(new RuntimeException('falha simulada'));

        $report->refresh();
        $this->assertSame(ReportModel::STATUS_FAILED, $report->status);
        $this->assertSame('falha simulada', $report->error_message);
    }

    public function test_index_and_show_pages_render(): void
    {
        $report = $this->newReport();

        $this->get(route('reports.index'))->assertOk()->assertSee('Gerar novo relatório');
        $this->get(route('reports.show', $report->id))->assertOk()->assertSee('Relatório #'.$report->id);
    }

    public function test_report_view_groups_books_by_author(): void
    {
        $this->seed(DatabaseSeeder::class);

        $rows = app(BooksReportViewRepositoryInterface::class)->fetchRows();
        $this->assertNotEmpty($rows);
        
        $count = count(array_filter($rows, fn ($r) => $r['book_title'] === 'Design Patterns' && $r['subject'] === 'Design Patterns'));
        $this->assertSame(4, $count);
    }
}
