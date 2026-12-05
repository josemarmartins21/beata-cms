<?php

namespace App\Http\Controllers\WebsiteSettings;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\WebsiteSettings\WebsiteSettingResource;
use App\Models\WebsiteSetting;
use App\Services\WebsiteSettings\Contracts\WebsiteSettingInterface;
use App\Traits\HttpResponse;
use App\Traits\PermissionChecker;
use Exception;

class ToggleWebsiteSettingStatusController extends Controller
{
    use HttpResponse, PermissionChecker;

    public function __construct(
        private readonly WebsiteSettingInterface $websiteSettingService
    ) {}

    public function __invoke(WebsiteSetting $websiteSetting)
    {
        try {
            $this->checkPermission('changeStatus', WebsiteSetting::class);

            $updatedWebsiteSetting = $this->websiteSettingService->active($websiteSetting);

            return $this->success(
                $updatedWebsiteSetting->toResource(WebsiteSettingResource::class),
                'Configuração do site activada com sucesso.'
            );
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }
}
