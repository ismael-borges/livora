<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('DROP VIEW IF EXISTS vw_books_by_author_report');

        DB::statement(<<<'SQL'
            CREATE VIEW vw_books_by_author_report AS
            SELECT
                a.id               AS author_id,
                a.name             AS author_name,
                b.id               AS book_id,
                b.title            AS book_title,
                b.publisher        AS publisher,
                b.edition          AS edition,
                b.publication_year AS publication_year,
                b.price            AS price,
                s.description      AS subject
            FROM authors a
            INNER JOIN book_author ba ON ba.author_id = a.id
            INNER JOIN books b        ON b.id = ba.book_id
            LEFT JOIN book_subject bs ON bs.book_id = b.id
            LEFT JOIN subjects s      ON s.id = bs.subject_id
        SQL);
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS vw_books_by_author_report');
    }
};
