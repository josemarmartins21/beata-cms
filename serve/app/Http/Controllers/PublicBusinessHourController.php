<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\BusinessHour\BusinessHourResource;
use App\Http\Resources\Public\BusinessHour\PublicBusinessHourResource;
use App\Models\BusinessHour;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PublicBusinessHourController extends Controller
{
    use HttpResponse;
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        try {
            return $this->success(
                PublicBusinessHourResource::collection(BusinessHour::all()),
                'Horários de funcionamento recuperados com sucesso.'
            );
        } catch (\Throwable $th) {
            Log::error('PublicBusinessHourController - __invoke method failed', [
                'message' => $th->getMessage(),
            ]);

            return $this->error('Erro ao recuperar horas de funcionamento. Por favor, tente novamente', 500);
        }
    }
}
