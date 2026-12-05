<?php

namespace App\Http\Controllers\Pages\SectionPage;

use App\Exceptions\InvalidStatusForDeactivationOfLastPageSectionException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\SectionPages\UpdatePageSectionVisibilityRequest;
use App\Http\Resources\Admin\Pages\SectionPages\PageSectionResource;
use App\Models\Page;
use App\Models\PageSection;
use App\Services\Pages\SectionPage\PageSectionService;
use App\Traits\HttpResponse;
use App\Traits\PermissionChecker;
use Exception;

class TogglePageSectionStatusController extends Controller
{
    use HttpResponse, PermissionChecker;

    public function __construct(
        private readonly PageSectionService $pageSectionService
    ) {}

    public function __invoke(UpdatePageSectionVisibilityRequest $request, Page $page, PageSection $section)
    {
        abort_unless($section->page_id === $page->id, 404);

        try {
            $this->checkPermission('changeStatus', PageSection::class);

            $updatedSection = $this->pageSectionService->setVisibility(
                $page,
                $section,
                $request->boolean('is_visible')
            );

            $message = $updatedSection->is_visible
                ? 'Secção activada com sucesso.'
                : 'Secção desactivada com sucesso.';

            return $this->success(new PageSectionResource($updatedSection), $message);

        } catch (InvalidStatusForDeactivationOfLastPageSectionException $exception) {
            return $this->error($exception->getMessage(), 422);
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }
}
