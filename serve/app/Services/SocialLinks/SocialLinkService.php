<?php

namespace App\Services\SocialLinks;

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

            throw new \Exception('Erro ao recuperar links de redes sociais. Tente novamente.');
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

            throw new \Exception('Erro ao recuperar links de redes sociais. Tente novamente.', previous: $exception);
        }
    }

    /** @param array<string, mixed> $data */
    public function store(array $data): SocialLink
    {
        try {
            return SocialLink::query()->create($data);
        } catch (\Throwable $exception) {
            Log::error('SocialLinkService - store method failed', ['message' => $exception->getMessage()]);

            throw new \RuntimeException('Erro ao criar link de rede social. Tente novamente.');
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

            throw new \RuntimeException('Erro ao actualizar link de rede social. Tente novamente.');
        }
    }

    public function delete(SocialLink $socialLink): void
    {
        try {
            $socialLink->deleteOrFail();
        } catch (\Throwable $exception) {
            Log::error('SocialLinkService - delete method failed', ['message' => $exception->getMessage()]);

            throw new \RuntimeException('Erro ao excluir link de rede social. Tente novamente.');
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
                    throw new \RuntimeException('O link de rede social não foi encontrado.');
                }

                $targetSocialLink->updateOrFail([
                    'is_active' => ! $targetSocialLink->is_active,
                ]);

                return $targetSocialLink->refresh();
            });
        } catch (\Throwable $exception) {
            Log::error('SocialLinkService - toggle method failed', [
                'message' => $exception->getMessage(),
            ]);

            throw new \RuntimeException('Erro ao alternar a visibilidade do link de rede social. Tente novamente.', previous: $exception);
        }
    }
}
