<?php

namespace App\Exceptions;

use RuntimeException;

class ForbiddenPrivilegeException extends RuntimeException
{
    public function __construct(string $message = 'Você não tem permissão para realizar esta ação.')
    {
        parent::__construct($message, 403);
    }
}
