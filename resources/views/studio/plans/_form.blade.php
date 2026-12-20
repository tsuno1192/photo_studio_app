<div>
    <label for="title" class="block text-sm font-medium text-gray-700">プラン名</label>
    <input
        id="title"
        name="title"
        type="text"
        value="{{ old('title', $plan?->title) }}"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
        required
    />
    @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="description" class="block text-sm font-medium text-gray-700">説明</label>
    <textarea
        id="description"
        name="description"
        rows="4"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
    >{{ old('description', $plan?->description) }}</textarea>
    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="duration_minutes" class="block text-sm font-medium text-gray-700">撮影時間（分）</label>
        <input
            id="duration_minutes"
            name="duration_minutes"
            type="number"
            min="15"
            value="{{ old('duration_minutes', $plan?->duration_minutes ?? 60) }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
            required
        />
        @error('duration_minutes') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="buffer_minutes" class="block text-sm font-medium text-gray-700">前後バッファ（分）</label>
        <input
            id="buffer_minutes"
            name="buffer_minutes"
            type="number"
            min="0"
            value="{{ old('buffer_minutes', $plan?->buffer_minutes ?? 30) }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
            required
        />
        @error('buffer_minutes') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="base_price_yen" class="block text-sm font-medium text-gray-700">基本料金（円）</label>
        <input
            id="base_price_yen"
            name="base_price_yen"
            type="number"
            min="0"
            value="{{ old('base_price_yen', $plan?->base_price_yen ?? 30000) }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
            required
        />
        @error('base_price_yen') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="tax_rate" class="block text-sm font-medium text-gray-700">税率（%）</label>
        <input
            id="tax_rate"
            name="tax_rate"
            type="number"
            min="0"
            max="100"
            value="{{ old('tax_rate', $plan?->tax_rate ?? 10) }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
            required
        />
        @error('tax_rate') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="flex items-center gap-2">
    <input
        id="is_active"
        name="is_active"
        type="checkbox"
        value="1"
        @checked((bool) old('is_active', $plan?->is_active ?? true))
        class="rounded border-gray-300 text-indigo-600"
    />
    <label for="is_active" class="text-sm text-gray-700">公開する（予約受付対象にする）</label>
</div>
