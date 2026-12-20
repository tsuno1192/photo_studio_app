<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            撮影プランの新規作成
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('studio.plans.store') }}" class="space-y-5">
                    @csrf
                    @include('studio.plans._form', ['plan' => null])

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('studio.plans.index') }}" class="text-sm text-gray-600 hover:underline">
                            戻る
                        </a>
                        <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-700">
                            作成する
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>