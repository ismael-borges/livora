<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\CommandHandler;

use App\Modules\Books\Application\DTOs\Inputs\CreateAuthorInputDTO;
use App\Modules\Books\Application\DTOs\Outputs\AuthorOutputDTO;
use App\Modules\Books\Application\Repositories\AuthorRepositoryInterface;

final class CreateAuthorCommandHandler
{
    public function __construct(private readonly AuthorRepositoryInterface $repository)
    {
    }

    public function handle(CreateAuthorInputDTO $input): AuthorOutputDTO
    {
        return AuthorOutputDTO::fromModel($this->repository->create($input));
    }
}
