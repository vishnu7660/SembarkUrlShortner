<?php

namespace App\Policies;

use App\Enums\RoleEnum;
use App\Models\Invitation;
use App\Models\User;


class InvitationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Invitation $invitation): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    /**
     * Determine whether the user can create invitations.
     */
    public function create(User $user, string $role): bool
    {
        // SuperAdmin can invite Admin only
        if ($user->isSuperAdmin() && $role === RoleEnum::ADMIN) {
            return true;
        }

        // Admin can invite Member only
        if ($user->isAdmin() && $role === RoleEnum::MEMBER) {
            return true;
        }

        return false;
    }



    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Invitation $invitation): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Invitation $invitation): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Invitation $invitation): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Invitation $invitation): bool
    {
        return false;
    }
}
