<?php

namespace App\Http\Controllers\Pages\SectionPage;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\SectionPages\ReorderPageSectionsRequest;
use App\Http\Requests\Pages\SectionPages\UpdatePageSectionRequest;
use App\Http\Resources\Admin\Pages\SectionPages\PageSectionResource;
use App\Models\Page;
use App\Models\PageSection;
use App\Services\Pages\SectionPage\PageSectionService;
use App\Traits\HttpResponse;
use App\Traits\PermissionChecker;
use Exception;

class PageSectionController extends Controller
{
    use HttpResponse, PermissionChecker;

    public function __construct(private readonly PageSectionService $pageSectionService) {}

    public function index(Page $page)
    {
        try {

            $this->checkPermission('viewAny', PageSection::class);

            return $this->success(PageSectionResource::collection($this->pageSectionService->index($page)));
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function show(Page $page, PageSection $section)
    {
        try {
            $this->checkPermission('view', PageSection::class);

            return $this->success(new PageSectionResource($this->pageSectionService->show($page, $section)));
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), $exception->getCode() ?: 500);
        }
    }

    public function update(UpdatePageSectionRequest $request, Page $page, PageSection $section)
    {
        abort_unless($section->page_id === $page->id, 404);

        try {
            $this->checkPermission('update', PageSection::class);

            $updatedSection = $this->pageSectionService->update($section, $request->validated());

            return $this->success(new PageSectionResource($updatedSection), 'Secção actualizada com sucesso.');
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function reorder(ReorderPageSectionsRequest $request, Page $page)
    {
        try {
            $this->checkPermission('reorder', PageSection::class);

            // Ordenar com base na ordem dos ids dados
            $sections = $this->pageSectionService->reorder($page, $request->validated('section_ids'));

            return $this->success(PageSectionResource::collection($sections), 'Secções reordenadas com sucesso.');
        } catch (\InvalidArgumentException $exception) {
            return $this->error($exception->getMessage(), 422);
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }
}
