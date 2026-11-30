<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\QueryHandler;

use App\Modules\Books\Application\DTOs\Outputs\AuthorListOutputDTO;
use App\Modules\Books\Application\DTOs\Outputs\AuthorOutputDTO;
use App\Modules\Books\Application\Repositories\AuthorRepositoryInterface;

final class ListAuthorsQueryHandler
{
    public function __construct(private readonly AuthorRepositoryInterface $repository)
    {
    }

    public function handle(int $perPage = 10): AuthorListOutputDTO
    {
        $paginator = $this->repository->paginate($perPage);

        return new AuthorListOutputDTO(
            items: array_map(AuthorOutputDTO::fromModel(...), $paginator->items()),
            paginator: $paginator,
        );
    }
}
