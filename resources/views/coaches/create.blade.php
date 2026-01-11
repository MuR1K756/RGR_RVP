<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-red-500 leading-tight uppercase tracking-widest bg-black p-4 border-b border-red-900">
            Назначение Тренера
        </h2>
    </x-slot>

    <div class="py-12 bg-black min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 overflow-hidden shadow-2xl border border-red-900 rounded-lg">
                <div class="p-8 text-white">
                    
                    <form action="{{ route('coaches.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-6">
                            <label class="block text-red-500 text-xs font-bold uppercase mb-2">ФИО Тренера</label>
                            <input type="text" name="name" 
                                   class="bg-black border border-red-900 text-white text-sm rounded focus:ring-red-600 focus:border-red-600 block w-full p-4" placeholder="Имя Фамилия" required>
                        </div>

                        <div class="mb-8">
                            <label class="block text-red-500 text-xs font-bold uppercase mb-2">Специализация</label>
                            <input type="text" name="specialization" 
                                   class="bg-black border border-red-900 text-white text-sm rounded focus:ring-red-600 focus:border-red-600 block w-full p-4" placeholder="Главный тренер, Ассистент..." required>
                        </div>

                        <div class="flex items-center gap-4 border-t border-red-900 pt-6">
                            <button type="submit" 
                                    class="bg-red-800 hover:bg-red-600 text-white font-bold py-3 px-8 rounded shadow-[0_0_10px_rgba(220,38,38,0.5)] transition duration-300 uppercase tracking-widest text-xs border border-red-500">
                                Назначить
                            </button>
                            
                            <a href="{{ route('coaches.index') }}" 
                               class="text-gray-500 hover:text-white font-bold transition duration-200 uppercase text-xs tracking-widest border border-transparent hover:border-gray-500 px-4 py-3 rounded">
                                Отмена
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>