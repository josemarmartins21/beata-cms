<?php

namespace App\Exceptions;

use Exception;

class InvalidCurrencyException extends Exception
{
    public function __construct()
    {
        parent::__construct('Moeda inválida. Por favor, selecione uma moeda válida.', 422);
    }
}
