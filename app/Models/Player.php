<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Player extends Model
{
    protected $fillable = ['name', 'position', 'age', 'is_injured', 'stats'];

    // Кастинг поля stats, чтобы Лара сама перегоняла JSON в массив и обратно
    protected $casts = [
        'stats' => 'array',
        'is_injured' => 'boolean',
    ];

    // Связь: Игрок ходит на тренировки
    public function trainings()
    {
        return $this->belongsToMany(Training::class);
    }
}
