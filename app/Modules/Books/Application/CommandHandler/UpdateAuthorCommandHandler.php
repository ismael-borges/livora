<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\CommandHandler;

use App\Modules\Books\Application\DTOs\Inputs\UpdateAuthorInputDTO;
use App\Modules\Books\Application\DTOs\Outputs\AuthorOutputDTO;
use App\Modules\Books\Application\Repositories\AuthorRepositoryInterface;
use App\Modules\Books\Domain\Exceptions\AuthorNotFoundException;

final class UpdateAuthorCommandHandler
{
    public function __construct(private readonly AuthorRepositoryInterface $repository)
    {
    }

    public function handle(UpdateAuthorInputDTO $input): AuthorOutputDTO
    {
        $author = $this->repository->findById($input->id)
            ?? throw AuthorNotFoundException::withId($input->id);

        return AuthorOutputDTO::fromModel($this->repository->update($author, $input));
    }
}
