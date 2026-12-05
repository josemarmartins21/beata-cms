<?php

namespace App\Services\Users\Contracts;

use App\Models\User;
use Exception;

interface UserInterface
{
    /**
     * Return all users avalible
     *
     * @throws Exception
     */
    public function index(?string $name = null);

    /**
     * Update a user's attributes.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws Exception
     */
    public function update(array $data, User $user): User;

    public function toggle(User $user): User;
}
