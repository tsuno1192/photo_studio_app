<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Booking;
use App\Models\Gallery;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderCreationService
{
    /**
     * @param  array<int, array{product_id: int, quantity: int}>  $items
     */
    public function create(
        User $client,
        array $items,
        ?Booking $booking = null,
        ?Gallery $gallery = null,
    ): Order {
        $aggregatedQuantities = [];

        foreach ($items as $item) {
            $productId = (int) ($item['product_id'] ?? 0);
            $quantity = (int) ($item['quantity'] ?? 0);

            if ($productId <= 0 || $quantity <= 0) {
                throw ValidationException::withMessages([
                    'items' => '商品と数量は1以上で指定してください。',
                ]);
            }

            $aggregatedQuantities[$productId] = ($aggregatedQuantities[$productId] ?? 0) + $quantity;
        }

        if ($aggregatedQuantities === []) {
            throw ValidationException::withMessages([
                'items' => '注文商品が選択されていません。',
            ]);
        }

        return DB::transaction(function () use ($client, $aggregatedQuantities, $booking, $gallery): Order {
            $productIds = array_keys($aggregatedQuantities);

            /** @var Collection<int, Product> $products */
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($productIds as $productId) {
                $product = $products->get($productId);

                if ($product === null || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'items' => "選択された商品（ID: {$productId}）は現在注文できません。",
                    ]);
                }
            }

            $order = Order::query()->create([
                'client_id' => $client->id,
                'booking_id' => $booking?->id,
                'gallery_id' => $gallery?->id,
                'status' => OrderStatus::Pending,
                'subtotal_yen' => 0,
                'tax_yen' => 0,
                'total_yen' => 0,
                'ordered_at' => now(),
            ]);

            $subtotalSum = 0;
            $taxSum = 0;
            $totalSum = 0;

            foreach ($aggregatedQuantities as $productId => $quantity) {
                /** @var Product $product */
                $product = $products->get($productId);

                $unitPrice = (int) $product->unit_price_yen;
                $taxRate = (float) $product->tax_rate;

                $lineSubtotal = $unitPrice * $quantity;
                $lineTax = (int) floor($lineSubtotal * $taxRate / 100);
                $lineTotal = $lineSubtotal + $lineTax;

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name_snapshot' => $product->name,
                    'unit_price_yen_snapshot' => $unitPrice,
                    'tax_rate_snapshot' => $product->tax_rate,
                    'quantity' => $quantity,
                    'line_subtotal_yen' => $lineSubtotal,
                    'line_tax_yen' => $lineTax,
                    'line_total_yen' => $lineTotal,
                ]);

                $subtotalSum += $lineSubtotal;
                $taxSum += $lineTax;
                $totalSum += $lineTotal;
            }

            $order->update([
                'subtotal_yen' => $subtotalSum,
                'tax_yen' => $taxSum,
                'total_yen' => $totalSum,
            ]);

            return $order->load('items');
        });
    }
}
