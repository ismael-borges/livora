<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\QueryHandler;

use App\Modules\Books\Application\DTOs\Outputs\SubjectListOutputDTO;
use App\Modules\Books\Application\DTOs\Outputs\SubjectOutputDTO;
use App\Modules\Books\Application\Repositories\SubjectRepositoryInterface;

final class ListSubjectsQueryHandler
{
    public function __construct(private readonly SubjectRepositoryInterface $repository)
    {
    }

    public function handle(int $perPage = 10): SubjectListOutputDTO
    {
        $paginator = $this->repository->paginate($perPage);

        return new SubjectListOutputDTO(
            items: array_map(SubjectOutputDTO::fromModel(...), $paginator->items()),
            paginator: $paginator,
        );
    }
}
