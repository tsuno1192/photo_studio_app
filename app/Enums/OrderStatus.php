<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Fulfilled = 'fulfilled';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => '注文確定待ち・未払い',
            self::Paid => '入金済み',
            self::Fulfilled => '発送・納品完了',
            self::Cancelled => 'キャンセル',
        };
    }
}
