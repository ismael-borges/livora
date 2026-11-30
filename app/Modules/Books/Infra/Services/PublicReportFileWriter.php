<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\Services;

use App\Modules\Books\Application\Contracts\ReportFileWriterInterface;
use App\Modules\Books\Domain\Exceptions\ReportFileException;
use Illuminate\Support\Facades\File;

final class PublicReportFileWriter implements ReportFileWriterInterface
{
    public function write(string $filename, array $data): string
    {
        $relativeDir = trim((string) config('reports.directory', 'reports'), '/');
        $directory = public_path($relativeDir);

        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true, true);
        }

        if (! is_writable($directory)) {
            throw ReportFileException::notWritable($directory);
        }

        $html = view('reports.output.books', $data)->render();
        $path = $directory.DIRECTORY_SEPARATOR.$filename;

        if (File::put($path, $html) === false) {
            throw ReportFileException::writeFailed($path);
        }

        return $relativeDir.'/'.$filename;
    }
}
