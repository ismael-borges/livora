<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\FormRequest;

use App\Modules\Books\Application\DTOs\Inputs\UpdateAuthorInputDTO;

class UpdateAuthorFormRequest extends StoreAuthorFormRequest
{
    public function toUpdateInput(int $id): UpdateAuthorInputDTO
    {
        return new UpdateAuthorInputDTO($id, $this->validated('name'));
    }
}
