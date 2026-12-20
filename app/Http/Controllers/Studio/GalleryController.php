<?php

namespace App\Http\Controllers\Studio;

use App\Enums\GalleryStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ExtendGalleryRequest;
use App\Http\Requests\StoreGalleryRequest;
use App\Models\Booking;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function store(StoreGalleryRequest $request, Booking $booking): RedirectResponse
    {
        if ($booking->gallery()->exists()) {
            return redirect()
                ->route('studio.galleries.show', $booking->gallery)
                ->with('status', 'この予約の納品ギャラリーはすでに作成済みです。');
        }

        $validated = $request->validated();

        $gallery = Gallery::query()->create([
            'booking_id' => $booking->id,
            'photographer_id' => $booking->photographer_id,
            'client_id' => $booking->client_id,
            'title' => $validated['title'] ?? ($booking->plan_title_snapshot . ' 納品ギャラリー'),
            'status' => GalleryStatus::Draft,
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        return redirect()
            ->route('studio.galleries.show', $gallery)
            ->with('status', '納品ギャラリーを作成しました。');
    }

    public function show(Gallery $gallery): View
    {
        Gate::authorize('manage', $gallery);

        $gallery->load(['photos', 'booking', 'client']);

        return view('studio.galleries.show', [
            'gallery' => $gallery,
        ]);
    }

    public function publish(Gallery $gallery): RedirectResponse
    {
        Gate::authorize('manage', $gallery);

        $gallery->update([
            'status' => GalleryStatus::Published,
            'published_at' => $gallery->published_at ?? now(),
        ]);

        return back()->with('status', 'ギャラリーを公開しました。');
    }

    public function extend(ExtendGalleryRequest $request, Gallery $gallery): RedirectResponse
    {
        $validated = $request->validated();

        $gallery->update([
            'expires_at' => $validated['expires_at'],
            'status' => $gallery->published_at !== null
                ? GalleryStatus::Published
                : $gallery->status,
        ]);

        return back()->with('status', '閲覧期限を更新しました。');
    }
}