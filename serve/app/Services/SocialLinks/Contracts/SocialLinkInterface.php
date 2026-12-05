<?php

namespace App\Services\SocialLinks\Contracts;

use App\Models\SocialLink;
use Illuminate\Database\Eloquent\Collection;

interface SocialLinkInterface
{
    /** @return Collection<int, SocialLink> */
    public function index(): Collection;

    /** @param array<string, mixed> $data */
    public function store(array $data): SocialLink;

    /** @param array<string, mixed> $data */
    public function update(array $data, SocialLink $socialLink): SocialLink;

    public function delete(SocialLink $socialLink): void;

    public function toggle(SocialLink $socialLink): SocialLink;

    /** @return Collection<int, SocialLink> */
    public function publicIndex(): Collection;
}
