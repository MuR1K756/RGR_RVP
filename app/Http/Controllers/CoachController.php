<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use Illuminate\Http\Request;

class CoachController extends Controller
{
    // Список тренеров
    public function index()
    {
        $coaches = Coach::orderBy('id', 'desc')->paginate(10);
        return view('coaches.index', compact('coaches'));
    }

    // Страница создания (если вдруг нужна отдельная)
    public function create()
    {
        return view('coaches.create');
    }

    // Сохранение (Create)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255', // Например: Главный, Физподготовка...
        ]);

        Coach::create($validated);

        return redirect()->route('coaches.index')->with('success', 'Тренер назначен!');
    }

    // Страница редактирования
    public function edit(Coach $coach)
    {
        return view('coaches.edit', compact('coach'));
    }

    // Обновление (Update)
    public function update(Request $request, Coach $coach)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
        ]);

        $coach->update($validated);

        return redirect()->route('coaches.index')->with('success', 'Данные тренера обновлены');
    }

    // Удаление
    public function destroy(Coach $coach)
    {
        $coach->delete();
        return redirect()->route('coaches.index')->with('success', 'Тренер уволен');
    }
}