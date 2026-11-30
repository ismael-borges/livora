<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\FormRequest;

use App\Modules\Books\Application\DTOs\Inputs\CreateAuthorInputDTO;
use Illuminate\Foundation\Http\FormRequest;

class StoreAuthorFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:40'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('name'))) {
            $this->merge(['name' => trim($this->input('name'))]);
        }
    }

    public function toInput(): CreateAuthorInputDTO
    {
        return new CreateAuthorInputDTO($this->validated('name'));
    }
}
