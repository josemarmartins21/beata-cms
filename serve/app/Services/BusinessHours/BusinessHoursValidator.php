<?php

namespace App\Services\BusinessHours;

use App\Exceptions\InvalidBusinessHoursException;
use Carbon\Carbon;

class BusinessHoursValidator
{
    public function validate(string $opensAt, string $closesAt): void
    {
        $opening = Carbon::createFromFormat('H:i', $opensAt);
        $closing = Carbon::createFromFormat('H:i', $closesAt);

        if ($opening->greaterThanOrEqualTo($closing)) {
            throw new InvalidBusinessHoursException;
        }
    }
}
