<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\CommandHandler;

use App\Modules\Books\Application\DTOs\Inputs\CreateSubjectInputDTO;
use App\Modules\Books\Application\DTOs\Outputs\SubjectOutputDTO;
use App\Modules\Books\Application\Repositories\SubjectRepositoryInterface;

final class CreateSubjectCommandHandler
{
    public function __construct(private readonly SubjectRepositoryInterface $repository)
    {
    }

    public function handle(CreateSubjectInputDTO $input): SubjectOutputDTO
    {
        return SubjectOutputDTO::fromModel($this->repository->create($input));
    }
}
