<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    protected $fillable = ['start_time', 'type', 'coach_id'];

    protected $casts = [
        'start_time' => 'datetime',
    ];

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function players()
    {
        return $this->belongsToMany(Player::class);
    }
}
