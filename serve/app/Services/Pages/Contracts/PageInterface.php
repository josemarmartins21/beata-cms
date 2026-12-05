<?php

namespace App\Services\Pages\Contracts;

use App\Models\Page;
use Illuminate\Database\Eloquent\Collection;

interface PageInterface
{
    /** @return Collection<int, Page> */
    public function index(): Collection;

    /** @return Collection<int, Page> */
    public function publicIndex(): Collection;

    public function show(Page $page): Page;

    public function publicShow(string $slug): Page;

    /** @param array<string, mixed> $data */
    public function update(array $data, Page $page): Page;

    public function toggle(Page $page): Page;
}
