<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\CommandHandler;

use App\Modules\Books\Application\DTOs\Inputs\CreateBookInputDTO;
use App\Modules\Books\Application\DTOs\Outputs\BookOutputDTO;
use App\Modules\Books\Application\Repositories\BookRepositoryInterface;

final class CreateBookCommandHandler
{
    public function __construct(private readonly BookRepositoryInterface $repository)
    {
    }

    public function handle(CreateBookInputDTO $input): BookOutputDTO
    {
        return BookOutputDTO::fromModel($this->repository->create($input));
    }
}
