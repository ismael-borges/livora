<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Books\Domain\SubjectModel;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public const DESCRIPTIONS = [
        'Programming',
        'Architecture',
        'Design Patterns',
        'Best Practices',
        'Testing',
        'Agile',
        'Novel',
        'Literature',
    ];

    public function run(): void
    {
        foreach (self::DESCRIPTIONS as $description) {
            SubjectModel::firstOrCreate(['description' => $description]);
        }
    }
}
