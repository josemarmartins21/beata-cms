<?php

namespace App\Http\Controllers\WebsiteSettings;

use App\Http\Controllers\Controller;
use App\Http\Requests\WebsiteSettings\StoreWebsiteSettingRequest;
use App\Http\Requests\WebsiteSettings\UpdateWebsiteSettingRequest;
use App\Http\Resources\Admin\WebsiteSettings\WebsiteSettingResource;
use App\Models\WebsiteSetting;
use App\Services\WebsiteSettings\Contracts\WebsiteSettingInterface;
use App\Traits\HttpResponse;
use App\Traits\PermissionChecker;
use Exception;

class WebsiteSettingController extends Controller
{
    use HttpResponse, PermissionChecker;

    public function __construct(
        private readonly WebsiteSettingInterface $websiteSettingService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $this->checkPermission('viewAny', WebsiteSetting::class);

            $websiteSettings = $this->websiteSettingService->index();

            return $this->success(
                WebsiteSettingResource::collection($websiteSettings), 'Website settings retrieved successfully',
            );

        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWebsiteSettingRequest $request)
    {
        try {
            $this->checkPermission('create', WebsiteSetting::class);

            $websiteSetting = $this->websiteSettingService->store($request->validated());

            return $this->success(
                $websiteSetting->toResource(WebsiteSettingResource::class),
                'Website setting created successfully',
                201
            );

        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(WebsiteSetting $websiteSetting)
    {
        try {
            $this->checkPermission('view', WebsiteSetting::class);

            return $this->success(
                $websiteSetting->toResource(WebsiteSettingResource::class),
                'Website setting retrieved successfully'
            );

        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWebsiteSettingRequest $request, WebsiteSetting $websiteSetting)
    {
        try {
            $this->checkPermission('update', WebsiteSetting::class);

            $updatedWebsiteSetting = $this->websiteSettingService->update($request->validated(), $websiteSetting);

            return $this->success(
                $updatedWebsiteSetting->toResource(WebsiteSettingResource::class),
                'Website setting updated successfully'
            );

        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WebsiteSetting $websiteSetting)
    {
        try {
            $this->checkPermission('delete', WebsiteSetting::class);

            $this->websiteSettingService->delete($websiteSetting);

            return $this->success(
                null,
                'Website setting deleted successfully',
                204
            );

        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }
}
