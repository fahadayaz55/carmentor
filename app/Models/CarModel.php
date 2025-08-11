<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarModel extends Model
{
    protected $fillable = ['make_id', 'name', 'year_start', 'year_end'];

    public function make()
    {
        return $this->belongsTo(CarMake::class);
    }

    public function cars()
    {
        return $this->hasMany(Car::class);
    }
}