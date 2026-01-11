<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Coach extends Model
{
    protected $fillable = ['name', 'specialization'];

    public function trainings()
    {
        return $this->hasMany(Training::class);
    }
}
