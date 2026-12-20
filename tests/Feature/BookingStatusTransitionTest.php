<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\ShootingPlan;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingStatusTransitionTest extends TestCase
{
    use RefreshDatabase;

    public function test_photographer_can_confirm_pending_booking_and_client_cannot(): void
    {
        $photographer = User::factory()->create(['role' => UserRole::Photographer]);
        $otherPhotographer = User::factory()->create(['role' => UserRole::Photographer]);
        $client = User::factory()->create(['role' => UserRole::Client]);

        $plan = ShootingPlan::factory()->create(['photographer_id' => $photographer->id]);
        $booking = Booking::factory()->create([
            'photographer_id' => $photographer->id,
            'client_id' => $client->id,
            'shooting_plan_id' => $plan->id,
            'status' => BookingStatus::Pending,
        ]);

        // 依頼者・別カメラマンは確定不可
        $this->actingAs($client)
            ->post(route('bookings.confirm', $booking))
            ->assertForbidden();

        $this->actingAs($otherPhotographer)
            ->post(route('bookings.confirm', $booking))
            ->assertForbidden();

        // 担当カメラマンは確定可能
        $this->actingAs($photographer)
            ->from(route('bookings.show', $booking))
            ->post(route('bookings.confirm', $booking))
            ->assertRedirect(route('bookings.show', $booking))
            ->assertSessionHas('status');

        $this->assertSame(BookingStatus::Confirmed, $booking->fresh()->status);

        // 確定済みを再確定しようとすると Policy で 403
        $this->actingAs($photographer)
            ->from(route('bookings.show', $booking))
            ->post(route('bookings.confirm', $booking))
            ->assertForbidden();
    }

    public function test_client_and_photographer_can_cancel_and_slot_is_released(): void
    {
        $photographer = User::factory()->create(['role' => UserRole::Photographer]);
        $clientA = User::factory()->create(['role' => UserRole::Client]);
        $clientB = User::factory()->create(['role' => UserRole::Client]);

        $plan = ShootingPlan::factory()->create([
            'photographer_id' => $photographer->id,
            'duration_minutes' => 120,
            'buffer_minutes' => 30,
        ]);

        $baseDate = now()->addDays(14);
        $startsAt = $baseDate->copy()->setTime(10, 0);

        /** @var BookingService $service */
        $service = app(BookingService::class);
        $bookingA = $service->create(
            client: $clientA,
            plan: $plan,
            startsAtInput: $startsAt->format('Y-m-d H:i:s'),
            locationText: 'みなとみらい',
        );

        // 依頼者Aがキャンセル
        $this->actingAs($clientA)
            ->from(route('bookings.show', $bookingA))
            ->post(route('bookings.cancel', $bookingA))
            ->assertRedirect(route('bookings.show', $bookingA));

        $this->assertSame(BookingStatus::Cancelled, $bookingA->fresh()->status);

        // キャンセル済みの再キャンセルも Policy で 403
        $this->actingAs($clientA)
            ->from(route('bookings.show', $bookingA))
            ->post(route('bookings.cancel', $bookingA))
            ->assertForbidden();

        // 枠が解放されたので別依頼者が同時間帯を予約可能
        $this->actingAs($clientB)
            ->post(route('bookings.store'), [
                'shooting_plan_id' => $plan->id,
                'starts_at' => $startsAt->format('Y-m-d\TH:i'),
                'location_text' => '赤レンガ倉庫',
            ])
            ->assertRedirect();
    }

    public function test_other_client_cannot_cancel_booking(): void
    {
        $photographer = User::factory()->create(['role' => UserRole::Photographer]);
        $clientA = User::factory()->create(['role' => UserRole::Client]);
        $clientB = User::factory()->create(['role' => UserRole::Client]);

        $plan = ShootingPlan::factory()->create(['photographer_id' => $photographer->id]);
        $booking = Booking::factory()->create([
            'photographer_id' => $photographer->id,
            'client_id' => $clientA->id,
            'shooting_plan_id' => $plan->id,
            'status' => BookingStatus::Pending,
        ]);

        $this->actingAs($clientB)
            ->post(route('bookings.cancel', $booking))
            ->assertForbidden();

        $this->assertSame(BookingStatus::Pending, $booking->fresh()->status);
    }
}
