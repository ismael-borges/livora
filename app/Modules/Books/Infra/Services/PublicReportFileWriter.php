<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\Services;

use App\Modules\Books\Application\Contracts\ReportFileWriterInterface;
use App\Modules\Books\Domain\Exceptions\ReportFileException;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\File;

final class PublicReportFileWriter implements ReportFileWriterInterface
{
    public function write(string $filename, array $data): string
    {
        $relativeDir = trim((string) config('reports.directory', 'report-files'), '/');
        $directory = public_path($relativeDir);

        File::ensureDirectoryExists($directory, 0755);

        if (! is_writable($directory)) {
            throw ReportFileException::notWritable($directory);
        }

        $pdf = $this->renderPdf(view('reports.output.books', $data)->render());
        $path = $directory.DIRECTORY_SEPARATOR.$filename;

        if (File::put($path, $pdf) === false) {
            throw ReportFileException::writeFailed($path);
        }

        return $relativeDir.'/'.$filename;
    }

    private function renderPdf(string $html): string
    {
        $tempDir = storage_path('app/private/dompdf');
        File::ensureDirectoryExists($tempDir);

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('tempDir', $tempDir);
        $options->set('isRemoteEnabled', false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }
}
