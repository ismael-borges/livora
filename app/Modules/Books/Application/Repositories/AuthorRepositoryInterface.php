<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\Repositories;

use App\Modules\Books\Application\DTOs\Inputs\CreateAuthorInputDTO;
use App\Modules\Books\Application\DTOs\Inputs\UpdateAuthorInputDTO;
use App\Modules\Books\Domain\AuthorModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface AuthorRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator;
    
    public function all(): Collection;

    public function findById(int $id): ?AuthorModel;

    public function create(CreateAuthorInputDTO $input): AuthorModel;

    public function update(AuthorModel $author, UpdateAuthorInputDTO $input): AuthorModel;

    public function delete(AuthorModel $author): void;
}
