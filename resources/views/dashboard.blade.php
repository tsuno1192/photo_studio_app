<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @php
            $user = auth()->user();
            $roleLabel = is_object($user?->role) ? ($user->role->value ?? $user->role->name) : ($user?->role ?? '-');
            @endphp

            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-sm text-gray-700">
                ログイン中: <strong>{{ $user?->name }}</strong>（ロール: {{ $roleLabel }}）
            </div>

            {{-- ★ ここに追加（画面中央上部のメインCTA） --}}
            <div class="bg-white shadow-sm sm:rounded-xl p-6">
                <x-booking-cta align="center" size="lg" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @if (Route::has('bookings.index'))
                <a href="{{ route('bookings.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-5 hover:ring-2 hover:ring-indigo-500 transition">
                    <div class="font-semibold text-gray-900">撮影予約</div>
                    <div class="text-sm text-gray-500 mt-1">予約一覧・新規予約・状態確認</div>
                </a>
                @endif

                {{-- ★ カード一覧にもプラン一覧を追加したい場合 --}}
                @if (Route::has('plans.index'))
                <a href="{{ route('plans.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-5 hover:ring-2 hover:ring-indigo-500 transition">
                    <div class="font-semibold text-gray-900">プラン一覧</div>
                    <div class="text-sm text-gray-500 mt-1">撮影プランの確認・料金比較</div>
                </a>
                @endif

                @if (Route::has('galleries.index'))
                <a href="{{ route('galleries.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-5 hover:ring-2 hover:ring-indigo-500 transition">
                    <div class="font-semibold text-gray-900">納品ギャラリー</div>
                    <div class="text-sm text-gray-500 mt-1">非公開写真の閲覧・ダウンロード</div>
                </a>
                @endif

                @if (Route::has('products.index'))
                <a href="{{ route('products.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-5 hover:ring-2 hover:ring-indigo-500 transition">
                    <div class="font-semibold text-gray-900">プリント・アルバム商品</div>
                    <div class="text-sm text-gray-500 mt-1">販売中商品の一覧確認</div>
                </a>
                @endif

                @if (Route::has('orders.index'))
                <a href="{{ route('orders.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-5 hover:ring-2 hover:ring-indigo-500 transition">
                    <div class="font-semibold text-gray-900">注文履歴</div>
                    <div class="text-sm text-gray-500 mt-1">追加注文の作成・明細・キャンセル</div>
                </a>
                @endif

                @if (Route::has('orders.create'))
                <a href="{{ route('orders.create') }}" class="block bg-white shadow-sm sm:rounded-lg p-5 hover:ring-2 hover:ring-indigo-500 transition">
                    <div class="font-semibold text-gray-900">新規注文を作成</div>
                    <div class="text-sm text-gray-500 mt-1">商品を選んで注文を確定</div>
                </a>
                @endif

                @if (Route::has('studio.orders.index'))
                @can('manageStudio', \App\Models\Order::class)
                <a href="{{ route('studio.orders.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-5 hover:ring-2 hover:ring-emerald-500 transition">
                    <div class="font-semibold text-gray-900">注文管理（スタジオ）</div>
                    <div class="text-sm text-gray-500 mt-1">入金済み・発送完了ステータス更新</div>
                </a>
                @endcan
                @endif

                {{-- ★ ここから追加 --}}
                @if (Route::has('studio.plans.index'))
                <a href="{{ route('studio.plans.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-5 hover:ring-2 hover:ring-emerald-500 transition">
                    <div class="font-semibold text-gray-900">プラン管理（スタジオ）</div>
                    <div class="text-sm text-gray-500 mt-1">新規プラン作成・編集・公開切替</div>
                </a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>