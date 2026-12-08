<?php

namespace App\Services\SocialLinks;

use App\Exceptions\ResourceNotFoundException;
use App\Exceptions\ServiceException;
use App\Models\SocialLink;
use App\Services\SocialLinks\Contracts\SocialLinkInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SocialLinkService implements SocialLinkInterface
{
    /** @return Collection<int, SocialLink> */
    public function index(): Collection
    {
        try {
            return SocialLink::query()->orderBy('platform')->get();
        } catch (\Throwable $exception) {
            Log::error('SocialLinkService - index method failed', ['message' => $exception->getMessage()]);

            throw new ServiceException('Erro ao recuperar links de redes sociais. Tente novamente.', 500, $exception);
        }
    }

    /** @return Collection<int, SocialLink> */
    public function publicIndex(): Collection
    {
        try {
            return SocialLink::query()
                ->select(['platform', 'url'])
                ->where('is_active', true)
                ->get();
        } catch (\Throwable $exception) {
            Log::error('SocialLinkService - publicIndex method failed', [
                'message' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            throw new ServiceException('Erro ao recuperar links de redes sociais. Tente novamente.', 500, $exception);
        }
    }

    /** @param array<string, mixed> $data */
    public function store(array $data): SocialLink
    {
        try {
            return SocialLink::query()->create($data);
        } catch (\Throwable $exception) {
            Log::error('SocialLinkService - store method failed', ['message' => $exception->getMessage()]);

            throw new ServiceException('Erro ao criar link de rede social. Tente novamente.', 500, $exception);
        }
    }

    /** @param array<string, mixed> $data */
    public function update(array $data, SocialLink $socialLink): SocialLink
    {
        try {
            $socialLink->updateOrFail($data);

            return $socialLink->refresh();

        } catch (\Throwable $exception) {
            Log::error('SocialLinkService - update method failed', ['message' => $exception->getMessage()]);

            throw new ServiceException('Erro ao actualizar link de rede social. Tente novamente.', 500, $exception);
        }
    }

    public function delete(SocialLink $socialLink): void
    {
        try {
            $socialLink->deleteOrFail();
        } catch (\Throwable $exception) {
            Log::error('SocialLinkService - delete method failed', ['message' => $exception->getMessage()]);

            throw new ServiceException('Erro ao excluir link de rede social. Tente novamente.', 500, $exception);
        }
    }

    public function toggle(SocialLink $socialLink): SocialLink
    {
        try {
            return DB::transaction(function () use ($socialLink): SocialLink {
                $targetSocialLink = SocialLink::query()
                    ->whereKey($socialLink->id)
                    ->lockForUpdate()
                    ->first();

                if ($targetSocialLink === null) {
                    throw new ResourceNotFoundException('O link de rede social não foi encontrado.');
                }

                $targetSocialLink->updateOrFail([
                    'is_active' => ! $targetSocialLink->is_active,
                ]);

                return $targetSocialLink->refresh();
            });
        } catch (ResourceNotFoundException $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            Log::error('SocialLinkService - toggle method failed', [
                'message' => $exception->getMessage(),
            ]);

            throw new ServiceException('Erro ao alternar a visibilidade do link de rede social. Tente novamente.', 500, $exception);
        }
    }
}
