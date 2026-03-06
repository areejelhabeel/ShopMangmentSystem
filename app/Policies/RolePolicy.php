<?php

namespace App\Policies;

use App\Models\User;

class RolePolicy
{
   public function viewAny(User $user): bool
    {
        return $user->can('role.view_any');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user): bool
    {
        return $user->can('role.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('role.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user): bool
    {
        return $user->can('role.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user): bool
    {
        return $user->can('role.delete');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user): bool
    {
        return $user->can('role.restore');
    }

      public function restoreAny(User $user): bool
    {
        return $user->can('role.restore_any');
    }
    public function deleteAny(User $user): bool
    {
        return $user->can('role.delete_any');
    }
}
