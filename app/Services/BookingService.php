<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\ShootingPlan;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    /**
     * 撮影予約を作成する（前後バッファ込みの重複防止・スナップショット固定）
     */
    public function create(
        User $client,
        ShootingPlan $plan,
        string $startsAtInput,
        string $locationText,
        ?string $notes = null
    ): Booking {
        if (! $plan->is_active) {
            throw ValidationException::withMessages([
                'shooting_plan_id' => ['選択された撮影プランは現在受付停止中です。'],
            ]);
        }

        $startsAt = CarbonImmutable::parse($startsAtInput);
        $endsAt = $startsAt->addMinutes($plan->duration_minutes);

        // 前後の移動・準備バッファも含めて既存予約と衝突しないか判定する
        $checkStart = $startsAt->subMinutes($plan->buffer_minutes);
        $checkEnd = $endsAt->addMinutes($plan->buffer_minutes);

        return DB::transaction(function () use (
            $client,
            $plan,
            $startsAt,
            $endsAt,
            $checkStart,
            $checkEnd,
            $locationText,
            $notes
        ): Booking {
            // カメラマン行をロックして同時予約のレースコンディションを防ぐ
            User::query()
                ->whereKey($plan->photographer_id)
                ->lockForUpdate()
                ->first();

            $activeStatuses = [
                BookingStatus::Pending->value,
                BookingStatus::Confirmed->value,
                BookingStatus::Completed->value,
            ];

            $hasConflict = Booking::query()
                ->where('photographer_id', $plan->photographer_id)
                ->whereIn('status', $activeStatuses)
                ->where('starts_at', '<', $checkEnd)
                ->where('ends_at', '>', $checkStart)
                ->lockForUpdate()
                ->exists();

            if ($hasConflict) {
                throw ValidationException::withMessages([
                    'starts_at' => ['指定された時間帯（前後バッファ含む）はすでに予約が入っています。'],
                ]);
            }

            return Booking::query()->create([
                'booking_number' => $this->generateBookingNumber(),
                'photographer_id' => $plan->photographer_id,
                'client_id' => $client->id,
                'shooting_plan_id' => $plan->id,
                'status' => BookingStatus::Pending,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'location_text' => $locationText,
                'notes' => $notes,
                'plan_price_yen_snapshot' => $plan->base_price_yen,
                'tax_rate_snapshot' => $plan->tax_rate,
            ]);
        });
    }

    private function generateBookingNumber(): string
    {
        return 'BK-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
    }
}