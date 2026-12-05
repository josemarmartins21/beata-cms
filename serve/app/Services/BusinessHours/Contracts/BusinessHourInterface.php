<?php

namespace App\Services\BusinessHours\Contracts;

use App\Models\BusinessHour;

interface BusinessHourInterface
{
    /**
     * Get the business hours.
     *
     * @return mixed
     */
    public function index();

    /**
     * Update an existing business hour.
     *
     * @param  array  $data
     */
    public function update($data, BusinessHour $businessHour): void;
}
