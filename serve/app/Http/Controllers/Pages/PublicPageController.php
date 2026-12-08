<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Http\Resources\Public\Pages\PublicPageResource;
use App\Services\Pages\Contracts\PageInterface;
use App\Traits\HttpResponse;

class PublicPageController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly PageInterface $pageService) {}

    public function index()
    {
        try {
            return $this->success(PublicPageResource::collection($this->pageService->publicIndex()));
        } catch (\Throwable $exception) {
            return $this->errorFromException($exception);
        }
    }

    public function show(string $slug)
    {
        try {
            return $this->success(new PublicPageResource($this->pageService->publicShow($slug)));
        } catch (\Throwable $exception) {
            return $this->errorFromException($exception);
        }
    }
}
