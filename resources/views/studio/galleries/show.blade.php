<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                納品ギャラリー管理：{{ $gallery->title }}
            </h2>
            <a href="{{ route('galleries.show', $gallery) }}" class="text-sm text-indigo-600 hover:underline">
                依頼者ビューを確認
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                <div class="text-sm text-gray-700 flex flex-wrap gap-6">
                    <span>状態: <strong>{{ $gallery->status->label() }}</strong></span>
                    <span>期限: <strong>{{ $gallery->expires_at?->format('Y-m-d H:i') ?? '無期限' }}</strong></span>
                    <span>写真枚数: <strong>{{ $gallery->photos->count() }} 枚</strong></span>
                </div>

                <div class="flex flex-wrap items-end gap-4">
                    <form method="POST" action="{{ route('studio.galleries.publish', $gallery) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-4 py-2 bg-emerald-600 text-white text-sm rounded-md hover:bg-emerald-500">
                            公開する
                        </button>
                    </form>

                    <form method="POST" action="{{ route('studio.galleries.extend', $gallery) }}" class="flex items-end gap-2">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label for="expires_at" class="block text-xs text-gray-600">新しい期限</label>
                            <input id="expires_at" name="expires_at" type="datetime-local" class="mt-1 rounded-md border-gray-300 text-sm" required />
                        </div>
                        <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-sm rounded-md hover:bg-gray-700">
                            期限延長
                        </button>
                    </form>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('studio.galleries.photos.store', $gallery) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label for="photos" class="block text-sm font-medium text-gray-700">写真アップロード（複数可）</label>
                        <input id="photos" name="photos[]" type="file" accept="image/*" multiple class="mt-1 block text-sm" required />
                        @error('photos') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        @error('photos.*') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                        アップロード
                    </button>
                </form>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-sm font-semibold text-gray-800 mb-3">登録済み写真</h3>
                <ul class="divide-y divide-gray-200 text-sm">
                    @forelse ($gallery->photos as $photo)
                        <li class="py-2 flex items-center justify-between">
                            <span>{{ $photo->original_filename }}</span>
                            <a href="{{ route('galleries.photos.download', [$gallery, $photo]) }}" class="text-indigo-600 hover:underline">
                                DL
                            </a>
                        </li>
                    @empty
                        <li class="py-4 text-gray-500">まだ写真がありません。</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>