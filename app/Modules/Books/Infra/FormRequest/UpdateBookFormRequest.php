<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\FormRequest;

use App\Modules\Books\Application\DTOs\Inputs\UpdateBookInputDTO;

class UpdateBookFormRequest extends StoreBookFormRequest
{
    public function toUpdateInput(int $id): UpdateBookInputDTO
    {
        $data = $this->validated();

        return new UpdateBookInputDTO(
            id: $id,
            title: $data['title'],
            publisher: $data['publisher'],
            edition: (int) $data['edition'],
            publicationYear: $data['publication_year'],
            price: (float) $data['price'],
            authorIds: array_map('intval', $data['authors']),
            subjectIds: array_map('intval', $data['subjects'] ?? []),
        );
    }
}
