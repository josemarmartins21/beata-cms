<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePageRequest;
use App\Http\Resources\Admin\PageResource;
use App\Models\Page;
use App\Services\Contracts\PageInterface;
use App\Traits\HttpResponse;
use App\Traits\PermissionChecker;
use Exception;

class PageController extends Controller
{
    use HttpResponse, PermissionChecker;

    public function __construct(private readonly PageInterface $pageService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $this->checkPermission('viewAny', Page::class);

            return $this->success(PageResource::collection($this->pageService->index()));

        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Page $page)
    {
        $this->checkPermission('view', Page::class);

        return $this->success(new PageResource($this->pageService->show($page)));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePageRequest $request, Page $page)
    {
        try {
            $this->checkPermission('update', Page::class);

            $updatedPage = $this->pageService->update($request->validated(), $page);

            return $this->success(new PageResource($updatedPage), 'Página actualizada com sucesso.');
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }
}
