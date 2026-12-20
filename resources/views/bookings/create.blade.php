<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            撮影予約の作成
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('bookings.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="shooting_plan_id" class="block text-sm font-medium text-gray-700">
                            撮影プラン
                        </label>
                        <select
                            id="shooting_plan_id"
                            name="shooting_plan_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            required
                        >
                            <option value="">選択してください</option>
                            @foreach ($plans as $plan)
                                @php
                                    $currentPlanId = old('shooting_plan_id', $selectedPlanId);
                                @endphp
                                <option value="{{ $plan->id }}" @selected((int) $currentPlanId === $plan->id)>
                                    {{ $plan->title }} — ¥{{ number_format($plan->base_price_yen) }}（{{ $plan->duration_minutes }}分）
                                </option>
                            @endforeach
                        </select>
                        @error('shooting_plan_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="starts_at" class="block text-sm font-medium text-gray-700">
                            撮影開始日時
                        </label>
                        <input
                            id="starts_at"
                            name="starts_at"
                            type="datetime-local"
                            value="{{ old('starts_at') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            required
                        />
                        @error('starts_at')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="location_text" class="block text-sm font-medium text-gray-700">
                            撮影場所
                        </label>
                        <input
                            id="location_text"
                            name="location_text"
                            type="text"
                            value="{{ old('location_text') }}"
                            placeholder="例：横浜みなとみらい / スタジオA"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            required
                        />
                        @error('location_text')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700">
                            備考・要望
                        </label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="4"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                        >{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('plans.index') }}" class="text-sm text-gray-600 hover:underline">
                            キャンセル
                        </a>
                        <button
                            type="submit"
                            class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-700"
                        >
                            予約を申し込む
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>