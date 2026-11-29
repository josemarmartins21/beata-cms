<?php

namespace App\Http\Controllers;

use App\Http\Resources\Admin\PublicWebsiteSettingResource;
use App\Services\Contracts\WebsiteSettingInterface;
use App\Traits\HttpResponse;
use Exception;

class PublicWebsiteSettingController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly WebsiteSettingInterface $websiteSettingService) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        try {
            $websiteSetting = $this->websiteSettingService->publicActive();

            if (! $websiteSetting) {
                return $this->error('Nenhuma configuração activa encontrada.', 404);
            }

            return $this->success($websiteSetting->toResource(PublicWebsiteSettingResource::class));
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }
}
