<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_creates_order_with_snapshot_and_product_update_does_not_mutate_history(): void
    {
        $client = User::factory()->create(['role' => UserRole::Client]);
        $otherClient = User::factory()->create(['role' => UserRole::Client]);

        $album = Product::query()->create([
            'name' => 'プレミアムアルバム',
            'unit_price_yen' => 15000,
            'tax_rate' => 10.00,
            'is_active' => true,
        ]);

        $print = Product::query()->create([
            'name' => 'L判プリント',
            'unit_price_yen' => 555,
            'tax_rate' => 10.00,
            'is_active' => true,
        ]);

        $response = $this->actingAs($client)->post(route('orders.store'), [
            'items' => [
                ['product_id' => $album->id, 'quantity' => 1],
                ['product_id' => $print->id, 'quantity' => 2],
            ],
        ]);

        $response->assertRedirect();

        $order = Order::query()->with('items')->firstOrFail();

        // 15000 + 1110 = 16110, tax = floor(1500) + floor(111) = 1611, total = 17721
        $this->assertSame(16110, $order->subtotal_yen);
        $this->assertSame(1611, $order->tax_yen);
        $this->assertSame(17721, $order->total_yen);
        $this->assertSame(OrderStatus::Pending, $order->status);

        // 商品マスタを後から変更しても過去注文のスナップショットは不変
        $album->update([
            'name' => '改定後アルバム',
            'unit_price_yen' => 99999,
            'tax_rate' => 8.00,
        ]);

        $order->refresh()->load('items');
        $albumItem = $order->items->firstWhere('product_id', $album->id);

        $this->assertNotNull($albumItem);
        $this->assertSame('プレミアムアルバム', $albumItem->product_name_snapshot);
        $this->assertSame(15000, $albumItem->unit_price_yen_snapshot);
        $this->assertEquals('10.00', (string) $albumItem->tax_rate_snapshot);

        // 他人の注文は 403
        $this->actingAs($otherClient)->get(route('orders.show', $order))->assertForbidden();

        // 本人はキャンセル可能
        $this->actingAs($client)->patch(route('orders.cancel', $order))->assertRedirect();
        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
    }

    public function test_inactive_product_is_rejected_without_persisting_order(): void
    {
        $client = User::factory()->create(['role' => UserRole::Client]);
        $product = Product::query()->create([
            'name' => '販売終了商品',
            'unit_price_yen' => 3000,
            'tax_rate' => 10.00,
            'is_active' => false,
        ]);

        $this->actingAs($client)
            ->post(route('orders.store'), [
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 1],
                ],
            ])
            ->assertSessionHasErrors('items');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
    }
}
