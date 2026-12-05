<?php

namespace App\Http\Controllers\Pages;

use App\Exceptions\InvalidStatusForDeactivationOfLastPageException;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Pages\PageResource;
use App\Models\Page;
use App\Services\Pages\Contracts\PageInterface;
use App\Traits\HttpResponse;
use App\Traits\PermissionChecker;
use Exception;

class TogglePageStatusController extends Controller
{
    use HttpResponse, PermissionChecker;

    public function __construct(private readonly PageInterface $pageService) {}

    public function __invoke(Page $page)
    {
        try {

            $this->checkPermission('changeStatus', Page::class);

            $updatedPage = $this->pageService->toggle($page);
            $message = $updatedPage->status
                ? 'Página activada com sucesso.'
                : 'Página desactivada com sucesso.';

            return $this->success(new PageResource($updatedPage), $message);
        } catch (InvalidStatusForDeactivationOfLastPageException $exception) {
            return $this->error($exception->getMessage(), 422);
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }
}
