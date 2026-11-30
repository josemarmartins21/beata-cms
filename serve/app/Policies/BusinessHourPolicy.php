<?php

namespace App\Policies;

use App\Models\BusinessHour;
use App\Models\User;

class BusinessHourPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        if ($user->hasPermissionTo('business-hours.view')) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        if ($user->hasPermissionTo('business-hours.create')) {
                return true;
            }

            return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BusinessHour $businessHour): bool
    {
        if ($user->hasPermissionTo('business-hours.update')) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, BusinessHour $businessHour): bool
    {
        if ($user->hasPermissionTo('business-hours.delete')) {
            return true;
        }

        return false;
    }
}
