<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\ShootingPlan;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class BookingConflictTest extends TestCase
{
    use RefreshDatabase;

    public function test_overlapping_booking_for_same_photographer_is_rejected(): void
    {
        $photographer = User::factory()->create(['role' => UserRole::Photographer]);
        $clientA = User::factory()->create(['role' => UserRole::Client]);
        $clientB = User::factory()->create(['role' => UserRole::Client]);

        $plan = ShootingPlan::factory()->create([
            'photographer_id' => $photographer->id,
            'duration_minutes' => 120,
            'buffer_minutes' => 30,
            'base_price_yen' => 35000,
            'tax_rate' => 10,
        ]);

        $service = app(BookingService::class);

        $first = $service->create(
            client: $clientA,
            plan: $plan,
            startsAtInput: '2027-01-10 10:00:00',
            locationText: '山下公園'
        );

        $this->assertSame(35000, $first->plan_price_yen_snapshot);

        // 12:00終了＋バッファ30分（〜12:30）に食い込む12:15開始は拒否される
        $this->expectException(ValidationException::class);

        $service->create(
            client: $clientB,
            plan: $plan,
            startsAtInput: '2027-01-10 12:15:00',
            locationText: '元町中華街'
        );
    }

    public function test_booking_after_buffer_is_allowed(): void
    {
        $photographer = User::factory()->create(['role' => UserRole::Photographer]);
        $clientA = User::factory()->create(['role' => UserRole::Client]);
        $clientB = User::factory()->create(['role' => UserRole::Client]);

        $plan = ShootingPlan::factory()->create([
            'photographer_id' => $photographer->id,
            'duration_minutes' => 120,
            'buffer_minutes' => 30,
        ]);

        $service = app(BookingService::class);

        $service->create($clientA, $plan, '2027-01-10 10:00:00', '山下公園');
        // 10:00〜12:00 + buffer 30m -> 12:30以降なら予約可能
        $second = $service->create($clientB, $plan, '2027-01-10 12:30:00', '赤レンガ倉庫');

        $this->assertDatabaseCount('bookings', 2);
        $this->assertSame(BookingStatus::Pending, $second->status);
    }

    public function test_cancelled_booking_releases_slot(): void
    {
        $photographer = User::factory()->create(['role' => UserRole::Photographer]);
        $clientA = User::factory()->create(['role' => UserRole::Client]);
        $clientB = User::factory()->create(['role' => UserRole::Client]);

        $plan = ShootingPlan::factory()->create([
            'photographer_id' => $photographer->id,
            'duration_minutes' => 120,
            'buffer_minutes' => 30,
        ]);

        $service = app(BookingService::class);

        $first = $service->create($clientA, $plan, '2027-01-15 10:00:00', '鎌倉');
        $first->update([
            'status' => BookingStatus::Cancelled,
            'cancelled_at' => now(),
        ]);

        $second = $service->create($clientB, $plan, '2027-01-15 10:00:00', '江の島');

        $this->assertSame($clientB->id, $second->client_id);
    }

    public function test_policy_denies_other_client_and_other_photographer(): void
    {
        $photographerA = User::factory()->create(['role' => UserRole::Photographer]);
        $photographerB = User::factory()->create(['role' => UserRole::Photographer]);
        $clientA = User::factory()->create(['role' => UserRole::Client]);
        $clientB = User::factory()->create(['role' => UserRole::Client]);

        $plan = ShootingPlan::factory()->create(['photographer_id' => $photographerA->id]);
        $booking = Booking::factory()->create([
            'photographer_id' => $photographerA->id,
            'client_id' => $clientA->id,
            'shooting_plan_id' => $plan->id,
        ]);

        $this->assertTrue(Gate::forUser($photographerA)->allows('view', $booking));
        $this->assertTrue(Gate::forUser($clientA)->allows('view', $booking));
        $this->assertFalse(Gate::forUser($clientB)->allows('view', $booking));
        $this->assertFalse(Gate::forUser($photographerB)->allows('view', $booking));

        $this->assertTrue(Gate::forUser($photographerA)->allows('confirm', $booking));
        $this->assertFalse(Gate::forUser($clientA)->allows('confirm', $booking));
    }
}
