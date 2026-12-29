<?php

namespace App\Policies;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->role === UserRole::Admin
            || $booking->photographer_id === $user->id
            || $booking->client_id === $user->id;
    }

    public function confirm(User $user, Booking $booking): bool
    {
        if ($user->role !== UserRole::Admin && $booking->photographer_id !== $user->id) {
            return false;
        }

        return $booking->status === BookingStatus::Pending;
    }

    public function cancel(User $user, Booking $booking): bool
    {
        $isParty = $user->role === UserRole::Admin
            || $booking->photographer_id === $user->id
            || $booking->client_id === $user->id;

        if (! $isParty) {
            return false;
        }

        return in_array($booking->status, [
            BookingStatus::Pending,
            BookingStatus::Confirmed,
        ], true);
    }
}
