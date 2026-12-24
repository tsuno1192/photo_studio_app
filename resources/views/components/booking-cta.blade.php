@props([
    'align' => 'center', // 'center' | 'start'
    'size' => 'lg',      // 'md' | 'lg'
])

@php
    $alignClass = $align === 'start' ? 'justify-start' : 'justify-center';
    $btnSizeClass = $size === 'md'
        ? 'px-5 py-2.5 text-sm rounded-lg'
        : 'px-8 py-4 text-base rounded-xl';
@endphp

<div class="flex flex-col sm:flex-row items-center {{ $alignClass }} gap-4">
    @if (Route::has('bookings.create'))
        <a
            href="{{ route('bookings.create') }}"
            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 {{ $btnSizeClass }} bg-indigo-600 hover:bg-indigo-500 text-white font-semibold shadow-md transition focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2"
        >
            <span>新規予約を作成する</span>
        </a>
    @endif

    @if (Route::has('plans.index'))
        <a
            href="{{ route('plans.index') }}"
            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 {{ $btnSizeClass }} bg-white hover:bg-gray-50 text-gray-900 font-semibold border border-gray-300 shadow-sm transition focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2"
        >
            <span>プラン一覧を見る</span>
        </a>
    @endif
</div>