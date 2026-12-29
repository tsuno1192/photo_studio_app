<?php

namespace App\Enums;

enum GalleryStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::Draft => '下書き',
            self::Published => '公開中',
            self::Expired => '期限切れ',
        };
    }
}
