<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-red-500 leading-tight uppercase tracking-widest bg-black p-4 border-b border-red-900">
            Журнал Тренировок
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
                                <h3 class="text-3xl font-black text-white uppercase tracking-tighter">Расписание</h3>
                                <p class="text-red-500 text-xs mt-1 tracking-widest">TRAINING SCHEDULE</p>
                            </div>
                            <button @click="open = true" class="mt-4 md:mt-0 bg-red-800 hover:bg-red-700 text-white font-bold py-3 px-8 rounded shadow-[0_0_15px_rgba(185,28,28,0.4)] transition duration-300 uppercase tracking-widest text-xs border border-red-600">
                                + Назначить
                            </button>
                        </div>

                        @if($trainings->isEmpty())
                            <div class="text-center py-20 bg-black rounded border border-red-900/30">
                                <p class="text-gray-500 text-xl font-bold uppercase">Тренировок нет</p>
                            </div>
                        @else
                            <div class="overflow-x-auto border border-red-900 rounded">
                                <table class="min-w-full divide-y divide-red-900">
                                    <thead class="bg-red-950">
                                        <tr>
                                            <th class="px-6 py-4 text-left text-xs font-black text-red-500 uppercase tracking-widest">Дата</th>
                                            <th class="px-6 py-4 text-left text-xs font-black text-red-500 uppercase tracking-widest">Тип</th>
                                            <th class="px-6 py-4 text-left text-xs font-black text-red-500 uppercase tracking-widest">Тренер</th>
                                            <th class="px-6 py-4 text-center text-xs font-black text-red-500 uppercase tracking-widest">Участники</th>
                                            <th class="px-6 py-4 text-right text-xs font-black text-red-500 uppercase tracking-widest">Действия</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-black divide-y divide-red-900/40">
                                        @foreach($trainings as $training)
                                        <tr class="hover:bg-gray-900 transition duration-150">
                                            <td class="px-6 py-5 whitespace-nowrap text-white font-bold">
                                                {{ $training->start_time->format('d.m.Y H:i') }}
                                            </td>
                                            <td class="px-6 py-5 whitespace-nowrap text-gray-400">
                                                {{ $training->type }}
                                            </td>
                                            <td class="px-6 py-5 whitespace-nowrap text-red-400">
                                                {{ $training->coach->name ?? 'Без тренера' }}
                                            </td>
                                            <td class="px-6 py-5 whitespace-nowrap text-center text-white">
                                                <span class="bg-gray-800 px-3 py-1 rounded-full text-xs border border-gray-600">
                                                    {{ $training->players->count() }} чел.
                                                </span>
                                            </td>
                                            <td class="px-6 py-5 whitespace-nowrap text-right text-sm font-medium">
                                                <div class="flex justify-end space-x-3">
                                                    <a href="{{ route('trainings.edit', $training) }}" class="text-gray-500 hover:text-white uppercase text-xs border border-gray-700 hover:border-white px-3 py-1 rounded transition">Ред.</a>
                                                    <form action="{{ route('trainings.destroy', $training) }}" method="POST" class="inline">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="text-red-700 hover:text-red-500 uppercase text-xs border border-red-900 hover:border-red-500 px-3 py-1 rounded transition" onclick="return confirm('Отменить?')">Уд.</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-6">{{ $trainings->links() }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- МОДАЛКА СОЗДАНИЯ --}}
        <div x-show="open" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" x-transition.opacity>
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" @click="open = false"><div class="absolute inset-0 bg-black opacity-95"></div></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

                <div class="inline-block align-bottom bg-gray-900 rounded-lg text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-red-800">
                    <form action="{{ route('trainings.store') }}" method="POST">
                        @csrf
                        <div class="bg-red-950 px-4 py-4 flex justify-between items-center border-b border-red-900">
                            <h3 class="text-lg font-black text-red-500 uppercase">Новая Тренировка</h3>
                            <button type="button" @click="open = false" class="text-red-800 hover:text-red-500 text-2xl font-bold">&times;</button>
                        </div>
                        <div class="bg-black px-6 py-6 grid gap-6">
                            
                            {{-- Дата и Время --}}
                            <div>
                                <label class="block text-red-600 text-xs font-bold uppercase mb-2">Дата и Время</label>
                                <input type="datetime-local" name="start_time" class="bg-gray-900 border border-red-900 text-white text-sm rounded block w-full p-3 focus:ring-red-600" required>
                            </div>

                            {{-- Тип --}}
                            <div>
                                <label class="block text-red-600 text-xs font-bold uppercase mb-2">Тип тренировки</label>
                                <input type="text" name="type" class="bg-gray-900 border border-red-900 text-white text-sm rounded block w-full p-3 focus:ring-red-600" placeholder="Силовая, Тактика..." required>
                            </div>

                            {{-- Тренер --}}
                            <div>
                                <label class="block text-red-600 text-xs font-bold uppercase mb-2">Тренер</label>
                                <select name="coach_id" class="bg-gray-900 border border-red-900 text-white text-sm rounded block w-full p-3 focus:ring-red-600">
                                    @foreach($coaches as $coach)
                                        <option value="{{ $coach->id }}">{{ $coach->name }} ({{ $coach->specialization }})</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Список игроков (Чекбоксы) --}}
                            <div>
                                <label class="block text-red-600 text-xs font-bold uppercase mb-2">Участники</label>
                                <div class="bg-gray-900 border border-red-900 rounded p-3 max-h-40 overflow-y-auto">
                                    @foreach($players as $player)
                                        <label class="flex items-center mb-2 cursor-pointer hover:bg-gray-800 p-1 rounded">
                                            <input type="checkbox" name="players[]" value="{{ $player->id }}" class="rounded bg-black border-red-800 text-red-600 focus:ring-red-600 h-4 w-4">
                                            <span class="ml-3 text-sm text-gray-300">{{ $player->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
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