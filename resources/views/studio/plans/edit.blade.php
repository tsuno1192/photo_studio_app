<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            撮影プランの編集：{{ $plan->title }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('studio.plans.update', $plan) }}" class="space-y-5">
                    @csrf
                    @method('PUT')
                    @include('studio.plans._form', ['plan' => $plan])

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('studio.plans.index') }}" class="text-sm text-gray-600 hover:underline">
                            戻る
                        </a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-500">
                            更新する
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>