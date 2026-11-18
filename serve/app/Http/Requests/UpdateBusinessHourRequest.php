<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBusinessHourRequest extends FormRequest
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
        $businessHour = $this->route('business_hour');

        return [
            'day_of_week' => [
                'sometimes',
                'required',
                'integer',
                'between:1,7',
                Rule::unique('business_hours', 'day_of_week')
                    ->ignore($businessHour?->id),
            ],

            'opens_at' => [
                'sometimes',
                'nullable',
                'required_with:closes_at',
                'date_format:H:i',
            ],

            'closes_at' => [
                'sometimes',
                'nullable',
                'required_with:opens_at',
                'date_format:H:i',
                'after:opens_at',
            ],
        ];
    }
}
