<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWebsiteSettingRequest;
use App\Http\Requests\UpdateWebsiteSettingRequest;
use App\Http\Resources\Admin\WebsiteSettingResource;
use App\Models\WebsiteSetting;
use App\Services\Contracts\WebsiteSettingInterface;
use App\Traits\HttpResponse;
use Exception;

class WebsiteSettingController extends Controller
{
    use HttpResponse;

    public function __construct(
        private readonly WebsiteSettingInterface $websiteSettingService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {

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
