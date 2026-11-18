<?php

namespace App\Services;

use App\Exceptions\InvalidBusinessHoursException;
use App\Factories\BusinessHoursValidatorFactory;
use App\Models\BusinessHour;
use App\Services\Contracts\BusinessHourInterface;
use Carbon\Carbon;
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

        
    public function store($data = []): void
    {
        try {

            $this->validateBusinessHours($data['opens_at'], $data['closes_at']);

            BusinessHour::query()->updateOrCreate([
                'day_of_week' => $data['day_of_week']
            ], [
                'opens_at' => $data['opens_at'],
                'closes_at' => $data['closes_at']
            ]);
        } catch (InvalidBusinessHoursException $th) {
            throw $th;
        
        } catch (\Throwable $th) {
            Log::error('BusinessHourService - store method failed', [
                'message' => $th->getMessage(),
            ]);

            throw new \Exception('Erro ao salvar horas de funcionamento. Por favor, tente novamente'); 
        } 
    }

    public function update($data = [], BusinessHour $businessHour): void
    {
        try {
            
           $this->validateBusinessHours($data['opens_at'], $data['closes_at']);
           
            $businessHour->updateOrFail([
                'day_of_week' => $data['day_of_week'],
                'opens_at' => $data['opens_at'],
                'closes_at' => $data['closes_at']
            ]);
            
        } catch (InvalidBusinessHoursException $th) {
            throw $th;
             
        } catch (\Throwable $th) {
            Log::error('BusinessHourService - update method failed', [
                'message' => $th->getMessage(),
            ]);

            throw new \Exception('Erro ao atualizar horas de funcionamento. Por favor, tente novamente'); 
        } 
    }

    private function validateBusinessHours(string $opensAt, string $closesAt): void
    {
         if ($this->businessHourValidator->validate($opensAt, $closesAt) === false) {
            throw new InvalidBusinessHoursException();
        }
    }

    public function delete(BusinessHour $businessHour): void
    {
        try {

            $businessHour->deleteOrFail();

        } catch (\Throwable $th) {
            Log::error('BusinessHourService - delete method failed', [
                'message' => $th->getMessage(),
            ]);

            throw new \Exception('Erro ao deletar horas de funcionamento. Por favor, tente novamente'); 
        }
    }
}
