<?php

namespace App\Exceptions;

use RuntimeException;

class InvalidPermissionAssignmentException extends RuntimeException
{
    public function __construct(string $message = 'Não foi possível alterar a permissão.')
    {
        parent::__construct($message, 422);
    }
}
