<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\QueryHandler;

use App\Modules\Books\Application\DTOs\Outputs\BookFormOptionsOutputDTO;
use App\Modules\Books\Application\Repositories\AuthorRepositoryInterface;
use App\Modules\Books\Application\Repositories\SubjectRepositoryInterface;

final class GetBookFormOptionsQueryHandler
{
    public function __construct(
        private readonly AuthorRepositoryInterface $authors,
        private readonly SubjectRepositoryInterface $subjects,
    ) {
    }

    public function handle(): BookFormOptionsOutputDTO
    {
        return new BookFormOptionsOutputDTO(
            authors: $this->authors->all()->pluck('name', 'id')->all(),
            subjects: $this->subjects->all()->pluck('description', 'id')->all(),
        );
    }
}
