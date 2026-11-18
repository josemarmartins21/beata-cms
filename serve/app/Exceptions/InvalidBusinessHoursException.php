<?php

namespace App\Exceptions;

use Exception;

class InvalidBusinessHoursException extends Exception
{
    public function  __construct()
    {
        return parent::__construct("A hora de abertura deve ser anterior à hora de encerramento.");
    }
}
