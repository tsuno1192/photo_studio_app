<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                撮影プラン管理
            </h2>
            <a
                href="{{ route('studio.plans.create') }}"
                class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-700"
            >
                新規プラン作成
            </a>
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
                            <th class="px-4 py-3">プラン名</th>
                            <th class="px-4 py-3">時間 / バッファ</th>
                            <th class="px-4 py-3">基本料金</th>
                            <th class="px-4 py-3">公開状態</th>
                            <th class="px-4 py-3 text-right">操作</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($plans as $plan)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $plan->title }}</td>
                                <td class="px-4 py-3">{{ $plan->duration_minutes }}分 / {{ $plan->buffer_minutes }}分</td>
                                <td class="px-4 py-3">¥{{ number_format($plan->base_price_yen) }}（{{ $plan->tax_rate }}%）</td>
                                <td class="px-4 py-3">
                                    @if ($plan->is_active)
                                        <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">公開中</span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded bg-gray-100 text-gray-700">非公開</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('studio.plans.edit', $plan) }}" class="text-indigo-600 hover:underline">
                                        編集
                                    </a>
                                    <form method="POST" action="{{ route('studio.plans.toggle-active', $plan) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-sm text-gray-700 hover:underline">
                                            {{ $plan->is_active ? '非公開にする' : '公開する' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                    撮影プランがまだ登録されていません。
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $plans->links() }}
            </div>
        </div>
    </div>
</x-app-layout>