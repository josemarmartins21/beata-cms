<?php

namespace App\Services\Contracts;

use Exception;

interface UserInterface
{
    /**
     * Return all users avalible
     *
     * @throws Exception
     */
    public function index(?string $name = null);
}
