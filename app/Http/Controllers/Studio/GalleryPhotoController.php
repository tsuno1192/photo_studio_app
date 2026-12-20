<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGalleryPhotoRequest;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class GalleryPhotoController extends Controller
{
    public function store(StoreGalleryPhotoRequest $request, Gallery $gallery): RedirectResponse
    {
        $disk = 'local';
        $nextSortOrder = ((int) $gallery->photos()->max('sort_order')) + 1;

        /** @var UploadedFile $file */
        foreach ($request->file('photos', []) as $file) {
            $extension = $file->getClientOriginalExtension() ?: 'jpg';
            $storedName = Str::uuid()->toString() . '.' . $extension;
            $path = "galleries/{$gallery->id}/{$storedName}";

            $file->storeAs("galleries/{$gallery->id}", $storedName, $disk);

            $gallery->photos()->create([
                'disk' => $disk,
                'path' => $path,
                'original_filename' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType() ?: 'image/jpeg',
                'size_bytes' => (int) $file->getSize(),
                'sort_order' => $nextSortOrder++,
            ]);
        }

        return back()->with('status', '写真をアップロードしました。');
    }
}