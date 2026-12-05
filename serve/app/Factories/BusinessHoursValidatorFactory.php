<?php

namespace App\Factories;

use App\Services\BusinessHours\BusinessHoursValidator;

class BusinessHoursValidatorFactory
{
    public static function create()
    {
        return new BusinessHoursValidator;
    }
}
