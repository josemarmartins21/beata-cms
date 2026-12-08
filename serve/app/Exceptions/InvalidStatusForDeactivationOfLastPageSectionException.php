<?php

namespace App\Exceptions;

use RuntimeException;

class InvalidStatusForDeactivationOfLastPageSectionException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('A última secção activa de uma página publicada não pode ser desactivada.', 422);
    }
}
