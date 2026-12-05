<?php

namespace App\Policies\Pages;

use App\Models\User;

class PageSectionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        if ($user->hasPermissionTo('sections.view')) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user): bool
    {
        return $user->hasPermissionTo('sections.view');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user): bool
    {
        return $user->hasPermissionTo('sections.update');
    }

    /**
     * Determine whether the user can Change model visibility.
     */
    public function changeStatus(User $user): bool
    {
        return $user->hasPermissionTo('sections.toggle');
    }

    /**
     * Determine whether the user can Change model visibility.
     */
    public function reorder(User $user): bool
    {
        return $user->hasPermissionTo('sections.reorder');
    }
}
