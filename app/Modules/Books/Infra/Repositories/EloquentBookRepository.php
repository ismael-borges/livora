<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\Repositories;

use App\Modules\Books\Application\DTOs\Inputs\CreateBookInputDTO;
use App\Modules\Books\Application\DTOs\Inputs\UpdateBookInputDTO;
use App\Modules\Books\Application\Repositories\BookRepositoryInterface;
use App\Modules\Books\Domain\BookModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

final class EloquentBookRepository implements BookRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return BookModel::with(['authors', 'subjects'])->orderBy('title')->paginate($perPage);
    }

    public function findById(int $id): ?BookModel
    {
        return BookModel::with(['authors', 'subjects'])->find($id);
    }

    public function create(CreateBookInputDTO $input): BookModel
    {
        return DB::transaction(function () use ($input) {
            $book = BookModel::create([
                'title' => $input->title,
                'publisher' => $input->publisher,
                'edition' => $input->edition,
                'publication_year' => $input->publicationYear,
                'price' => $input->price,
            ]);

            $book->authors()->sync($input->authorIds);
            $book->subjects()->sync($input->subjectIds);

            return $book->load(['authors', 'subjects']);
        });
    }

    public function update(BookModel $book, UpdateBookInputDTO $input): BookModel
    {
        return DB::transaction(function () use ($book, $input) {
            $book->update([
                'title' => $input->title,
                'publisher' => $input->publisher,
                'edition' => $input->edition,
                'publication_year' => $input->publicationYear,
                'price' => $input->price,
            ]);

            $book->authors()->sync($input->authorIds);
            $book->subjects()->sync($input->subjectIds);

            return $book->load(['authors', 'subjects']);
        });
    }

    public function delete(BookModel $book): void
    {
        $book->delete();
    }
}
