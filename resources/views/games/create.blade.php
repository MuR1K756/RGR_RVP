<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-red-500 leading-tight uppercase tracking-widest bg-black p-4 border-b border-red-900">
            Новый Матч
        </h2>
    </x-slot>

    <div class="py-12 bg-black min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 overflow-hidden shadow-2xl border border-red-900 rounded-lg">
                <div class="p-8 text-white">
                    <form action="{{ route('games.store') }}" method="POST">
                        @csrf
                        {{-- (Поля те же, что в модалке, только без оформления модалки) --}}
                        {{-- Для краткости: используй код из модалки index.blade.php, если понадобится отдельная страница --}}
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>