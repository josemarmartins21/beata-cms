<?php

namespace App\Exceptions;

use RuntimeException;

class InvalidRoleAssignmentException extends RuntimeException
{
    public function __construct(string $message = 'Não foi possível alterar o cargo do utilizador.')
    {
        parent::__construct($message, 422);
    }
}
