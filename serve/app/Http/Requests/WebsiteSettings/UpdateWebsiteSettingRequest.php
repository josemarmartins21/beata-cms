<?php

namespace App\Http\Requests\WebsiteSettings;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateWebsiteSettingRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:100',
            ],

            'description' => [
                'sometimes',
                'nullable',
                'string',
            ],

            'logo' => [
                'sometimes',
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:2048',
            ],

            'phone' => [
                'sometimes',
                'required',
                'string',
                'max:25',
                'regex:/^(?:\+244|00244)?(?:22|9[1-9])\d{7}$/',
            ],

            'email' => [
                'sometimes',
                'nullable',
                'email',
                'max:150',
            ],

            'address' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],

            'plus_code' => [
                'sometimes',
                'nullable',
                'string',
                'max:30',
            ],

            'latitude' => [
                'sometimes',
                'nullable',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'sometimes',
                'nullable',
                'numeric',
                'between:-180,180',
            ],

            'currency' => [
                'sometimes',
                'required',
                'string',
                'min:1',
                'max:3',
                'in:AKZ,AOA,KZ',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nome do estabelecimento',
            'description' => 'descrição',
            'logo' => 'logótipo',
            'phone' => 'número de telefone',
            'email' => 'endereço de e-mail',
            'address' => 'endereço',
            'plus_code' => 'código Plus',
            'latitude' => 'latitude',
            'longitude' => 'longitude',
            'currency' => 'moeda',
            'is_active' => 'estado de activação',
        ];
    }
}
