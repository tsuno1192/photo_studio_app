<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_photographer_creates_uploads_publishes_and_client_downloads(): void
    {
        Storage::fake('local');

        $photographer = User::factory()->create(['role' => UserRole::Photographer]);
        $client = User::factory()->create(['role' => UserRole::Client]);
        $otherClient = User::factory()->create(['role' => UserRole::Client]);

        $booking = Booking::factory()->create([
            'photographer_id' => $photographer->id,
            'client_id' => $client->id,
        ]);

        // 1. ギャラリー作成（初期は draft）
        $this->actingAs($photographer)
            ->post(route('studio.bookings.gallery.store', $booking), [
                'title' => '七五三納品データ',
                'expires_at' => now()->addDays(7)->toDateTimeString(),
            ])
            ->assertRedirect();

        $gallery = Gallery::query()->where('booking_id', $booking->id)->firstOrFail();

        // 2. 写真アップロード
        $photoFile = UploadedFile::fake()->image('cut01.jpg', 1200, 800);

        $this->actingAs($photographer)
            ->post(route('studio.galleries.photos.store', $gallery), [
                'photos' => [$photoFile],
            ])
            ->assertRedirect();

        $photo = $gallery->photos()->firstOrFail();
        $this->assertTrue(Storage::disk('local')->exists($photo->path));

        // 3. 下書き中は依頼者・他人ともに 403
        $this->actingAs($client)->get(route('galleries.show', $gallery))->assertForbidden();
        $this->actingAs($otherClient)->get(route('galleries.show', $gallery))->assertForbidden();

        // 4. 公開後は依頼者が閲覧・DL可能、他人は 403
        $this->actingAs($photographer)
            ->patch(route('studio.galleries.publish', $gallery))
            ->assertRedirect();

        $this->actingAs($client)
            ->get(route('galleries.show', $gallery))
            ->assertOk();

        $this->actingAs($client)
            ->get(route('galleries.photos.download', [$gallery, $photo]))
            ->assertOk();

        $this->actingAs($otherClient)
            ->get(route('galleries.photos.download', [$gallery, $photo]))
            ->assertForbidden();
    }

    public function test_expired_gallery_blocks_client_until_extended_by_photographer(): void
    {
        $photographer = User::factory()->create(['role' => UserRole::Photographer]);
        $client = User::factory()->create(['role' => UserRole::Client]);
        $booking = Booking::factory()->create([
            'photographer_id' => $photographer->id,
            'client_id' => $client->id,
        ]);

        $gallery = Gallery::factory()->create([
            'booking_id' => $booking->id,
            'photographer_id' => $photographer->id,
            'client_id' => $client->id,
            'title' => '期限切れギャラリー',
            'status' => 'published',
            'published_at' => now()->subDays(10),
            'expires_at' => now()->subHour(),
        ]);

        // 期限切れ：依頼者は 403、担当カメラマンは閲覧可
        $this->actingAs($client)->get(route('galleries.show', $gallery))->assertForbidden();
        $this->actingAs($photographer)->get(route('galleries.show', $gallery))->assertOk();

        // 期限延長で依頼者が再アクセス可能
        $this->actingAs($photographer)
            ->patch(route('studio.galleries.extend', $gallery), [
                'expires_at' => now()->addDays(14)->toDateTimeString(),
            ])
            ->assertRedirect();

        $this->actingAs($client)->get(route('galleries.show', $gallery))->assertOk();
    }
}
