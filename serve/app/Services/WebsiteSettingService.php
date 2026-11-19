<?php

namespace App\Services;

use App\Models\WebsiteSetting;
use App\Services\Contracts\WebsiteSettingInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class WebsiteSettingService implements WebsiteSettingInterface
{
    /** @return Collection<int, WebsiteSetting> */
    public function index(): Collection
    {
        try {

            return WebsiteSetting::query()->latest()->get();

        } catch (\Throwable $th) {
            Log::error('WebsiteSettingService - index method failed', [
                'message' => $th->getMessage(),
            ]);
            
            throw new \Exception('Erro ao recuperar configurações do site. Por favor, tente novamente');
        }
    }

    /** @param array<string, mixed> $data */
    public function store(array $data): WebsiteSetting
    {
        return WebsiteSetting::query()->create($data);
    }

    public function show(WebsiteSetting $websiteSetting): WebsiteSetting
    {
        try {

            return $websiteSetting;

        } catch (\Throwable $th) {
            Log::error('WebsiteSettingService - show method failed', [
                'message' => $th->getMessage(),
            ]);
            
            throw new \Exception('Erro ao recuperar configuração do site. Por favor, tente novamente');
        }
    }

    /** @param array<string, mixed> $data */
    public function update(array $data, WebsiteSetting $websiteSetting): WebsiteSetting
    {
        $websiteSetting->updateOrFail($data);

        return $websiteSetting->refresh();
    }

    public function delete(WebsiteSetting $websiteSetting): void
    {
        $websiteSetting->deleteOrFail();
    }

    public function updateStatus(WebsiteSetting $websiteSetting, bool $isActive): void
    {
        $websiteSetting->updateOrFail(['is_active' => $isActive]);

    }
}
