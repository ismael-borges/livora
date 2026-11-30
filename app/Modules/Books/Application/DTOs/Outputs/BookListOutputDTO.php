<?php

declare(strict_types=1);

namespace App\Modules\Books\Application\DTOs\Outputs;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class BookListOutputDTO
{
    public function __construct(
        public array $items,
        public LengthAwarePaginator $paginator,
    ) {
    }
}
