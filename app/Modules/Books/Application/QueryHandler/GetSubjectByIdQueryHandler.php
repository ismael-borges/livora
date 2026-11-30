<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\QueryHandler;

use App\Modules\Books\Application\DTOs\Outputs\SubjectOutputDTO;
use App\Modules\Books\Application\Repositories\SubjectRepositoryInterface;
use App\Modules\Books\Domain\Exceptions\SubjectNotFoundException;

final class GetSubjectByIdQueryHandler
{
    public function __construct(private readonly SubjectRepositoryInterface $repository)
    {
    }

    public function handle(int $id): SubjectOutputDTO
    {
        $subject = $this->repository->findById($id)
            ?? throw SubjectNotFoundException::withId($id);

        return SubjectOutputDTO::fromModel($subject);
    }
}
