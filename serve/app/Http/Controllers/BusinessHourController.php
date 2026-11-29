<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidBusinessHoursException;
use App\Http\Requests\StoreBusinessHourRequest;
use App\Http\Requests\UpdateBusinessHourRequest;
use App\Http\Resources\Admin\BusinessHourResource;
use App\Models\BusinessHour;
use App\Services\Contracts\BusinessHourInterface;
use App\Traits\HttpResponse;
use App\Traits\PermissionChecker;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class BusinessHourController extends Controller
{
    use HttpResponse, PermissionChecker;

    public function __construct(
        private readonly BusinessHourInterface $businessHourService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse | array
    {
        try {

            $this->checkPermission('viewAny', BusinessHour::class);

            return $this->success(
                BusinessHourResource::collection($this->businessHourService->index()),
                'Horários de funcionamento recuperados com sucesso.'
            );
        } catch (InvalidBusinessHoursException $exception) {
            return $this->error($exception->getMessage(), 422);
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBusinessHourRequest $request)
    {
        try {

            $this->businessHourService->store($request->validated());

            return $this->success([], 'Horário de funcionamento salvo com sucesso!', 201);

        } catch (InvalidBusinessHoursException $exception) {
            return $this->error($exception->getMessage(), 422);
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBusinessHourRequest $request, BusinessHour $businessHour)
    {
        try {

            $this->businessHourService->update($request->validated(), $businessHour);

            return $this->success($businessHour->toResource(BusinessHourResource::class), 'Actualização de horário de funcionamento bem sucedida!');

        } catch (InvalidBusinessHoursException $exception) {
            return $this->error($exception->getMessage(), 422);
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BusinessHour $businessHour)
    {
        try {

            $this->businessHourService->delete($businessHour);

            return $this->success([], 'Horário de funcionamento excluído com sucesso!', 204);

        } catch (InvalidBusinessHoursException $exception) {
            return $this->error($exception->getMessage(), 422);
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }
}
