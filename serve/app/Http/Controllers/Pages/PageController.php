<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\UpdatePageRequest;
use App\Http\Resources\Admin\Pages\PageResource;
use App\Models\Page;
use App\Services\Pages\Contracts\PageInterface;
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
            return $this->errorFromException($exception);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Page $page)
    {
        try {
            $this->checkPermission('view', Page::class);

            return $this->success(new PageResource($this->pageService->show($page)));
        } catch (\Throwable $exception) {
            return $this->errorFromException($exception);
        }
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
            return $this->errorFromException($exception);
        }
    }
}
