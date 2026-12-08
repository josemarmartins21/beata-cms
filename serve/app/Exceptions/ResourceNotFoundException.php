<?php

namespace App\Exceptions;

use RuntimeException;

class ResourceNotFoundException extends RuntimeException
{
    public function __construct(string $message = 'Recurso não encontrado.')
    {
        parent::__construct($message, 404);
    }
}
