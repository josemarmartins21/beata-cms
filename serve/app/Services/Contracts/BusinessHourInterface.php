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
     * Store a new business hour.
     *
     * @param array $data
     * @return void
     */
    public function store($data = []): void;

    /**
     * Update an existing business hour.
     *
     * @param array $data
     * @param \App\Models\BusinessHour $businessHour
     * @return void
     */
    public function update($data = [], BusinessHour $businessHour): void;

    /**
     * Delete a business hour.
     *
     * @param \App\Models\BusinessHour $businessHour
     * @return void
     */
    public function delete(BusinessHour $businessHour): void;
}