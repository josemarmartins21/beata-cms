<?php

namespace App\Exceptions;

use RuntimeException;

class ForbiddenPrivilegeException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Esta operação está reservada ao Super Administrador.');
    }
}
