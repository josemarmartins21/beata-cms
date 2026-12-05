<?php

namespace App\Services\WebsiteSettings\Contracts;

use App\Models\WebsiteSetting;
use Illuminate\Database\Eloquent\Collection;

interface WebsiteSettingInterface
{
    /** @return Collection<int, WebsiteSetting> */
    public function index(): Collection;

    /** @param array<string, mixed> $data */
    public function store(array $data): WebsiteSetting;

    public function show(WebsiteSetting $websiteSetting): WebsiteSetting;

    /** @param array<string, mixed> $data */
    public function update(array $data, WebsiteSetting $websiteSetting): WebsiteSetting;

    public function delete(WebsiteSetting $websiteSetting): void;

    public function active(WebsiteSetting $websiteSetting): WebsiteSetting;

    public function publicActive(): ?WebsiteSetting;
}
