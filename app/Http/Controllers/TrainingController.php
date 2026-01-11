<?php

namespace App\Http\Controllers;

use App\Models\Training;
use App\Models\Coach;
use App\Models\Player;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function index()
    {
        // Загружаем тренировки вместе с тренером и игроками (чтобы не делать кучу запросов)
        $trainings = Training::with(['coach', 'players'])->orderBy('start_time', 'desc')->paginate(10);
        
        // Нам нужны списки для модального окна создания
        $coaches = Coach::all();
        $players = Player::where('is_injured', false)->get(); // Травмированные не тренируются? (по желанию можно убрать where)

        return view('trainings.index', compact('trainings', 'coaches', 'players'));
    }

    public function create()
    {
        $coaches = Coach::all();
        $players = Player::all();
        return view('trainings.create', compact('coaches', 'players'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'start_time' => 'required|date',
            'coach_id' => 'required|exists:coaches,id',
            'players' => 'array', // Массив ID игроков
            'players.*' => 'exists:players,id'
        ]);

        $training = Training::create([
            'type' => $validated['type'],
            'start_time' => $validated['start_time'],
            'coach_id' => $validated['coach_id'],
        ]);

        // Прикрепляем игроков к тренировке
        if ($request->has('players')) {
            $training->players()->attach($request->players);
        }

        return redirect()->route('trainings.index')->with('success', 'Тренировка назначена!');
    }

    public function edit(Training $training)
    {
        $coaches = Coach::all();
        $players = Player::all();
        return view('trainings.edit', compact('training', 'coaches', 'players'));
    }

    public function update(Request $request, Training $training)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'start_time' => 'required|date',
            'coach_id' => 'required|exists:coaches,id',
            'players' => 'array'
        ]);

        $training->update([
            'type' => $validated['type'],
            'start_time' => $validated['start_time'],
            'coach_id' => $validated['coach_id'],
        ]);

        // Синхронизируем игроков (удаляет старых, добавляет новых)
        $training->players()->sync($request->input('players', []));

        return redirect()->route('trainings.index')->with('success', 'Данные тренировки обновлены');
    }

    public function destroy(Training $training)
    {
        $training->delete();
        return redirect()->route('trainings.index')->with('success', 'Тренировка отменена');
    }
}