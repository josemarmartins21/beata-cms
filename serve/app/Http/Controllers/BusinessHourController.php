<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBusinessHourRequest;
use App\Http\Requests\UpdateBusinessHourRequest;
use App\Http\Resources\BusinessHourResource;
use App\Models\BusinessHour;
use App\Services\Contracts\BusinessHourInterface;
use App\Traits\HttpResponse;

class BusinessHourController extends Controller
{
    use HttpResponse;

    public function __construct(
        private readonly BusinessHourInterface $businessHourService
    )
    {
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {

            return $this->success(
                BusinessHourResource::collection($this->businessHourService->index()),
                'Business hours retrieved successfully'
            );

        } catch (\Exception) {
            return $this->error('Failed to retrieve business hours', 500);
        }       
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBusinessHourRequest $request)
    {
        try {
            
            $this->businessHourService->store($request->validated());

            return $this->success([], "Horário de funcionamento salvo com sucesso!", 201);

        } catch (\Exception $th) {
            return $this->error($th->getMessage(), 500);
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBusinessHourRequest $request, BusinessHour $businessHour)
    {
        try {
            
            $this->businessHourService->update($request->validated(), $businessHour);

            return $this->success($businessHour->toResource(BusinessHourResource::class), "Actualização de horário de funcionamento bem sucedida!");

        } catch (\Exception $th) {
            return $this->error($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BusinessHour $businessHour)
    {
        try {
            
            $this->businessHourService->delete($businessHour);

            return $this->success([], "Horário de funcionamento excluído com sucesso!");

        } catch (\Exception $th) {
            return $this->error($th->getMessage(), 500);
        }
    }
}
