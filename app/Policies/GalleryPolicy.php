<?php

namespace App\Policies;

use App\Models\Gallery;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use App\Enums\UserRole;
use App\Models\Booking;

class GalleryPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [UserRole::Client, UserRole::Photographer], true);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Gallery $gallery): bool
    {
        if ($gallery->photographer_id === $user->id) {
            return true;
        }

        if ($gallery->client_id === $user->id) {
            return $gallery->isAccessible();
        }

        return false;
    }

    public function download(User $user, Gallery $gallery): bool
    {
        return $this->view($user, $gallery);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Booking $booking): bool
    {
        return $user->role === UserRole::Photographer
            && $booking->photographer_id === $user->id;
    }

    public function manage(User $user, Gallery $gallery): bool
    {
        return $user->role === UserRole::Photographer
            && $gallery->photographer_id === $user->id;
    }
    
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Gallery $gallery): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Gallery $gallery): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Gallery $gallery): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Gallery $gallery): bool
    {
        return false;
    }
}
