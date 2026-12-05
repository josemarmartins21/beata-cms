<?php

namespace App\Policies\BusinessHours;

use App\Models\BusinessHour;
use App\Models\User;

class BusinessHourPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('business-hours.view');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BusinessHour $businessHour): bool
    {
        return $user->hasPermissionTo('business-hours.update');
    }
}
