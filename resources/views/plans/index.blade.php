<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                撮影プラン一覧
            </h2>
            <a href="{{ route('bookings.index') }}" class="text-sm text-indigo-600 hover:underline">
                予約一覧へ
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 grid gap-6 md:grid-cols-2">
            @forelse ($plans as $plan)
                <div class="bg-white shadow-sm sm:rounded-lg p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-baseline justify-between gap-4">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $plan->title }}</h3>
                            <span class="text-sm font-medium text-gray-700">
                                ¥{{ number_format($plan->base_price_yen) }}（税込{{ $plan->tax_rate }}%）
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">
                            担当: {{ $plan->photographer->name }} / 撮影 {{ $plan->duration_minutes }}分（前後バッファ {{ $plan->buffer_minutes }}分）
                        </p>
                        @if ($plan->description)
                            <p class="mt-3 text-sm text-gray-700 whitespace-pre-line">{{ $plan->description }}</p>
                        @endif
                    </div>

                    <div class="mt-6">
                        <a
                            href="{{ route('bookings.create', ['plan_id' => $plan->id]) }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-700"
                        >
                            このプランで予約する
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-sm text-gray-600 col-span-2">
                    現在公開中の撮影プランはありません。
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>