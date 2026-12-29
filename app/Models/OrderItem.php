<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name_snapshot',
        'unit_price_yen_snapshot',
        'tax_rate_snapshot',
        'quantity',
        'line_subtotal_yen',
        'line_tax_yen',
        'line_total_yen',
    ];

    protected function casts(): array
    {
        return [
            'unit_price_yen_snapshot' => 'integer',
            'tax_rate_snapshot' => 'decimal:2',
            'quantity' => 'integer',
            'line_subtotal_yen' => 'integer',
            'line_tax_yen' => 'integer',
            'line_total_yen' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
