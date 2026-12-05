<?php

namespace App\Http\Requests\SocialLinks;

use Illuminate\Foundation\Http\FormRequest;

class StoreSocialLinkRequest extends FormRequest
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
            'platform' => ['required', 'string', 'max:50', 'unique:social_links,platform'],
            'url' => ['required', 'string', 'url', 'max:255', 'unique:social_links,url'],
            'is_active' => ['required', 'boolean'],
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
