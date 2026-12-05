<?php

namespace App\Http\Requests\Pages\SectionPages;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdatePageSectionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'nullable', 'string', 'max:255'],
            'content' => ['sometimes', 'array'],
            'id' => ['prohibited'],
            'page_id' => ['prohibited'],
            'key' => ['prohibited'],
            'position' => ['prohibited'],
            'is_visible' => ['prohibited'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $allowedFields = ['title', 'content', 'id', 'page_id', 'key', 'position', 'is_visible'];

            foreach (array_diff(array_keys($this->all()), $allowedFields) as $field) {
                $validator->errors()->add($field, 'Este campo não é permitido.');
            }
        });
    }
}
