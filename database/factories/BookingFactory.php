<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\ShootingPlan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Booking> */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        return [
            'booking_number' => 'BK-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
            'photographer_id' => User::factory()->state(['role' => UserRole::Photographer]),
            'client_id' => User::factory()->state(['role' => UserRole::Client]),
            'shooting_plan_id' => ShootingPlan::factory(),
            'status' => BookingStatus::Pending,
            'starts_at' => now()->addDays(3)->setTime(10, 0),
            'ends_at' => now()->addDays(3)->setTime(12, 0),
            'location_text' => '横浜みなとみらい',
            'notes' => null,
            'plan_price_yen_snapshot' => 30000,
            'tax_rate_snapshot' => 10,
        ];
    }
}