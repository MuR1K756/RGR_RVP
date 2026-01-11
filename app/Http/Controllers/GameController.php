<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        // Сортируем по start_time
        $games = Game::orderBy('start_time', 'desc')->paginate(10);
        return view('games.index', compact('games'));
    }

    public function create()
    {
        return view('games.create');
    }

    public function store(Request $request)
    {
        // ВАЖНО: Валидируем поле start_time, а не game_date
        $validated = $request->validate([
            'opponent' => 'required|string|max:255',
            'start_time' => 'required|date', 
            'location' => 'required|string|max:255',
            'result' => 'nullable|string|max:20',
        ]);

        Game::create([
            'opponent' => $validated['opponent'],
            'start_time' => $validated['start_time'], // ВОТ ЗДЕСЬ БЫЛА ОШИБКА
            'location' => $validated['location'],
            'result' => $validated['result'],
        ]);

        return redirect()->route('games.index')->with('success', 'Матч добавлен в календарь');
    }

    public function edit(Game $game)
    {
        return view('games.edit', compact('game'));
    }

    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'opponent' => 'required|string|max:255',
            'start_time' => 'required|date', // И ЗДЕСЬ ТОЖЕ
            'location' => 'required|string|max:255',
            'result' => 'nullable|string|max:20',
        ]);

        $game->update($validated);

        return redirect()->route('games.index')->with('success', 'Информация о матче обновлена');
    }

    public function destroy(Game $game)
    {
        $game->delete();
        return redirect()->route('games.index')->with('success', 'Матч удален');
    }
}