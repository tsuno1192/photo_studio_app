<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                注文履歴
            </h2>
            <a href="{{ route('orders.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                新規注文
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @forelse ($orders as $order)
                <div class="bg-white shadow-sm sm:rounded-lg p-5 flex items-center justify-between">
                    <div>
                        <div class="font-semibold text-gray-900">注文 #{{ $order->id }}</div>
                        <div class="text-sm text-gray-500">
                            状態: {{ $order->status->label() }} / 明細 {{ $order->items_count }} 件 / 合計 {{ number_format($order->total_yen) }} 円
                        </div>
                    </div>
                    <a href="{{ route('orders.show', $order) }}" class="text-indigo-600 hover:underline text-sm">
                        詳細を見る
                    </a>
                </div>
            @empty
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-center text-gray-500">
                    注文履歴はありません。
                </div>
            @endforelse

            <div>{{ $orders->links() }}</div>
        </div>
    </div>
</x-app-layout>