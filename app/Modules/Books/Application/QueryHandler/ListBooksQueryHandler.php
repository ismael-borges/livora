<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\QueryHandler;

use App\Modules\Books\Application\DTOs\Outputs\BookListOutputDTO;
use App\Modules\Books\Application\DTOs\Outputs\BookOutputDTO;
use App\Modules\Books\Application\Repositories\BookRepositoryInterface;

final class ListBooksQueryHandler
{
    public function __construct(private readonly BookRepositoryInterface $repository)
    {
    }

    public function handle(int $perPage = 10): BookListOutputDTO
    {
        $paginator = $this->repository->paginate($perPage);

        return new BookListOutputDTO(
            items: array_map(BookOutputDTO::fromModel(...), $paginator->items()),
            paginator: $paginator,
        );
    }
}
