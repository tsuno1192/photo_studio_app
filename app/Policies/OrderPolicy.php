<?php

namespace App\Policies;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [UserRole::Client, UserRole::Photographer, UserRole::Admin], true);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Order $order): bool
    {
        if ($user->role === UserRole::Admin) {
            return true;
        }

        if ($order->client_id === $user->id) {
            return true;
        }

        if ($user->role === UserRole::Photographer) {
            return $order->booking?->photographer_id === $user->id
                || $order->gallery?->photographer_id === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === UserRole::Client;
    }

    public function manageStudio(User $user): bool
    {
        return in_array($user->role, [UserRole::Photographer, UserRole::Admin], true);
    }

    public function fulfill(User $user, Order $order): bool
    {
        return in_array($user->role, [UserRole::Photographer, UserRole::Admin], true)
            && $order->status === OrderStatus::Paid;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Order $order): bool
    {
        return false;
    }

    public function cancel(User $user, Order $order): bool
    {
        if ($user->role === UserRole::Admin) {
            return $order->status === OrderStatus::Pending;
        }

        return $order->client_id === $user->id
            && $order->status === OrderStatus::Pending;
    }

    public function markPaid(User $user, Order $order): bool
    {
        return in_array($user->role, [UserRole::Photographer, UserRole::Admin], true)
            && $order->status === OrderStatus::Pending;
    }
}
