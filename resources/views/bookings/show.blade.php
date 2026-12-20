<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                予約詳細：{{ $booking->booking_number }}
            </h2>
            <a href="{{ route('bookings.index') }}" class="text-sm text-indigo-600 hover:underline">
                予約一覧へ戻る
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4 text-sm">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-gray-500">ステータス</dt>
                        <dd class="font-medium text-gray-900">{{ $booking->status->value }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">撮影プラン</dt>
                        <dd class="font-medium text-gray-900">{{ $booking->shootingPlan->title }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">担当カメラマン</dt>
                        <dd class="font-medium text-gray-900">{{ $booking->photographer->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">依頼者</dt>
                        <dd class="font-medium text-gray-900">{{ $booking->client->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">撮影日時</dt>
                        <dd class="font-medium text-gray-900">
                            {{ $booking->starts_at->format('Y-m-d H:i') }} 〜 {{ $booking->ends_at->format('Y-m-d H:i') }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">撮影場所</dt>
                        <dd class="font-medium text-gray-900">{{ $booking->location_text }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">確定料金（スナップショット）</dt>
                        <dd class="font-medium text-gray-900">
                            ¥{{ number_format($booking->plan_price_yen_snapshot) }}（税率 {{ $booking->tax_rate_snapshot }}%）
                        </dd>
                    </div>
                </dl>

                @if ($booking->notes)
                    <div class="pt-4 border-t border-gray-200">
                        <dt class="text-gray-500">備考・要望</dt>
                        <dd class="mt-1 text-gray-900 whitespace-pre-line">{{ $booking->notes }}</dd>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>