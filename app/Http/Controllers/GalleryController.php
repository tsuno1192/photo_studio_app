<?php

namespace App\Http\Controllers;

use App\Enums\GalleryStatus;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Gallery::class);

        $user = $request->user();

        $galleries = Gallery::query()
            ->withCount('photos')
            ->where(function ($query) use ($user): void {
                $query->where('photographer_id', $user->id)
                    ->orWhere(function ($clientQuery) use ($user): void {
                        $clientQuery->where('client_id', $user->id)
                            ->where('status', GalleryStatus::Published)
                            ->where(function ($expiryQuery): void {
                                $expiryQuery->whereNull('expires_at')
                                    ->orWhere('expires_at', '>', now());
                            });
                    });
            })
            ->latest()
            ->paginate(15);

        return view('galleries.index', [
            'galleries' => $galleries,
        ]);
    }

    public function show(Gallery $gallery): View
    {
        Gate::authorize('view', $gallery);

        $gallery->load(['photos', 'photographer']);

        return view('galleries.show', [
            'gallery' => $gallery,
        ]);
    }
}
