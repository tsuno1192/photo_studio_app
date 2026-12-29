<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\ShootingPlan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ShootingPlanSeeder extends Seeder
{
    public function run(): void
    {
        $photographer = User::firstOrCreate(
            ['email' => 'photographer@example.com'],
            [
                'name' => 'Studio Photographer',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        if ($photographer->role !== UserRole::Photographer) {
            $photographer->forceFill(['role' => UserRole::Photographer->value])->save();
        }

        $plans = [
            [
                'title' => 'スタジオ基本ポートレート',
                'description' => 'プロフィール・家族写真向けの定番スタジオ撮影プラン（データ納品付き）。',
                'duration_minutes' => 60,
                'buffer_minutes' => 30,
                'base_price_yen' => 19800,
                'tax_rate' => 10,
                'is_active' => true,
            ],
            [
                'title' => 'ロケーション撮影（みなとみらい周辺）',
                'description' => '屋外ロケーションでの自然光撮影プラン。',
                'duration_minutes' => 90,
                'buffer_minutes' => 30,
                'base_price_yen' => 33000,
                'tax_rate' => 10,
                'is_active' => true,
            ],
            [
                'title' => 'マタニティ・ニューボーンプラン',
                'description' => '体調やスケジュールに配慮したゆったり撮影プラン。',
                'duration_minutes' => 90,
                'buffer_minutes' => 45,
                'base_price_yen' => 27500,
                'tax_rate' => 10,
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            ShootingPlan::updateOrCreate(
                ['title' => $plan['title']],
                [
                    'photographer_id' => $photographer->id,
                    'description' => $plan['description'],
                    'duration_minutes' => $plan['duration_minutes'],
                    'buffer_minutes' => $plan['buffer_minutes'],
                    'base_price_yen' => $plan['base_price_yen'],
                    'tax_rate' => $plan['tax_rate'],
                    'is_active' => $plan['is_active'],
                ]
            );
        }
    }
}
