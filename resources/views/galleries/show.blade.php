<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $gallery->title }}
            </h2>
            <a href="{{ route('galleries.index') }}" class="text-sm text-gray-600 hover:underline">一覧へ戻る</a>
        </div>
    </x-slot>

    @if (auth()->id() === $gallery->client_id)
    <a
        href="{{ route('orders.create', ['gallery_id' => $gallery->id, 'booking_id' => $gallery->booking_id]) }}"
        class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
        このギャラリーから追加注文する
    </a>
    @endif

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg p-5 text-sm text-gray-700 flex flex-wrap gap-6">
                <span>状態: <strong>{{ $gallery->status->label() }}</strong></span>
                <span>枚数: <strong>{{ $gallery->photos->count() }} 枚</strong></span>
                <span>期限: <strong>{{ $gallery->expires_at?->format('Y-m-d H:i') ?? '無期限' }}</strong></span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
                @forelse ($gallery->photos as $photo)
                <div class="bg-white shadow-sm sm:rounded-lg p-4 flex flex-col justify-between gap-3">
                    <div class="text-sm font-medium text-gray-900 break-all">
                        {{ $photo->original_filename }}
                    </div>
                    <div class="text-xs text-gray-500">
                        {{ number_format($photo->size_bytes / 1024, 1) }} KB
                    </div>
                    <a
                        href="{{ route('galleries.photos.download', [$gallery, $photo]) }}"
                        class="inline-flex justify-center px-3 py-2 bg-gray-900 text-white text-sm rounded-md hover:bg-gray-700">
                        ダウンロード
                    </a>
                </div>
                @empty
                <div class="col-span-full bg-white shadow-sm sm:rounded-lg p-6 text-center text-gray-500">
                    まだ写真が登録されていません。
                </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>