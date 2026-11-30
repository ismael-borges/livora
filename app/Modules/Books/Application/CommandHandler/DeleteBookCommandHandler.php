<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\CommandHandler;

use App\Modules\Books\Application\DTOs\Inputs\DeleteBookInputDTO;
use App\Modules\Books\Application\Repositories\BookRepositoryInterface;
use App\Modules\Books\Domain\Exceptions\BookNotFoundException;

final class DeleteBookCommandHandler
{
    public function __construct(private readonly BookRepositoryInterface $repository)
    {
    }

    public function handle(DeleteBookInputDTO $input): void
    {
        $book = $this->repository->findById($input->id)
            ?? throw BookNotFoundException::withId($input->id);

        $this->repository->delete($book);
    }
}
