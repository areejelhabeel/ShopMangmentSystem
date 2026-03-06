<?php

namespace App\Policies;

use App\Models\User;

class PaymentPolicy
{
    
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('payment.view_any');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user): bool
    {
        return $user->can('payment.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('payment.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user): bool
    {
        return $user->can('payment.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user): bool
    {
        return $user->can('payment.delete');
    }
    
   public function deleteAny(User $user): bool
    {
        return $user->can('payment.delete_any');
    }
    
    public function restore(User $user): bool
    {
        return $user->can('payment.restore');
    }

    public function restoreAny(User $user): bool
    {
        return $user->can('payment.restore_any');
}
}