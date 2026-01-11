<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-200 leading-tight uppercase tracking-wide">
            Добавить Игрока
        </h2>
    </x-slot>

    {{-- Темный фон на весь экран --}}
    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Темная карточка --}}
            <div class="bg-gray-800 overflow-hidden shadow-2xl sm:rounded-lg border-t-4 border-red-900 border border-gray-700">
                <div class="p-8 text-white">
                    
                    <form action="{{ route('players.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-6">
                            <label class="block font-bold text-sm text-gray-400 mb-2">ФИО Игрока</label>
                            {{-- Темный инпут --}}
                            <input type="text" name="name" 
                                   class="bg-gray-900 border border-gray-600 text-white text-sm rounded-lg focus:ring-red-500 focus:border-red-500 block w-full p-3 transition" 
                                   placeholder="Введите имя..." required>
                        </div>

                        <div class="mb-6">
                            <label class="block font-bold text-sm text-gray-400 mb-2">Позиция</label>
                            <select name="position" 
                                    class="bg-gray-900 border border-gray-600 text-white text-sm rounded-lg focus:ring-red-500 focus:border-red-500 block w-full p-3 transition">
                                <option value="Нападающий">Нападающий</option>
                                <option value="Полузащитник">Полузащитник</option>
                                <option value="Защитник">Защитник</option>
                                <option value="Вратарь">Вратарь</option>
                            </select>
                        </div>

                        <div class="mb-6">
                            <label class="block font-bold text-sm text-gray-400 mb-2">Возраст</label>
                            <input type="number" name="age" 
                                   class="bg-gray-900 border border-gray-600 text-white text-sm rounded-lg focus:ring-red-500 focus:border-red-500 block w-full p-3 transition" 
                                   required>
                        </div>

                        <div class="mb-8 block">
                            <label class="inline-flex items-center cursor-pointer bg-gray-900 p-4 rounded-lg border border-gray-700 w-full hover:border-gray-500 transition">
                                <input type="checkbox" name="is_injured" 
                                       class="rounded bg-gray-700 border-gray-600 text-red-600 shadow-sm focus:ring-red-600 h-5 w-5">
                                <span class="ml-3 text-sm font-bold text-gray-300">Игрок травмирован</span>
                            </label>
                        </div>

                        <div class="flex items-center gap-4 border-t border-gray-700 pt-6">
                            <button type="submit" 
                                    class="bg-red-900 hover:bg-red-800 text-white font-bold py-3 px-8 rounded shadow-lg transition duration-300 uppercase tracking-widest text-xs border border-red-700">
                                СОХРАНИТЬ
                            </button>
                            
                            <a href="{{ route('players.index') }}" 
                               class="text-gray-500 hover:text-white font-bold transition duration-200 uppercase text-xs tracking-widest">
                                ОТМЕНА
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>