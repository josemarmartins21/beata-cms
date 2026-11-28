<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidStatusForDeactivationOfLastPageSectionException;
use App\Http\Requests\UpdatePageSectionVisibilityRequest;
use App\Http\Resources\Admin\PageSectionResource;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\WebsiteSetting;
use App\Services\PageSectionService;
use App\Traits\HttpResponse;

class TogglePageSectionStatusController extends Controller
{
    use HttpResponse;

    public function __construct(
        private readonly PageSectionService $pageSectionService
    ) {}

    public function __invoke(UpdatePageSectionVisibilityRequest $request, Page $page, PageSection $section)
    {
        abort_unless($section->page_id === $page->id, 404);

        try {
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
        } catch (\Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }
}
