<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Books\Domain\AuthorModel;
use App\Modules\Books\Domain\BookModel;
use App\Modules\Books\Domain\SubjectModel;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['Clean Code', 'Prentice Hall', 1, '2008', 89.90, ['Robert C. Martin'], ['Programming', 'Best Practices']],
            ['Clean Architecture', 'Prentice Hall', 1, '2017', 79.90, ['Robert C. Martin'], ['Architecture', 'Best Practices']],
            ['Domain-Driven Design', 'Addison-Wesley', 1, '2003', 129.90, ['Eric Evans'], ['Architecture', 'Programming']],
            ['Implementing Domain-Driven Design', 'Addison-Wesley', 1, '2013', 119.00, ['Vaughn Vernon'], ['Architecture', 'Programming']],
            ['Refactoring', 'Addison-Wesley', 2, '2018', 109.90, ['Martin Fowler', 'Kent Beck'], ['Programming', 'Best Practices']],
            ['Patterns of Enterprise App Architecture', 'Addison-Wesley', 1, '2002', 99.50, ['Martin Fowler'], ['Architecture', 'Design Patterns']],
            ['Design Patterns', 'Addison-Wesley', 1, '1994', 94.90, ['Erich Gamma', 'Richard Helm', 'Ralph Johnson', 'John Vlissides'], ['Design Patterns', 'Programming']],
            ['The Pragmatic Programmer', 'Addison-Wesley', 2, '2019', 84.00, ['Andrew Hunt', 'David Thomas'], ['Programming', 'Best Practices']],
            ['Test-Driven Development', 'Addison-Wesley', 1, '2002', 69.90, ['Kent Beck'], ['Testing', 'Agile']],
            ['Extreme Programming Explained', 'Addison-Wesley', 2, '2004', 59.90, ['Kent Beck'], ['Agile']],
            ['Dom Casmurro', 'Penguin Companhia', 1, '1899', 39.90, ['Machado de Assis'], ['Novel', 'Literature']],
            ['Memórias Póstumas de Brás Cubas', 'Penguin Companhia', 1, '1881', 44.90, ['Machado de Assis'], ['Novel', 'Literature']],
            ['A Hora da Estrela', 'Rocco', 3, '1977', 42.00, ['Clarice Lispector'], ['Novel', 'Literature']],
            ['Perto do Coração Selvagem', 'Rocco', 2, '1943', 49.90, ['Clarice Lispector'], ['Novel']],
            ['Vidas Secas', 'Record', 5, '1938', 34.90, ['Graciliano Ramos'], ['Novel', 'Literature']],
            ['São Bernardo', 'Record', 4, '1934', 36.90, ['Graciliano Ramos'], ['Literature']],
        ];

        foreach ($books as [$title, $publisher, $edition, $year, $price, $authors, $subjects]) {
            $book = BookModel::firstOrCreate(
                ['title' => $title],
                ['publisher' => $publisher, 'edition' => $edition, 'publication_year' => $year, 'price' => $price],
            );

            $book->authors()->sync(AuthorModel::whereIn('name', $authors)->pluck('id')->all());
            $book->subjects()->sync(SubjectModel::whereIn('description', $subjects)->pluck('id')->all());
        }
    }
}
