<?php

namespace App\Services\BusinessHours;

use App\Exceptions\InvalidBusinessHoursException;
use App\Factories\BusinessHoursValidatorFactory;
use App\Models\BusinessHour;
use App\Services\BusinessHours\Contracts\BusinessHourInterface;
use Illuminate\Support\Facades\Log;

class BusinessHourService implements BusinessHourInterface
{
    private BusinessHoursValidator $businessHourValidator;

    public function __construct()
    {
        $this->businessHourValidator = BusinessHoursValidatorFactory::create();
    }

    public function index()
    {
        try {

            return BusinessHour::query()
                ->orderBy('day_of_week')
                ->get();

        } catch (\Throwable $th) {
            Log::error('BusinessHourService - index method failed', [
                'message' => $th->getMessage(),
            ]);

            throw new \Exception('Erro ao recuperar horas de funcionamento. Por favor, tente novamente');
        }
    }

    public function update($data, BusinessHour $businessHour): void
    {
        try {

            if (array_key_exists('opens_at', $data) && array_key_exists('closes_at', $data)) {
                if (is_null($data['opens_at']) AND is_null($data['closes_at'])) {
                    $businessHour->updateOrFail([
                        'day_of_week' => array_key_exists('day_of_week', $data) ? $data['day_of_week'] : $businessHour->day_of_week,
                        'opens_at' => null,
                        'closes_at' => null,
                    ]);

                    return;
                }
            }


            if (array_key_exists('opens_at', $data) && array_key_exists('closes_at', $data)) {
                $this->validateBusinessHours($data['opens_at'], $data['closes_at']);
            }

            if (array_key_exists('opens_at', $data) && ! array_key_exists('closes_at', $data)) {
                $this->validateBusinessHours($data['opens_at'], $businessHour->closes_at->format('H:i'));
                $data['closes_at'] = $businessHour->closes_at->format('H:i');
            }

            if (array_key_exists('closes_at', $data) && ! array_key_exists('opens_at', $data)) {
                $this->validateBusinessHours($businessHour->opens_at->format('H:i'), $data['closes_at']);
                $data['opens_at'] = $businessHour->opens_at->format('H:i');
            }

            $businessHour->updateOrFail([
                'day_of_week' => array_key_exists('day_of_week', $data) ? $data['day_of_week'] : $businessHour->day_of_week,
                'opens_at' => $data['opens_at'],
                'closes_at' => $data['closes_at'],
            ]);

        } catch (InvalidBusinessHoursException $th) {
            throw new \Exception($th->getMessage(), 422);
        } catch (\Throwable $th) {
            Log::error('BusinessHourService - update method failed', [
                'message' => $th->getMessage(),
                'stack' => $th->getTraceAsString(),
            ]);

            throw new \Exception('Erro ao atualizar horas de funcionamento. Por favor, tente novamente');
        }
    }

    private function validateBusinessHours(string $opensAt, string $closesAt): void
    {
        if ($this->businessHourValidator->validate($opensAt, $closesAt) === false) {
            throw new InvalidBusinessHoursException;
        }
    }
}
