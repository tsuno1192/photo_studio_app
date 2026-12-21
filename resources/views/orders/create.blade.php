<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            追加注文の作成
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('orders.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-5">
                @csrf

                @if ($bookingId)
                    <input type="hidden" name="booking_id" value="{{ $bookingId }}">
                @endif
                @if ($galleryId)
                    <input type="hidden" name="gallery_id" value="{{ $galleryId }}">
                @endif

                @error('items')
                    <div class="rounded-md bg-red-50 p-3 text-sm text-red-700">{{ $message }}</div>
                @enderror

                <div class="space-y-3">
                    @foreach ($products as $index => $product)
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3 gap-4">
                            <div>
                                <div class="font-medium text-gray-900">{{ $product->name }}</div>
                                <div class="text-xs text-gray-500">
                                    税抜 {{ number_format($product->unit_price_yen) }} 円 / 税率 {{ $product->tax_rate }}%
                                </div>
                                <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $product->id }}">
                            </div>
                            <div class="w-28">
                                <label for="qty_{{ $index }}" class="sr-only">数量</label>
                                <input
                                    id="qty_{{ $index }}"
                                    name="items[{{ $index }}][quantity]"
                                    type="number"
                                    min="0"
                                    max="99"
                                    value="{{ old("items.{$index}.quantity", 0) }}"
                                    class="w-full rounded-md border-gray-300 text-sm"
                                >
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('orders.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:underline">キャンセル</a>
                    <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-sm rounded-md hover:bg-gray-700">
                        注文を確定する
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>