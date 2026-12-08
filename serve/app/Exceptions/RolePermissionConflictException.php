<?php

namespace App\Exceptions;

use RuntimeException;

class RolePermissionConflictException extends RuntimeException
{
    public function __construct(string $message = 'A operação entra em conflito com uma regra de integridade.')
    {
        parent::__construct($message, 403);
    }
}
