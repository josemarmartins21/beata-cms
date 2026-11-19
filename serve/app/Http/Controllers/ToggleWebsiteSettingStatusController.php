<?php

namespace App\Http\Controllers;

use App\Http\Requests\ToggleWebsiteSettingStatusRequest;
use App\Http\Resources\Admin\WebsiteSettingResource;
use App\Models\WebsiteSetting;
use App\Services\Contracts\WebsiteSettingInterface;
use App\Traits\HttpResponse;

class ToggleWebsiteSettingStatusController extends Controller
{
    use HttpResponse;

    public function __construct(
        private readonly WebsiteSettingInterface $websiteSettingService
    ) {}

    public function __invoke(
        ToggleWebsiteSettingStatusRequest $request,
        WebsiteSetting $websiteSetting
    ) {
        try {
            $updatedWebsiteSetting = $this->websiteSettingService->updateStatus(
                $websiteSetting,
                $request->boolean('is_active')
            );

            return $this->success(
                $updatedWebsiteSetting->toResource(WebsiteSettingResource::class),
                'Estado da configuração atualizado com sucesso.'
            );
        } catch (\Throwable $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }
}
