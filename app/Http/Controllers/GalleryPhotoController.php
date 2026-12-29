<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\GalleryPhoto;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GalleryPhotoController extends Controller
{
    public function download(Gallery $gallery, GalleryPhoto $photo): StreamedResponse
    {
        abort_unless($photo->gallery_id === $gallery->id, 404);

        Gate::authorize('download', $gallery);

        $disk = Storage::disk($photo->disk);
        abort_unless($disk->exists($photo->path), 404);

        /** @var FilesystemAdapter $disk */
        return $disk->download($photo->path, basename($photo->original_filename));
    }
}
