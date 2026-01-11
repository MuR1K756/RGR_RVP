<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-red-500 leading-tight uppercase tracking-widest bg-black p-4 border-b border-red-900">
            Управление Командой
        </h2>
    </x-slot>

    {{-- Alpine.js --}}
    <div x-data="{ open: false }">
        
        <div class="py-12 bg-black min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                {{-- БЛОК ОШИБОК (Красный) --}}
                @if ($errors->any())
                    <div class="bg-red-900 border border-red-500 text-white px-6 py-4 rounded shadow-lg mb-6">
                        <div class="font-bold text-lg mb-2">Ошибка сохранения:</div>
                        <ul class="list-disc list-inside text-sm text-red-200">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- БЛОК УСПЕХА (Зеленый) --}}
                @if(session('success'))
                    <div class="bg-gray-900 border border-green-600 text-green-400 px-6 py-4 rounded shadow-lg mb-6">
                        <span class="font-bold">УСПЕШНО:</span> {{ session('success') }}
                    </div>
                @endif

                {{-- ГЛАВНАЯ ТАБЛИЦА --}}
                <div class="bg-gray-900 overflow-hidden shadow-2xl shadow-red-900/20 sm:rounded-lg border border-red-900">
                    <div class="p-6">
                        
                        {{-- ВЕРХНЯЯ ЧАСТЬ: Заголовок, ПОИСК, Кнопка --}}
                        <div class="flex flex-col md:flex-row justify-between items-center mb-6 pb-6 border-b border-red-900 gap-6">
                            
                            {{-- Заголовок (Слева) --}}
                            <div class="text-center md:text-left shrink-0">
                                <h3 class="text-3xl font-black text-white uppercase tracking-tighter">
                                    Состав
                                </h3>
                                <p class="text-red-500 text-xs mt-1 tracking-widest">ACTIVE ROSTER</p>
                            </div>

                            {{-- ФОРМА ПОИСКА (По центру, растягивается) --}}
                            <form action="{{ route('players.index') }}" method="GET" class="w-full md:max-w-lg flex-grow">
                                <div class="relative group">
                                    {{-- Поле ввода --}}
                                    <input type="text" name="search" value="{{ request('search') }}" 
                                           class="w-full bg-black border border-red-900 text-white text-sm rounded-full py-3 pl-5 pr-14 focus:ring-2 focus:ring-red-600 focus:border-red-600 placeholder-gray-600 transition-all shadow-[0_0_10px_rgba(153,27,27,0.2)] focus:shadow-[0_0_15px_rgba(220,38,38,0.4)]"
                                           placeholder="Найти игрока...">
                                    
                                    {{-- Кнопка GO (Внутри поля) --}}
                                    <button type="submit" class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-red-900 hover:bg-red-700 text-white text-xs font-bold py-1.5 px-3 rounded-full transition duration-200">
                                        GO
                                    </button>
                                </div>
                            </form>
                            
                            {{-- Кнопка Добавить (Справа) --}}
                            <button type="button" 
                                    @click="open = true" 
                                    class="shrink-0 bg-red-800 hover:bg-red-700 text-white font-bold py-3 px-6 rounded shadow-[0_0_15px_rgba(185,28,28,0.4)] transition duration-300 uppercase tracking-widest text-xs border border-red-600 whitespace-nowrap">
                                + Добавить Игрока
                            </button>
                        </div>

                        {{-- Логика таблицы --}}
                        @if($players->isEmpty())
                            <div class="text-center py-20 bg-black rounded border border-red-900/30">
                                <p class="text-gray-500 text-xl font-bold uppercase">
                                    @if(request('search'))
                                        Ничего не найдено
                                    @else
                                        Список пуст
                                    @endif
                                </p>
                            </div>
                        @else
                            <div class="overflow-x-auto border border-red-900 rounded">
                                <table class="min-w-full divide-y divide-red-900">
                                    <thead class="bg-red-950">
                                        <tr>
                                            <th class="px-6 py-4 text-left text-xs font-black text-red-500 uppercase tracking-widest">Имя</th>
                                            <th class="px-6 py-4 text-left text-xs font-black text-red-500 uppercase tracking-widest">Позиция</th>
                                            <th class="px-6 py-4 text-left text-xs font-black text-red-500 uppercase tracking-widest">Возраст</th>
                                            <th class="px-6 py-4 text-left text-xs font-black text-red-500 uppercase tracking-widest">Статус</th>
                                            <th class="px-6 py-4 text-right text-xs font-black text-red-500 uppercase tracking-widest">Действия</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-black divide-y divide-red-900/40">
                                        @foreach($players as $player)
                                        <tr class="hover:bg-gray-900 transition duration-150 group">
                                            <td class="px-6 py-5 whitespace-nowrap text-base font-bold text-gray-200 group-hover:text-white">
                                                {{ $player->name }}
                                            </td>
                                            <td class="px-6 py-5 whitespace-nowrap text-sm text-gray-400 font-mono">
                                                {{ $player->position }}
                                            </td>
                                            <td class="px-6 py-5 whitespace-nowrap text-sm text-gray-400 font-mono">
                                                {{ $player->age }}
                                            </td>
                                            <td class="px-6 py-5 whitespace-nowrap">
                                                @if($player->is_injured)
                                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded bg-red-950 text-red-500 border border-red-800">
                                                        ТРАВМА
                                                    </span>
                                                @else
                                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded bg-gray-800 text-green-500 border border-green-900">
                                                        АКТИВЕН
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-5 whitespace-nowrap text-right text-sm font-medium">
                                                <div class="flex justify-end space-x-3">
                                                    <a href="{{ route('players.edit', $player) }}" class="text-gray-500 hover:text-white uppercase text-xs border border-gray-700 hover:border-white px-3 py-1 rounded transition">
                                                        Ред.
                                                    </a>
                                                    <form action="{{ route('players.destroy', $player) }}" method="POST" class="inline">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="text-red-700 hover:text-red-500 uppercase text-xs border border-red-900 hover:border-red-500 px-3 py-1 rounded transition" onclick="return confirm('Удалить?')">
                                                            Уд.
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-6">
                                {{ $players->links() }}
                            </div>
                        @endif
                        {{-- Конец логики таблицы --}}
                        
                    </div>
                </div>
            </div>
        </div>

        {{-- === МОДАЛЬНОЕ ОКНО === --}}
        <div x-show="open" 
             style="display: none;" 
             class="fixed inset-0 z-50 overflow-y-auto"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                
                <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="open = false">
                    <div class="absolute inset-0 bg-black opacity-95"></div>
                </div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-gray-900 rounded-lg text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-red-800">
                    
                    {{-- ФОРМА --}}
                    <form action="{{ route('players.store') }}" method="POST">
                        @csrf
                        
                        <div class="bg-red-950 px-4 py-4 flex justify-between items-center border-b border-red-900">
                            <h3 class="text-lg leading-6 font-black text-red-500 uppercase tracking-wider">
                                Новый контракт
                            </h3>
                            <button type="button" @click="open = false" class="text-red-800 hover:text-red-500 text-2xl font-bold">
                                &times;
                            </button>
                        </div>

                        <div class="bg-black px-6 py-6">
                            <div class="grid gap-6">
                                <div>
                                    <label class="block text-red-600 text-xs font-bold uppercase mb-2">ФИО Игрока</label>
                                    <input type="text" name="name" class="bg-gray-900 border border-red-900 text-white text-sm rounded focus:ring-red-600 focus:border-red-600 block w-full p-3 placeholder-gray-700" placeholder="Фамилия Имя" required>
                                </div>

                                <div>
                                    <label class="block text-red-600 text-xs font-bold uppercase mb-2">Позиция</label>
                                    <select name="position" class="bg-gray-900 border border-red-900 text-white text-sm rounded focus:ring-red-600 focus:border-red-600 block w-full p-3">
                                        <option value="Нападающий">Нападающий</option>
                                        <option value="Полузащитник">Полузащитник</option>
                                        <option value="Защитник">Защитник</option>
                                        <option value="Вратарь">Вратарь</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-red-600 text-xs font-bold uppercase mb-2">Возраст</label>
                                    <input type="number" name="age" class="bg-gray-900 border border-red-900 text-white text-sm rounded focus:ring-red-600 focus:border-red-600 block w-full p-3 placeholder-gray-700" required>
                                </div>

                                <div>
                                    <label class="inline-flex items-center cursor-pointer bg-gray-900 px-4 py-3 rounded border border-red-900/50 w-full hover:border-red-900 transition">
                                        <input type="checkbox" name="is_injured" class="rounded bg-black border-red-800 text-red-600 focus:ring-red-600 h-5 w-5">
                                        <span class="ml-3 text-sm font-bold text-gray-400 uppercase">Статус: Травма</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- КНОПКИ ФОРМЫ --}}
                        <div class="bg-gray-900 px-6 py-4 flex flex-row-reverse gap-3 border-t border-red-900">
                            <button type="submit" class="w-full inline-flex justify-center rounded border border-transparent shadow-md px-4 py-2 bg-red-800 text-base font-bold text-white hover:bg-red-700 focus:outline-none transition uppercase tracking-widest sm:w-auto sm:text-xs">
                                Сохранить
                            </button>
                            <button type="button" @click="open = false" class="mt-3 w-full inline-flex justify-center rounded border border-gray-700 px-4 py-2 bg-transparent text-base font-bold text-gray-500 hover:text-white hover:border-gray-500 focus:outline-none transition uppercase tracking-widest sm:mt-0 sm:w-auto sm:text-xs">
                                Отмена
                            </button>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
        {{-- Конец модального окна --}}

    </div>
    {{-- Конец Alpine --}}
</x-app-layout>