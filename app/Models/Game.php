<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    // Разрешаем заполнять start_time
    protected $fillable = ['opponent', 'start_time', 'location', 'result'];

    protected $casts = [
        'start_time' => 'datetime',
    ];
}