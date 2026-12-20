<?php

namespace App\Policies;

use App\Models\ShootingPlan;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Auth\Access\Response;

class ShootingPlanPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
       return $user->role === UserRole::Photographer;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ShootingPlan $shootingPlan): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === UserRole::Photographer;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ShootingPlan $shootingPlan): bool
    {
        return $user->role === UserRole::Photographer
            && $shootingPlan->photographer_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ShootingPlan $shootingPlan): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ShootingPlan $shootingPlan): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ShootingPlan $shootingPlan): bool
    {
        return false;
    }
}
