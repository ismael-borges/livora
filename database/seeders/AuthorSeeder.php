<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Books\Domain\AuthorModel;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    public const NAMES = [
        'Robert C. Martin',
        'Eric Evans',
        'Martin Fowler',
        'Erich Gamma',
        'Richard Helm',
        'Ralph Johnson',
        'John Vlissides',
        'Andrew Hunt',
        'David Thomas',
        'Kent Beck',
        'Vaughn Vernon',
        'Machado de Assis',
        'Clarice Lispector',
        'Graciliano Ramos',
    ];

    public function run(): void
    {
        foreach (self::NAMES as $name) {
            AuthorModel::firstOrCreate(['name' => $name]);
        }
    }
}
