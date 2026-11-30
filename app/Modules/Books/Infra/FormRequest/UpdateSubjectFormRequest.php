<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\FormRequest;

use App\Modules\Books\Application\DTOs\Inputs\UpdateSubjectInputDTO;

class UpdateSubjectFormRequest extends StoreSubjectFormRequest
{
    public function toUpdateInput(int $id): UpdateSubjectInputDTO
    {
        return new UpdateSubjectInputDTO($id, $this->validated('description'));
    }
}
