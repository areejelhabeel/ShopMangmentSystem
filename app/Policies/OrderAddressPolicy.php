<?php

namespace App\Policies;

use App\Models\User;

class OrderAddressPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('order_address.view_any');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user): bool
    {
        return $user->can('order_address.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('order_address.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user): bool
    {
        return $user->can('order_address.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user): bool
    {
        return $user->can('order_address.delete');
    }
    
   public function deleteAny(User $user): bool
    {
        return $user->can('order_address.delete_any');
    }
    public function restore(User $user): bool
    {
        return $user->can('order_address.restore');
    }

    public function restoreAny(User $user): bool
    {
        return $user->can('order_address.restore_any');
    }
}
