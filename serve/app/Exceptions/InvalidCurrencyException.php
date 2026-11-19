<?php

namespace App\Exceptions;

use Exception;

class InvalidCurrencyException extends Exception
{
    public function  __construct()
    {
        return parent::__construct("Moeda inválida. Por favor, selecione uma moeda válida.");
    }
}
