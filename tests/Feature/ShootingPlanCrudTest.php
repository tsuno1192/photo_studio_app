<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\ShootingPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShootingPlanCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_cannot_access_studio_plans_crud(): void
    {
        $client = User::factory()->create(['role' => UserRole::Client]);
        $photographer = User::factory()->create(['role' => UserRole::Photographer]);
        $plan = ShootingPlan::factory()->create(['photographer_id' => $photographer->id]);

        $this->actingAs($client)->get(route('studio.plans.index'))->assertForbidden();
        $this->actingAs($client)->get(route('studio.plans.create'))->assertForbidden();
        $this->actingAs($client)->post(route('studio.plans.store'), [
            'title' => '不正作成',
            'duration_minutes' => 60,
            'buffer_minutes' => 30,
            'base_price_yen' => 20000,
            'tax_rate' => 10,
        ])->assertForbidden();
        $this->actingAs($client)->get(route('studio.plans.edit', $plan))->assertForbidden();
        $this->actingAs($client)->patch(route('studio.plans.toggle-active', $plan))->assertForbidden();
    }

    public function test_photographer_can_create_update_and_toggle_own_plan(): void
    {
        $photographer = User::factory()->create(['role' => UserRole::Photographer]);

        $this->actingAs($photographer)
            ->post(route('studio.plans.store'), [
                'title' => '七五三ロケーション撮影',
                'description' => '神社での撮影プラン',
                'duration_minutes' => 90,
                'buffer_minutes' => 30,
                'base_price_yen' => 35000,
                'tax_rate' => 10,
                'is_active' => '1',
            ])
            ->assertRedirect(route('studio.plans.index'));

        $plan = ShootingPlan::query()->where('title', '七五三ロケーション撮影')->firstOrFail();
        $this->assertSame($photographer->id, $plan->photographer_id);
        $this->assertTrue($plan->is_active);

        $this->actingAs($photographer)
            ->put(route('studio.plans.update', $plan), [
                'title' => '七五三ロケーション撮影（改訂）',
                'description' => 'データ50カット保証',
                'duration_minutes' => 120,
                'buffer_minutes' => 30,
                'base_price_yen' => 42000,
                'tax_rate' => 10,
            ])
            ->assertRedirect(route('studio.plans.index'));

        $plan->refresh();
        $this->assertSame('七五三ロケーション撮影（改訂）', $plan->title);
        $this->assertSame(42000, $plan->base_price_yen);
        $this->assertFalse($plan->is_active);

        $this->actingAs($photographer)
            ->patch(route('studio.plans.toggle-active', $plan))
            ->assertRedirect();

        $this->assertTrue($plan->fresh()->is_active);
    }

    public function test_other_photographer_cannot_edit_update_or_toggle_plan(): void
    {
        $owner = User::factory()->create(['role' => UserRole::Photographer]);
        $other = User::factory()->create(['role' => UserRole::Photographer]);

        $plan = ShootingPlan::factory()->create([
            'photographer_id' => $owner->id,
            'is_active' => true,
        ]);

        $this->actingAs($other)->get(route('studio.plans.edit', $plan))->assertForbidden();
        $this->actingAs($other)->put(route('studio.plans.update', $plan), [
            'title' => '乗っ取り更新',
            'duration_minutes' => 60,
            'buffer_minutes' => 15,
            'base_price_yen' => 1000,
            'tax_rate' => 10,
        ])->assertForbidden();
        $this->actingAs($other)->patch(route('studio.plans.toggle-active', $plan))->assertForbidden();

        $this->assertTrue($plan->fresh()->is_active);
    }
}
