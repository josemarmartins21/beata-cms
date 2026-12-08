<?php

namespace App\Http\Resources\Public\BusinessHour;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicBusinessHourResource extends JsonResource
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
            'is_open' => $this->isOpen($this->opens_at, $this->closes_at),
        ];
    }

    public function isOpen(?Carbon $opensAt, ?Carbon $closesAt): bool
    {
        if (is_null($opensAt) AND is_null($closesAt)) return false;

        if (now()->between($opensAt, $closesAt)) return true;

        if ($closesAt->greaterThan(now()))  return false;

        return ! $opensAt->greaterThan(now());
    }
}
