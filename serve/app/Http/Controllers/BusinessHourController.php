<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidBusinessHoursException;
use App\Http\Requests\UpdateBusinessHourRequest;
use App\Http\Resources\Admin\BusinessHourResource;
use App\Models\BusinessHour;
use App\Services\Contracts\BusinessHourInterface;
use App\Traits\HttpResponse;
use App\Traits\PermissionChecker;
use Exception;
use Illuminate\Http\JsonResponse;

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
     * Update the specified resource in storage.
     */
    public function update(UpdateBusinessHourRequest $request, BusinessHour $businessHour)
    {
        try {

            $this->checkPermission('update', BusinessHour::class);
            $this->businessHourService->update($request->validated(), $businessHour);

            return $this->success($businessHour->toResource(BusinessHourResource::class), 'Actualização de horário de funcionamento bem sucedida!');

        } catch (InvalidBusinessHoursException $exception) {
            return $this->error($exception->getMessage(), 422);
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }
}
