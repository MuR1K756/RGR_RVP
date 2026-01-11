<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-red-500 leading-tight uppercase tracking-widest bg-black p-4 border-b border-red-900">
            Редактирование Тренировки
        </h2>
    </x-slot>

    <div class="py-12 bg-black min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 overflow-hidden shadow-2xl border border-red-900 rounded-lg">
                <div class="p-8 text-white">
                    
                    <form action="{{ route('trainings.update', $training) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid gap-6 mb-8">
                            {{-- Дата --}}
                            <div>
                                <label class="block text-red-500 text-xs font-bold uppercase mb-2">Дата и Время</label>
                                <input type="datetime-local" name="start_time" value="{{ $training->start_time->format('Y-m-d\TH:i') }}"
                                       class="bg-black border border-red-900 text-white text-sm rounded focus:ring-red-600 block w-full p-4" required>
                            </div>

                            {{-- Тип --}}
                            <div>
                                <label class="block text-red-500 text-xs font-bold uppercase mb-2">Тип</label>
                                <input type="text" name="type" value="{{ $training->type }}"
                                       class="bg-black border border-red-900 text-white text-sm rounded focus:ring-red-600 block w-full p-4" required>
                            </div>

                            {{-- Тренер --}}
                            <div>
                                <label class="block text-red-500 text-xs font-bold uppercase mb-2">Тренер</label>
                                <select name="coach_id" class="bg-black border border-red-900 text-white text-sm rounded focus:ring-red-600 block w-full p-4">
                                    @foreach($coaches as $coach)
                                        <option value="{{ $coach->id }}" {{ $training->coach_id == $coach->id ? 'selected' : '' }}>
                                            {{ $coach->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Игроки --}}
                            <div>
                                <label class="block text-red-500 text-xs font-bold uppercase mb-2">Участники</label>
                                <div class="bg-black border border-red-900 rounded p-4 max-h-60 overflow-y-auto grid grid-cols-1 md:grid-cols-2 gap-2">
                                    @foreach($players as $player)
                                        <label class="flex items-center cursor-pointer hover:bg-gray-900 p-2 rounded">
                                            {{-- Проверяем, есть ли игрок в этой тренировке --}}
                                            <input type="checkbox" name="players[]" value="{{ $player->id }}" 
                                                   class="rounded bg-gray-900 border-red-600 text-red-600 focus:ring-red-600 h-5 w-5"
                                                   {{ $training->players->contains($player->id) ? 'checked' : '' }}>
                                            <span class="ml-3 text-sm text-gray-300">{{ $player->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 border-t border-red-900 pt-6">
                            <button type="submit" class="bg-red-800 hover:bg-red-600 text-white font-bold py-3 px-8 rounded shadow transition duration-300 uppercase tracking-widest text-xs border border-red-500">
                                Обновить
                            </button>
                            <a href="{{ route('trainings.index') }}" class="text-gray-500 hover:text-white font-bold transition duration-200 uppercase text-xs tracking-widest border border-transparent hover:border-gray-500 px-4 py-3 rounded">
                                Отмена
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>