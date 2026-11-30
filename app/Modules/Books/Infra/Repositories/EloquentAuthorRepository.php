<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\Repositories;

use App\Modules\Books\Application\DTOs\Inputs\CreateAuthorInputDTO;
use App\Modules\Books\Application\DTOs\Inputs\UpdateAuthorInputDTO;
use App\Modules\Books\Application\Repositories\AuthorRepositoryInterface;
use App\Modules\Books\Domain\AuthorModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

final class EloquentAuthorRepository implements AuthorRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return AuthorModel::withCount('books')->orderBy('name')->paginate($perPage);
    }

    public function all(): Collection
    {
        return AuthorModel::orderBy('name')->get();
    }

    public function findById(int $id): ?AuthorModel
    {
        return AuthorModel::withCount('books')->find($id);
    }

    public function create(CreateAuthorInputDTO $input): AuthorModel
    {
        return AuthorModel::create(['name' => $input->name]);
    }

    public function update(AuthorModel $author, UpdateAuthorInputDTO $input): AuthorModel
    {
        $author->update(['name' => $input->name]);

        return $author;
    }

    public function delete(AuthorModel $author): void
    {
        $author->delete();
    }
}
