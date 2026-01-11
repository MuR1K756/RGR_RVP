<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-red-500 leading-tight uppercase tracking-widest bg-black p-4 border-b border-red-900">
            Календарь Матчей
        </h2>
    </x-slot>

    <div x-data="{ open: false }">
        
        <div class="py-12 bg-black min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                @if ($errors->any())
                    <div class="bg-red-900 border border-red-500 text-white px-6 py-4 rounded shadow-lg mb-6">
                        <div class="font-bold">Ошибка:</div>
                        <ul class="list-disc list-inside text-sm text-red-200">
                            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="bg-gray-900 border border-green-600 text-green-400 px-6 py-4 rounded shadow-lg mb-6">
                        <span class="font-bold">УСПЕШНО:</span> {{ session('success') }}
                    </div>
                @endif

                <div class="bg-gray-900 overflow-hidden shadow-2xl border border-red-900 rounded-lg">
                    <div class="p-6">
                        
                        <div class="flex flex-col md:flex-row justify-between items-center mb-6 pb-6 border-b border-red-900">
                            <div>
                                <h3 class="text-3xl font-black text-white uppercase tracking-tighter">Игры</h3>
                                <p class="text-red-500 text-xs mt-1 tracking-widest">MATCH SCHEDULE</p>
                            </div>
                            <button @click="open = true" class="mt-4 md:mt-0 bg-red-800 hover:bg-red-700 text-white font-bold py-3 px-8 rounded shadow-[0_0_15px_rgba(185,28,28,0.4)] transition duration-300 uppercase tracking-widest text-xs border border-red-600">
                                + Добавить Матч
                            </button>
                        </div>

                        @if($games->isEmpty())
                            <div class="text-center py-20 bg-black rounded border border-red-900/30">
                                <p class="text-gray-500 text-xl font-bold uppercase">Матчей не запланировано</p>
                            </div>
                        @else
                            <div class="overflow-x-auto border border-red-900 rounded">
                                <table class="min-w-full divide-y divide-red-900">
                                    <thead class="bg-red-950">
                                        <tr>
                                            <th class="px-6 py-4 text-left text-xs font-black text-red-500 uppercase tracking-widest">Дата</th>
                                            <th class="px-6 py-4 text-left text-xs font-black text-red-500 uppercase tracking-widest">Соперник</th>
                                            <th class="px-6 py-4 text-left text-xs font-black text-red-500 uppercase tracking-widest">Место</th>
                                            <th class="px-6 py-4 text-center text-xs font-black text-red-500 uppercase tracking-widest">Результат</th>
                                            <th class="px-6 py-4 text-right text-xs font-black text-red-500 uppercase tracking-widest">Действия</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-black divide-y divide-red-900/40">
                                        @foreach($games as $game)
                                        <tr class="hover:bg-gray-900 transition duration-150 group">
                                            <td class="px-6 py-5 whitespace-nowrap text-white font-bold font-mono">
                                                {{ $game->start_time ? $game->start_time->format('d.m.Y H:i') : 'Время не указано' }}
                                            </td>
                                            <td class="px-6 py-5 whitespace-nowrap text-lg font-black text-gray-200 group-hover:text-red-500 transition">
                                                VS {{ $game->opponent }}
                                            </td>
                                            <td class="px-6 py-5 whitespace-nowrap text-sm text-gray-400">
                                                {{ $game->location }}
                                            </td>
                                            <td class="px-6 py-5 whitespace-nowrap text-center">
                                                @if($game->result)
                                                    <span class="px-4 py-2 inline-flex text-lg font-black rounded bg-gray-800 text-white border border-gray-600">
                                                        {{ $game->result }}
                                                    </span>
                                                @else
                                                    <span class="px-3 py-1 inline-flex text-xs font-bold rounded bg-red-950 text-red-500 border border-red-900">
                                                        ОЖИДАЕТСЯ
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-5 whitespace-nowrap text-right text-sm font-medium">
                                                <div class="flex justify-end space-x-3">
                                                    <a href="{{ route('games.edit', $game) }}" class="text-gray-500 hover:text-white uppercase text-xs border border-gray-700 hover:border-white px-3 py-1 rounded transition">Ред.</a>
                                                    <form action="{{ route('games.destroy', $game) }}" method="POST" class="inline">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="text-red-700 hover:text-red-500 uppercase text-xs border border-red-900 hover:border-red-500 px-3 py-1 rounded transition" onclick="return confirm('Удалить матч?')">Уд.</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-6">{{ $games->links() }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- МОДАЛКА --}}
        <div x-show="open" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" x-transition.opacity>
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" @click="open = false"><div class="absolute inset-0 bg-black opacity-95"></div></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

                <div class="inline-block align-bottom bg-gray-900 rounded-lg text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-red-800">
                    <form action="{{ route('games.store') }}" method="POST">
                        @csrf
                        <div class="bg-red-950 px-4 py-4 flex justify-between items-center border-b border-red-900">
                            <h3 class="text-lg font-black text-red-500 uppercase">Новый Матч</h3>
                            <button type="button" @click="open = false" class="text-red-800 hover:text-red-500 text-2xl font-bold">&times;</button>
                        </div>
                        <div class="bg-black px-6 py-6 grid gap-6">
                            
                            <div>
                                <label class="block text-red-600 text-xs font-bold uppercase mb-2">Соперник</label>
                                <input type="text" name="opponent" class="bg-gray-900 border border-red-900 text-white text-sm rounded focus:ring-red-600 block w-full p-3" placeholder="Название команды" required>
                            </div>
                            
                            {{-- ВАЖНО: ЗДЕСЬ ИМЯ start_time --}}
                            <div>
                                <label class="block text-red-600 text-xs font-bold uppercase mb-2">Дата и Время</label>
                                <input type="datetime-local" name="start_time" class="bg-gray-900 border border-red-900 text-white text-sm rounded focus:ring-red-600 block w-full p-3" required>
                            </div>
                            
                            <div>
                                <label class="block text-red-600 text-xs font-bold uppercase mb-2">Место проведения</label>
                                <input type="text" name="location" class="bg-gray-900 border border-red-900 text-white text-sm rounded focus:ring-red-600 block w-full p-3" placeholder="Стадион..." required>
                            </div>
                            
                            <div>
                                <label class="block text-gray-500 text-xs font-bold uppercase mb-2">Счет (Если сыграно)</label>
                                <input type="text" name="result" class="bg-gray-900 border border-gray-700 text-white text-sm rounded focus:ring-red-600 block w-full p-3" placeholder="Например: 2:1">
                            </div>
                        </div>
                        <div class="bg-gray-900 px-6 py-4 flex flex-row-reverse gap-3 border-t border-red-900">
                            <button type="submit" class="w-full justify-center rounded bg-red-800 px-4 py-2 text-white font-bold hover:bg-red-700 transition uppercase text-xs">Сохранить</button>
                            <button type="button" @click="open = false" class="mt-3 w-full justify-center rounded border border-gray-700 px-4 py-2 text-gray-500 font-bold hover:text-white transition uppercase text-xs sm:mt-0">Отмена</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>