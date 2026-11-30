<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\Repositories;

use App\Modules\Books\Application\DTOs\Inputs\CreateSubjectInputDTO;
use App\Modules\Books\Application\DTOs\Inputs\UpdateSubjectInputDTO;
use App\Modules\Books\Application\Repositories\SubjectRepositoryInterface;
use App\Modules\Books\Domain\SubjectModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

final class EloquentSubjectRepository implements SubjectRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return SubjectModel::withCount('books')->orderBy('description')->paginate($perPage);
    }

    public function all(): Collection
    {
        return SubjectModel::orderBy('description')->get();
    }

    public function findById(int $id): ?SubjectModel
    {
        return SubjectModel::withCount('books')->find($id);
    }

    public function create(CreateSubjectInputDTO $input): SubjectModel
    {
        return SubjectModel::create(['description' => $input->description]);
    }

    public function update(SubjectModel $subject, UpdateSubjectInputDTO $input): SubjectModel
    {
        $subject->update(['description' => $input->description]);

        return $subject;
    }

    public function delete(SubjectModel $subject): void
    {
        $subject->delete();
    }
}
