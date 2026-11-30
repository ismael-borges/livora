<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\CommandHandler;

use App\Modules\Books\Application\DTOs\Inputs\UpdateSubjectInputDTO;
use App\Modules\Books\Application\DTOs\Outputs\SubjectOutputDTO;
use App\Modules\Books\Application\Repositories\SubjectRepositoryInterface;
use App\Modules\Books\Domain\Exceptions\SubjectNotFoundException;

final class UpdateSubjectCommandHandler
{
    public function __construct(private readonly SubjectRepositoryInterface $repository)
    {
    }

    public function handle(UpdateSubjectInputDTO $input): SubjectOutputDTO
    {
        $subject = $this->repository->findById($input->id)
            ?? throw SubjectNotFoundException::withId($input->id);

        return SubjectOutputDTO::fromModel($this->repository->update($subject, $input));
    }
}
