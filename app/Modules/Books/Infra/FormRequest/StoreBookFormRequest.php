<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\FormRequest;

use App\Modules\Books\Application\DTOs\Inputs\CreateBookInputDTO;
use App\Modules\Books\Domain\ValueObjects\Money;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:40'],
            'publisher' => ['required', 'string', 'max:40'],
            'edition' => ['required', 'integer', 'min:1'],
            'publication_year' => ['required', 'digits:4'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'authors' => ['required', 'array', 'min:1'],
            'authors.*' => ['integer', 'exists:authors,id'],
            'subjects' => ['nullable', 'array'],
            'subjects.*' => ['integer', 'exists:subjects,id'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $normalized = [];

        foreach (['title', 'publisher'] as $field) {
            if (is_string($this->input($field))) {
                $normalized[$field] = trim($this->input($field));
            }
        }

        if (is_string($this->input('price'))) {
            $normalized['price'] = Money::normalize($this->input('price'));
        }

        $this->merge($normalized);
    }

    public function toInput(): CreateBookInputDTO
    {
        $data = $this->validated();

        return new CreateBookInputDTO(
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
