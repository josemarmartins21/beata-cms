<?php

namespace App\Services\WebsiteSettings;

use App\Enums\CurrencyEnum;
use App\Exceptions\InvalidCurrencyException;
use App\Exceptions\InvalidStatusForExclusionOfWebsiteSettingException;
use App\Exceptions\ResourceNotFoundException;
use App\Exceptions\ServiceException;
use App\Models\WebsiteSetting;
use App\Services\WebsiteSettings\Contracts\WebsiteSettingInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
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

            throw new ServiceException('Erro ao recuperar configurações do site. Por favor, tente novamente');
        }
    }

    /** @param array<string, mixed> $data */
    public function store(array $data): WebsiteSetting
    {
        try {

            $websiteSetting = WebsiteSetting::query();

            if (array_key_exists('currency', $data)) {
                if (CurrencyEnum::tryFrom($data['currency']) === null) {
                    throw new InvalidCurrencyException;
                }
            }

            if ($websiteSetting->where('is_active', true)->count() === 0) {
                $data['is_active'] = true;
            } else {
                $data['is_active'] = false;
            }

            return WebsiteSetting::query()->create($data);

        } catch (InvalidCurrencyException $e) {
            throw $e; // Re-throw the InvalidCurrencyException to be handled by the controller
        } catch (\Throwable $th) {
            Log::error('WebsiteSettingService - store method failed', [
                'message' => $th->getMessage(),
            ]);

            throw new ServiceException('Erro ao criar configuração do site. Por favor, tente novamente');
        }
    }

    public function show(WebsiteSetting $websiteSetting): WebsiteSetting
    {
        try {

            return $websiteSetting;

        } catch (\Throwable $th) {
            Log::error('WebsiteSettingService - show method failed', [
                'message' => $th->getMessage(),
            ]);

            throw new ServiceException('Erro ao recuperar configuração do site. Por favor, tente novamente');
        }
    }

    /** @param array<string, mixed> $data */
    public function update(array $data, WebsiteSetting $websiteSetting): WebsiteSetting
    {
        try {

            $websiteSetting->updateOrFail($data);

            return $websiteSetting->refresh();

        } catch (\Throwable $th) {
            Log::error('WebsiteSettingService - update method failed', [
                'message' => $th->getMessage(),
            ]);

            throw new ServiceException('Erro ao atualizar configuração do site. Por favor, tente novamente');
        }

    }

    public function delete(WebsiteSetting $websiteSetting): void
    {
        try {

            if ($websiteSetting->is_active === true) {
                throw new InvalidStatusForExclusionOfWebsiteSettingException;
            }

            $websiteSetting->deleteOrFail();

        } catch (InvalidStatusForExclusionOfWebsiteSettingException $e) {
            throw $e;
        } catch (\Throwable $th) {

            Log::error('WebsiteSettingService - delete method failed', [
                'message' => $th->getMessage(),
            ]);

            throw new ServiceException('Erro ao deletar configuração do site. Por favor, tente novamente');
        }
    }

    public function active(WebsiteSetting $websiteSetting): WebsiteSetting
    {
        try {
            return DB::transaction(function () use ($websiteSetting): WebsiteSetting {
                $settings = WebsiteSetting::query()
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $targetSetting = $settings->firstWhere('id', $websiteSetting->id);

                if ($targetSetting === null) {
                    throw new ResourceNotFoundException('A configuração do site não foi encontrada.');
                }

                foreach ($settings as $setting) {
                    if ($setting->is_active && $setting->id !== $targetSetting->id) {
                        $this->disable($setting);
                    }
                }

                if (! $targetSetting->is_active) {
                    $targetSetting->updateOrFail(['is_active' => true]);
                }

                return $targetSetting->refresh();
            });
        } catch (ResourceNotFoundException $exception) {
            throw $exception;
        } catch (\Throwable $th) {
            Log::error('WebsiteSettingService - active method failed', [
                'message' => $th->getMessage(),
            ]);

            throw new ServiceException('Erro ao activar configuração do site. Por favor, tente novamente', 500, $th);
        }
    }

    private function disable(WebsiteSetting $websiteSetting): void
    {
        $websiteSetting->updateOrFail(['is_active' => false]);
    }

    public function publicActive(): ?WebsiteSetting
    {
        try {
            return WebsiteSetting::query()->where('is_active', true)->first();
        } catch (\Throwable $exception) {
            Log::error('WebsiteSettingService - publicActive method failed', [
                'message' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            throw new ServiceException('Erro ao recuperar as configurações do site. Por favor, tente novamente.', 500, $exception);
        }
    }
}
