<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\CommandHandler;

use App\Modules\Books\Application\DTOs\Inputs\UpdateBookInputDTO;
use App\Modules\Books\Application\DTOs\Outputs\BookOutputDTO;
use App\Modules\Books\Application\Repositories\BookRepositoryInterface;
use App\Modules\Books\Domain\Exceptions\BookNotFoundException;

final class UpdateBookCommandHandler
{
    public function __construct(private readonly BookRepositoryInterface $repository)
    {
    }

    public function handle(UpdateBookInputDTO $input): BookOutputDTO
    {
        $book = $this->repository->findById($input->id)
            ?? throw BookNotFoundException::withId($input->id);

        return BookOutputDTO::fromModel($this->repository->update($book, $input));
    }
}
