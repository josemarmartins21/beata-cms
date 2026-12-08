<?php

namespace App\Services\Pages;

use App\Exceptions\InvalidStatusForDeactivationOfLastPageException;
use App\Exceptions\ResourceNotFoundException;
use App\Exceptions\ServiceException;
use App\Models\Page;
use App\Services\Pages\Contracts\PageInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PageService implements PageInterface
{
    /** @return Collection<int, Page> */
    public function index(): Collection
    {
        try {
            return Page::query()->orderBy('title')->get();
        } catch (\Throwable $exception) {
            Log::error('PageService - index method failed', ['message' => $exception->getMessage()]);

            throw new ServiceException('Erro ao recuperar páginas. Tente novamente.', 500, $exception);
        }
    }

    /** @return Collection<int, Page> */
    public function publicIndex(): Collection
    {
        try {
            return Page::query()->where('status', true)->orderBy('title')->get();
        } catch (\Throwable $exception) {
            Log::error('PageService - publicIndex method failed', ['message' => $exception->getMessage()]);

            throw new ServiceException('Erro ao recuperar páginas públicas. Tente novamente.', 500, $exception);
        }
    }

    public function show(Page $page): Page
    {
        return $page->load(['sections' => fn ($query) => $query->orderBy('position')]);
    }

    public function publicShow(string $slug): Page
    {
        $page = Page::query()
            ->where('status', true)
            ->where('slug', $slug)
            ->with(['sections' => fn ($query) => $query->where('is_visible', true)->orderBy('position')])
            ->first();

        if ($page === null) {
            throw new ResourceNotFoundException('Página não encontrada.');
        }

        return $page;
    }

    /** @param array<string, mixed> $data */
    public function update(array $data, Page $page): Page
    {
        try {
            unset($data['status']);
            $page->updateOrFail($data);

            return $page->refresh();
        } catch (\Throwable $exception) {
            Log::error('PageService - update method failed', ['message' => $exception->getMessage()]);

            throw new ServiceException('Erro ao actualizar página. Tente novamente.', 500, $exception);
        }
    }

    public function toggle(Page $page): Page
    {
        try {
            return DB::transaction(function () use ($page): Page {
                $pages = Page::query()->orderBy('id')->lockForUpdate()->get();
                $targetPage = $pages->firstWhere('id', $page->id);

                if ($targetPage === null) {
                    throw new ResourceNotFoundException('A página não foi encontrada.');
                }

                if ($targetPage->status && $pages->where('status', true)->count() === 1) {
                    throw new InvalidStatusForDeactivationOfLastPageException;
                }

                $targetPage->updateOrFail(['status' => ! $targetPage->status]);

                return $targetPage->refresh();
            });
        } catch (InvalidStatusForDeactivationOfLastPageException|ResourceNotFoundException $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            Log::error('PageService - toggle method failed', ['message' => $exception->getMessage()]);

            throw new ServiceException('Erro ao alterar a visibilidade da página. Tente novamente.', 500, $exception);
        }
    }
}
