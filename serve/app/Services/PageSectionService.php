<?php

namespace App\Services;

use App\Exceptions\InvalidStatusForDeactivationOfLastPageSectionException;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PageSectionService
{
    /** @return Collection<int, PageSection> */
    public function index(Page $page): Collection
    {
        try {

            return $page->sections()->orderBy('position')->get();

        } catch (\Throwable $exception) {
            Log::error('PageSectionService - index method failed', ['message' => $exception->getMessage()]);

            throw new \RuntimeException('Erro ao recuperar secções da página. Tente novamente.');
        }
    }

    public function show(Page $page, PageSection $section): PageSection
    {
        try {
            
            abort_unless($section->page_id === $page->id, 404);

            return $section;

        } catch (\Throwable $th) {
            Log::error('PageSectionService - show method failed', ['message' => $th->getMessage()]);    

            throw new \Exception('Erro ao recuperar a secção da página. Tente novamente.');
        }

    }

    /** @param array<string, mixed> $data */
    public function update(PageSection $section, array $data): PageSection
    {
        try {
            $section->updateOrFail($data);

            return $section->refresh();
            
        } catch (\Throwable $exception) {
            Log::error('PageSectionService - update method failed', ['message' => $exception->getMessage()]);

            throw new \RuntimeException('Erro ao actualizar a secção da página. Tente novamente.');
        }   
    }

    public function setVisibility(Page $page, PageSection $section, bool $isVisible): PageSection
    {
        try {
            return DB::transaction(function () use ($page, $section, $isVisible): PageSection {
                $lockedPage = Page::query()->whereKey($page->id)->lockForUpdate()->firstOrFail();
                $targetSection = $lockedPage->sections()
                    ->whereKey($section->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedPage->status && $targetSection->is_visible && ! $isVisible) {
                    $visibleSectionsCount = $lockedPage->sections()->where('is_visible', true)->count();

                    if ($visibleSectionsCount <= 1) {
                        throw new InvalidStatusForDeactivationOfLastPageSectionException;
                    }
                }

                $targetSection->updateOrFail(['is_visible' => $isVisible]);

                return $targetSection->refresh();
            });
        } catch (InvalidStatusForDeactivationOfLastPageSectionException $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            Log::error('PageSectionService - setVisibility method failed', [
                'message' => $exception->getMessage(),
            ]);

            throw new \RuntimeException('Erro ao alterar a visibilidade da secção. Tente novamente.', previous: $exception);
        }
    }

    /**
     * @param  array<int, string>  $sectionIds
     * @return Collection<int, PageSection>
     */
    public function reorder(Page $page, array $sectionIds): Collection
    {
        return DB::transaction(function () use ($page, $sectionIds): Collection {
            $lockedPage = Page::query()->whereKey($page->id)->lockForUpdate()->firstOrFail();
            $sections = $lockedPage->sections()->lockForUpdate()->get();
            $existingIds = $sections->modelKeys();
            $requestedIds = array_values($sectionIds);

            sort($existingIds);
            $sortedRequestedIds = $requestedIds;
            sort($sortedRequestedIds);

            if ($existingIds !== $sortedRequestedIds) {
                throw new \InvalidArgumentException('A lista deve conter exactamente as secções desta página.');
            }

            foreach ($requestedIds as $position => $sectionId) {
                $section = $sections->firstWhere('id', $sectionId);
                $section->updateOrFail(['position' => $position]);
            }

            return $lockedPage->sections()->orderBy('position')->get();
        });
    }
}
