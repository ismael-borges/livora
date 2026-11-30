<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\CommandHandler;

use App\Modules\Books\Application\DTOs\Inputs\DeleteAuthorInputDTO;
use App\Modules\Books\Application\Repositories\AuthorRepositoryInterface;
use App\Modules\Books\Domain\Exceptions\AuthorNotFoundException;

final class DeleteAuthorCommandHandler
{
    public function __construct(private readonly AuthorRepositoryInterface $repository)
    {
    }

    public function handle(DeleteAuthorInputDTO $input): void
    {
        $author = $this->repository->findById($input->id)
            ?? throw AuthorNotFoundException::withId($input->id);

        $this->repository->delete($author);
    }
}
