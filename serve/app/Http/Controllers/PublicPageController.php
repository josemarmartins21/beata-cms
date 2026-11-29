<?php

namespace App\Http\Controllers;

use App\Http\Resources\Admin\PublicPageResource;
use App\Services\Contracts\PageInterface;
use App\Traits\HttpResponse;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PublicPageController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly PageInterface $pageService) {}

    public function index()
    {
        try {
            return $this->success(PublicPageResource::collection($this->pageService->publicIndex()));
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function show(string $slug)
    {
        try {
            return $this->success(new PublicPageResource($this->pageService->publicShow($slug)));
        } catch (ModelNotFoundException) {
            return $this->error('Página não encontrada.', 404);
        }
    }
}
