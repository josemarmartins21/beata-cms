<?php

namespace App\Factories;

use App\Services\BusinessHoursValidator;

class BusinessHoursValidatorFactory
{
    public static function create()
    {
        return new BusinessHoursValidator();
    }
}