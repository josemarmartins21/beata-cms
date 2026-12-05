<?php

namespace App\Policies\WebsiteSettings;

use App\Models\User;
use App\Models\WebsiteSetting;

class WebsiteSettingPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('website.view');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user): bool
    {
        return $user->hasPermissionTo('website.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('website.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user): bool
    {
        return $user->hasPermissionTo('website.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('website.delete');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WebsiteSetting $websiteSetting): bool
    {
        return $user->hasPermissionTo('website.delete');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WebsiteSetting $websiteSetting): bool
    {
        return $user->hasPermissionTo('website.delete');
    }

    public function changeStatus(User $user): bool
    {
        return $user->hasPermissionTo('website.toggle');
    }
}
