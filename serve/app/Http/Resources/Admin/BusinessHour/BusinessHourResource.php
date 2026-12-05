<?php

namespace App\Http\Resources\Admin\BusinessHour;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BusinessHourResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $daysOfWeek = [
            'Domingo' => 1,
            'Segunda-feira' => 2,
            'Terça-feira' => 3,
            'Quarta-feira' => 4,
            'Quinta-feira' => 5,
            'Sexta-feira' => 6,
            'Sábado' => 7,
        ];

        return [
            'id' => $this->id,
            'day_of_week' => array_search($this->day_of_week, $daysOfWeek),
            'opens_at' => $this->opens_at?->format('H:i:s'),
            'closes_at' => $this->closes_at?->format('H:i:s'),
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
