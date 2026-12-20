<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                予約一覧
            </h2>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('plans.index') }}" class="text-gray-600 hover:underline">プラン一覧</a>
                <a href="{{ route('bookings.create') }}" class="text-indigo-600 font-medium hover:underline">
                    新規予約
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">予約番号</th>
                            <th class="px-4 py-3">プラン</th>
                            <th class="px-4 py-3">日時</th>
                            <th class="px-4 py-3">場所</th>
                            <th class="px-4 py-3">状態</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($bookings as $booking)
                            <tr>
                                <td class="px-4 py-3 font-mono">{{ $booking->booking_number }}</td>
                                <td class="px-4 py-3">{{ $booking->shootingPlan->title }}</td>
                                <td class="px-4 py-3">
                                    {{ $booking->starts_at->format('Y-m-d H:i') }} 〜 {{ $booking->ends_at->format('H:i') }}
                                </td>
                                <td class="px-4 py-3">{{ $booking->location_text }}</td>
                                <td class="px-4 py-3">{{ $booking->status->value }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('bookings.show', $booking) }}" class="text-indigo-600 hover:underline">
                                        詳細
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                    予約データはありません。
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
</x-app-layout>