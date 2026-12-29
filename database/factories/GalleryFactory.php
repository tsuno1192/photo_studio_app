<?php

namespace Database\Factories;

use App\Enums\GalleryStatus;
use App\Models\Booking;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Gallery>
 */
class GalleryFactory extends Factory
{
    protected $model = Gallery::class;

    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'photographer_id' => User::factory(),
            'client_id' => User::factory(),
            'title' => fake()->sentence(3),
            'status' => GalleryStatus::Draft,
            'published_at' => null,
            'expires_at' => null,
        ];
    }
}
