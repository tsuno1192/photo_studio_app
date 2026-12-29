<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\ShootingPlan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ShootingPlan> */
class ShootingPlanFactory extends Factory
{
    protected $model = ShootingPlan::class;

    public function definition(): array
    {
        return [
            'photographer_id' => User::factory()->state(['role' => UserRole::Photographer]),
            'title' => 'ポートレート撮影プラン',
            'description' => 'ロケ撮影＋データ納品',
            'duration_minutes' => 120,
            'buffer_minutes' => 30,
            'base_price_yen' => 30000,
            'tax_rate' => 10,
            'is_active' => true,
        ];
    }
}
