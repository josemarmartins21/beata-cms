<?php

namespace App\Http\Controllers;

use App\Http\Resources\Admin\WebsiteSettingResource;
use App\Models\WebsiteSetting;
use App\Traits\HttpResponse;
use Illuminate\Support\Facades\Log;

class PublicWebsiteSettingController extends Controller
{
    use HttpResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        try {
            
            $websiteSetting = WebsiteSetting::where('is_active', true)->first();

            if (! $websiteSetting) {
                return $this->error('No active website setting found.', 404);
            }

            return $this->success($websiteSetting->toResource(WebsiteSettingResource::class));

        } catch (\Exception $e) {
            Log::error('Error retrieving active website setting' , [
                'exception' => $e->getMessage()
            ]);

            
            return $this->error('Erro ao recuperar as configurações do site. Por favor, tente novamente.');
        }   
    }
}
