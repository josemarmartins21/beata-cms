<?php

namespace App\Services\Contracts;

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
     * @param array $data
     * @param \App\Models\BusinessHour $businessHour
     * @return void
     */
    public function update($data = [], BusinessHour $businessHour): void;
}