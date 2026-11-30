<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\QueryHandler;

use App\Modules\Books\Application\DTOs\Outputs\BookOutputDTO;
use App\Modules\Books\Application\Repositories\BookRepositoryInterface;
use App\Modules\Books\Domain\Exceptions\BookNotFoundException;

final class GetBookByIdQueryHandler
{
    public function __construct(private readonly BookRepositoryInterface $repository)
    {
    }

    public function handle(int $id): BookOutputDTO
    {
        $book = $this->repository->findById($id)
            ?? throw BookNotFoundException::withId($id);

        return BookOutputDTO::fromModel($book);
    }
}
