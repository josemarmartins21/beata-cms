<?php

use Illuminate\Database\Eloquent\Collection;


interface PageInterface
{
    /**
     * Returns a collection of all pages.
     * 
     * @return Collection
     */
    public function index(): Collection;

    /* public function store(array $data);
    public function show(string $id);
    public function update(string $id, array $data);
    public function destroy(string $id); */
}