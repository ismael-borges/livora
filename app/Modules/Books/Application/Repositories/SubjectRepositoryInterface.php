<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\Repositories;

use App\Modules\Books\Application\DTOs\Inputs\CreateSubjectInputDTO;
use App\Modules\Books\Application\DTOs\Inputs\UpdateSubjectInputDTO;
use App\Modules\Books\Domain\SubjectModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface SubjectRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator;

    public function all(): Collection;

    public function findById(int $id): ?SubjectModel;

    public function create(CreateSubjectInputDTO $input): SubjectModel;

    public function update(SubjectModel $subject, UpdateSubjectInputDTO $input): SubjectModel;

    public function delete(SubjectModel $subject): void;
}
