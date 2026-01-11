<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-red-500 leading-tight uppercase tracking-widest bg-black p-4 border-b border-red-900">
            Редактирование Матча
        </h2>
    </x-slot>

    <div class="py-12 bg-black min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- БЛОК ОШИБОК (Чтобы видеть, если что-то не так) --}}
            @if ($errors->any())
                <div class="bg-red-900 border border-red-500 text-white px-6 py-4 rounded shadow-lg mb-6">
                    <ul class="list-disc list-inside text-sm text-red-200">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-gray-900 overflow-hidden shadow-2xl border border-red-900 rounded-lg">
                <div class="p-8 text-white">
                    
                    <form action="{{ route('games.update', $game) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid gap-6 mb-8">
                            {{-- Соперник --}}
                            <div>
                                <label class="block text-red-500 text-xs font-bold uppercase mb-2">Соперник</label>
                                <input type="text" name="opponent" value="{{ $game->opponent }}"
                                       class="bg-black border border-red-900 text-white text-sm rounded focus:ring-red-600 block w-full p-4" required>
                            </div>

                            {{-- Дата и Время (ИСПРАВЛЕНО НА start_time) --}}
                            <div>
                                <label class="block text-red-500 text-xs font-bold uppercase mb-2">Дата и Время</label>
                                <input type="datetime-local" name="start_time" 
                                       value="{{ $game->start_time ? $game->start_time->format('Y-m-d\TH:i') : '' }}"
                                       class="bg-black border border-red-900 text-white text-sm rounded focus:ring-red-600 block w-full p-4" required>
                            </div>

                            {{-- Место --}}
                            <div>
                                <label class="block text-red-500 text-xs font-bold uppercase mb-2">Место проведения</label>
                                <input type="text" name="location" value="{{ $game->location }}"
                                       class="bg-black border border-red-900 text-white text-sm rounded focus:ring-red-600 block w-full p-4" required>
                            </div>

                            {{-- Результат --}}
                            <div>
                                <label class="block text-red-500 text-xs font-bold uppercase mb-2">Результат матча</label>
                                <input type="text" name="result" value="{{ $game->result }}"
                                       class="bg-black border border-red-900 text-white text-sm rounded focus:ring-red-600 block w-full p-4" placeholder="Например: 3:0">
                                <p class="text-xs text-gray-500 mt-1">Оставьте пустым, если матч еще не состоялся.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 border-t border-red-900 pt-6">
                            <button type="submit" class="bg-red-800 hover:bg-red-600 text-white font-bold py-3 px-8 rounded shadow transition duration-300 uppercase tracking-widest text-xs border border-red-500">
                                Обновить
                            </button>
                            <a href="{{ route('games.index') }}" class="text-gray-500 hover:text-white font-bold transition duration-200 uppercase text-xs tracking-widest border border-transparent hover:border-gray-500 px-4 py-3 rounded">
                                Отмена
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>