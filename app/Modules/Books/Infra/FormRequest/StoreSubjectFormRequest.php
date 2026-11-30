<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\FormRequest;

use App\Modules\Books\Application\DTOs\Inputs\CreateSubjectInputDTO;
use Illuminate\Foundation\Http\FormRequest;

class StoreSubjectFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'description' => ['required', 'string', 'max:20'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('description'))) {
            $this->merge(['description' => trim($this->input('description'))]);
        }
    }

    public function toInput(): CreateSubjectInputDTO
    {
        return new CreateSubjectInputDTO($this->validated('description'));
    }
}
