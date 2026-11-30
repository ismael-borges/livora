<?php

declare(strict_types=1);

namespace App\Modules\Books\Domain;

use Illuminate\Database\Eloquent\Model;

class ReportModel extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_FAILED = 'failed';

    protected $table = 'reports';

    protected $fillable = ['status', 'progress', 'file_path', 'error_message', 'finished_at'];

    protected function casts(): array
    {
        return [
            'progress' => 'integer',
            'finished_at' => 'datetime',
        ];
    }
}
