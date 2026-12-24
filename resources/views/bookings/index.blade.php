<x-app-layout>
    <x-slot name="header">
        <div class="max-w-5xl mx-auto text-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
                撮影予約一覧
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- ★ ここを差し替え --}}
            <div class="pt-1">
                <x-booking-cta align="center" size="lg" />
            </div>

            {{-- 予約一覧テーブル --}}
            <div class="bg-white shadow-sm rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-700">
                        <thead class="bg-gray-50 border-b text-gray-600">
                            <tr>
                                <th class="px-6 py-3.5 font-semibold">予約番号</th>
                                <th class="px-6 py-3.5 font-semibold">プラン</th>
                                <th class="px-6 py-3.5 font-semibold">日時</th>
                                <th class="px-6 py-3.5 font-semibold">場所</th>
                                <th class="px-6 py-3.5 font-semibold">状態</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($bookings as $booking)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium text-gray-900">#{{ $booking->id }}</td>
                                    <td class="px-6 py-4">{{ $booking->plan?->name ?? '-' }}</td>
                                    <td class="px-6 py-4">{{ $booking->starts_at?->format('Y-m-d H:i') ?? '-' }}</td>
                                    <td class="px-6 py-4">{{ $booking->location ?? '-' }}</td>
                                    <td class="px-6 py-4">{{ $booking->status?->label() ?? $booking->status }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                        予約データはありません。
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>