<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                プリント・アルバム商品一覧
            </h2>
            <a href="{{ route('orders.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                注文を作成する
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-5">
            @forelse ($products as $product)
                <div class="bg-white shadow-sm sm:rounded-lg p-5 space-y-2">
                    <div class="font-semibold text-gray-900">{{ $product->name }}</div>
                    @if ($product->description)
                        <p class="text-sm text-gray-600">{{ $product->description }}</p>
                    @endif
                    <div class="text-sm text-gray-800">
                        税抜 {{ number_format($product->unit_price_yen) }} 円（税率 {{ $product->tax_rate }}%）
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white shadow-sm sm:rounded-lg p-6 text-center text-gray-500">
                    現在販売中の商品はありません。
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>