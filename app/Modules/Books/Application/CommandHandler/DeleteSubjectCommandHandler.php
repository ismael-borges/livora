<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\CommandHandler;

use App\Modules\Books\Application\DTOs\Inputs\DeleteSubjectInputDTO;
use App\Modules\Books\Application\Repositories\SubjectRepositoryInterface;
use App\Modules\Books\Domain\Exceptions\SubjectNotFoundException;

final class DeleteSubjectCommandHandler
{
    public function __construct(private readonly SubjectRepositoryInterface $repository)
    {
    }

    public function handle(DeleteSubjectInputDTO $input): void
    {
        $subject = $this->repository->findById($input->id)
            ?? throw SubjectNotFoundException::withId($input->id);

        $this->repository->delete($subject);
    }
}
