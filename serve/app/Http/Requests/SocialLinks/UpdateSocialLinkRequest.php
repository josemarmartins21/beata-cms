<?php

namespace App\Http\Requests\SocialLinks;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSocialLinkRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'platform' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('social_links', 'platform')->ignore($this->route('social_link')),
            ],
            'url' => ['sometimes', 'required', 'string', 'url', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'platform' => 'plataforma',
            'url' => 'link',
            'is_active' => 'visibilidade',
        ];
    }
}
