<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\QueryHandler;

use App\Modules\Books\Application\DTOs\Outputs\AuthorOutputDTO;
use App\Modules\Books\Application\Repositories\AuthorRepositoryInterface;
use App\Modules\Books\Domain\Exceptions\AuthorNotFoundException;

final class GetAuthorByIdQueryHandler
{
    public function __construct(private readonly AuthorRepositoryInterface $repository)
    {
    }

    public function handle(int $id): AuthorOutputDTO
    {
        $author = $this->repository->findById($id)
            ?? throw AuthorNotFoundException::withId($id);

        return AuthorOutputDTO::fromModel($author);
    }
}
