<?php

namespace App\Policies\SocialLinks;

use App\Models\SocialLink;
use App\Models\User;

class SocialLinkPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('social-links.view');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SocialLink $socialLink): bool
    {
        return $user->hasPermissionTo('social-links.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('social-links.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SocialLink $socialLink): bool
    {
        return $user->hasPermissionTo('social-links.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SocialLink $socialLink): bool
    {
        return $user->hasPermissionTo('social-links.delete');
    }

    /**
     * Determine whether the user can change the model visibility.
     */
    public function changeStatus(User $user): bool
    {
        return $user->hasPermissionTo('social-links.toggle');
    }
}
