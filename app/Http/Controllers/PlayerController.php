<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    // Список игроков + ПОИСК
    public function index(Request $request)
    {
        $query = Player::query();

        // Поиск по имени или позиции (используем ilike для PostgreSQL для нечувствительности к регистру)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('position', 'ilike', "%{$search}%");
            });
        }

        // Сортировка: новые сверху
        $players = $query->orderBy('id', 'desc')->paginate(10);

        return view('players.index', compact('players'));
    }

    public function create()
    {
        return view('players.create');
    }

    // Сохранение (с русскими ошибками)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string',
            'age' => 'required|integer|min:16|max:50',
        ], [
            // ПЕРЕВОД ОШИБОК
            'name.required' => 'Поле "ФИО Игрока" обязательно.',
            'position.required' => 'Выберите позицию игрока.',
            'age.required' => 'Укажите возраст.',
            'age.min' => 'Игрок слишком молод (минимум 16 лет).',
            'age.max' => 'Игрок слишком стар (максимум 50 лет).',
        ]);

        $validated['is_injured'] = $request->has('is_injured');

        Player::create($validated);

        return redirect()->route('players.index')->with('success', 'Игрок успешно подписан!');
    }

    public function edit(Player $player)
    {
        return view('players.edit', compact('player'));
    }

    // Обновление (с русскими ошибками)
    public function update(Request $request, Player $player)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string',
            'age' => 'required|integer|min:16|max:50',
        ], [
            'name.required' => 'Поле "ФИО Игрока" обязательно.',
            'position.required' => 'Выберите позицию.',
            'age.required' => 'Укажите возраст.',
        ]);

        $validated['is_injured'] = $request->has('is_injured');

        $player->update($validated);

        return redirect()->route('players.index')->with('success', 'Данные игрока обновлены');
    }

    public function destroy(Player $player)
    {
        $player->delete();
        return redirect()->route('players.index')->with('success', 'Игрок отчислен');
    }
}