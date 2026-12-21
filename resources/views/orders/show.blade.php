<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                注文詳細 #{{ $order->id }}
            </h2>
            <a href="{{ route('orders.index') }}" class="text-sm text-gray-600 hover:underline">一覧へ戻る</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                <div class="text-sm text-gray-700 flex flex-wrap gap-6">
                    <span>状態: <strong>{{ $order->status->label() }}</strong></span>
                    <span>小計: <strong>{{ number_format($order->subtotal_yen) }} 円</strong></span>
                    <span>消費税: <strong>{{ number_format($order->tax_yen) }} 円</strong></span>
                    <span>合計: <strong>{{ number_format($order->total_yen) }} 円</strong></span>
                </div>

                @can('cancel', $order)
                    <form method="POST" action="{{ route('orders.cancel', $order) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm rounded-md hover:bg-red-500">
                            注文をキャンセル
                        </button>
                    </form>
                @endcan
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="border-b text-gray-500">
                            <th class="py-2">商品名（購入時）</th>
                            <th class="py-2 text-right">単価</th>
                            <th class="py-2 text-right">税率</th>
                            <th class="py-2 text-right">数量</th>
                            <th class="py-2 text-right">小計</th>
                            <th class="py-2 text-right">税額</th>
                            <th class="py-2 text-right">合計</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="py-2">{{ $item->product_name_snapshot }}</td>
                                <td class="py-2 text-right">{{ number_format($item->unit_price_yen_snapshot) }}円</td>
                                <td class="py-2 text-right">{{ $item->tax_rate_snapshot }}%</td>
                                <td class="py-2 text-right">{{ $item->quantity }}</td>
                                <td class="py-2 text-right">{{ number_format($item->line_subtotal_yen) }}円</td>
                                <td class="py-2 text-right">{{ number_format($item->line_tax_yen) }}円</td>
                                <td class="py-2 text-right font-medium">{{ number_format($item->line_total_yen) }}円</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>