<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Container\Attributes\Auth;

class CategoryPolicy
{
   
    public function viewAny(User $user): bool
    {
   return $user->can('category.view_any');
    }


    public function view(User $user): bool
    {
       return $user->can('category.view');

    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
       return $user->can('category.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user): bool
    {
       return $user->can('category.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user): bool
    {
       return $user->can('category.delete');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user): bool
    {
        return $user->can('category.restore');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function deleteAny(User $user): bool
    {
       return $user->can('category.delete_any');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('category.restore_any');
    }

   
}
