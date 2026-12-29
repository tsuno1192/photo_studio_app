<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    /**
     * 予約枠を占有するステータスか（重複判定用）
     */
    public function blocksSlot(): bool
    {
        return in_array($this, [self::Pending, self::Confirmed, self::Completed], true);
    }
}
