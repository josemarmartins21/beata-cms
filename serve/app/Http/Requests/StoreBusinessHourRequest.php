<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBusinessHourRequest extends FormRequest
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
            'day_of_week' => [
                'required',
                'integer',
                'between:1,7',
                'unique:business_hours,day_of_week',
            ],

            'opens_at' => [
                'nullable',
                'required_with:closes_at',
                'date_format:H:i',
            ],

            'closes_at' => [
                'nullable',
                'required_with:opens_at',
                'date_format:H:i',
                'after:opens_at',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'day_of_week' => 'dia da semana',
            'opens_at' => 'hora de abertura',
            'closes_at' => 'hora de encerramento',
        ];
    }
}
