<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\ShootingPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingHttpFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_create_booking_and_view_own_booking(): void
    {
        $photographer = User::factory()->create(['role' => UserRole::Photographer]);
        $client = User::factory()->create(['role' => UserRole::Client]);

        $plan = ShootingPlan::factory()->create([
            'photographer_id' => $photographer->id,
            'duration_minutes' => 120,
            'buffer_minutes' => 30,
            'base_price_yen' => 40000,
            'tax_rate' => 10,
        ]);

        $startsAt = now()->addDays(7)->setTime(10, 0)->format('Y-m-d\TH:i');

        $response = $this->actingAs($client)->post(route('bookings.store'), [
            'shooting_plan_id' => $plan->id,
            'starts_at' => $startsAt,
            'location_text' => '横浜みなとみらい',
            'notes' => '家族写真希望',
            'contact_name' => '山田 太郎',
            'contact_phone' => '090-1234-5678',
            'payment_method' => 'onsite',
        ]);

        $booking = Booking::query()->firstOrFail();

        $response->assertRedirect(route('bookings.show', $booking));
        $this->assertSame($client->id, $booking->client_id);
        $this->assertSame($photographer->id, $booking->photographer_id);
        $this->assertSame(40000, $booking->plan_price_yen_snapshot);

        $this->actingAs($client)
            ->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee($booking->booking_number);
    }

    public function test_overlapping_booking_returns_validation_error_on_http(): void
    {
        $photographer = User::factory()->create(['role' => UserRole::Photographer]);
        $clientA = User::factory()->create(['role' => UserRole::Client]);
        $clientB = User::factory()->create(['role' => UserRole::Client]);

        $plan = ShootingPlan::factory()->create([
            'photographer_id' => $photographer->id,
            'duration_minutes' => 120,
            'buffer_minutes' => 30,
        ]);

        $baseDate = now()->addDays(10);
        $firstStart = $baseDate->copy()->setTime(10, 0)->format('Y-m-d H:i:s');
        $conflictStart = $baseDate->copy()->setTime(12, 15)->format('Y-m-d\TH:i');

        // 1件目の予約を作成（10:00〜12:00、バッファ30分で12:30まで占有）
        $this->actingAs($clientA)->post(route('bookings.store'), [
            'shooting_plan_id' => $plan->id,
            'starts_at' => $firstStart,
            'location_text' => '元町中華街',
            'contact_name' => '山田 太郎',
            'contact_phone' => '090-1234-5678',
            'payment_method' => 'onsite',
        ])->assertRedirect();

        // 2件目（バッファ内の12:15開始）は重複エラーになること
        $this->actingAs($clientB)
            ->from(route('bookings.create'))
            ->post(route('bookings.store'), [
                'shooting_plan_id' => $plan->id,
                'starts_at' => $conflictStart,
                'location_text' => '元町中華街',
                'contact_name' => '佐藤 花子',
                'contact_phone' => '090-8765-4321',
                'payment_method' => 'onsite',
            ])
            ->assertRedirect(route('bookings.create'))
            ->assertSessionHasErrors('starts_at');
    }

    public function test_other_client_and_other_photographer_get_403_on_booking_show(): void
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

        $this->actingAs($clientB)
            ->get(route('bookings.show', $booking))
            ->assertForbidden();

        $this->actingAs($photographerB)
            ->get(route('bookings.show', $booking))
            ->assertForbidden();

        $this->actingAs($photographerA)
            ->get(route('bookings.show', $booking))
            ->assertOk();
    }
}
