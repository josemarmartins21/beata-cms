<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePageRequest;
use App\Http\Resources\Admin\PageResource;
use App\Models\Page;
use App\Services\Contracts\PageInterface;
use App\Traits\HttpResponse;

class PageController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly PageInterface $pageService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return $this->success(PageResource::collection($this->pageService->index()));
        } catch (\Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Page $page)
    {
        return $this->success(new PageResource($this->pageService->show($page)));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePageRequest $request, Page $page)
    {
        try {
            $updatedPage = $this->pageService->update($request->validated(), $page);

            return $this->success(new PageResource($updatedPage), 'Página actualizada com sucesso.');
        } catch (\Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }
}
