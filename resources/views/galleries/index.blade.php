<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            納品ギャラリー一覧
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @forelse ($galleries as $gallery)
                <div class="bg-white shadow-sm sm:rounded-lg p-5 flex items-center justify-between">
                    <div>
                        <div class="font-semibold text-gray-900">{{ $gallery->title }}</div>
                        <div class="text-sm text-gray-500">
                            写真 {{ $gallery->photos_count }} 枚 / 状態: {{ $gallery->status->label() }}
                            @if ($gallery->expires_at)
                                / 期限: {{ $gallery->expires_at->format('Y-m-d H:i') }}
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('galleries.show', $gallery) }}" class="text-indigo-600 hover:underline text-sm">
                            閲覧する
                        </a>
                        @if (auth()->id() === $gallery->photographer_id)
                            <a href="{{ route('studio.galleries.show', $gallery) }}" class="text-gray-700 hover:underline text-sm">
                                管理画面
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-center text-gray-500">
                    表示できる納品ギャラリーはありません。
                </div>
            @endforelse

            <div>{{ $galleries->links() }}</div>
        </div>
    </div>
</x-app-layout>