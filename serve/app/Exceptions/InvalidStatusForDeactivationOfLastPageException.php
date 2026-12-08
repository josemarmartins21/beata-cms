<?php

namespace App\Exceptions;

use RuntimeException;

class InvalidStatusForDeactivationOfLastPageException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('A última página activa não pode ser desactivada.', 422);
    }
}
