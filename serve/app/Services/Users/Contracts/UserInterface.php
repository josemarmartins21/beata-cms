<?php

namespace App\Services\Users\Contracts;

use App\Models\User;

interface UserInterface
{
    /**
     * Return all users avalible
     */
    public function index(?string $name = null);

    /**
     * Update a user's attributes.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(array $data, User $user): User;

    public function toggle(User $user): User;

    public function delete(User $user): bool;
}
