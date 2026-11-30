<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\Repositories;

use App\Modules\Books\Application\DTOs\Inputs\CreateBookInputDTO;
use App\Modules\Books\Application\DTOs\Inputs\UpdateBookInputDTO;
use App\Modules\Books\Domain\BookModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface BookRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator;

    public function findById(int $id): ?BookModel;

    public function create(CreateBookInputDTO $input): BookModel;

    public function update(BookModel $book, UpdateBookInputDTO $input): BookModel;

    public function delete(BookModel $book): void;
}
