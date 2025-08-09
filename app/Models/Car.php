<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'name',
        'bin_num',
        'damage',
        'mileage',
    ];
    // App\Models\Car.php
    public function images()
    {
        return $this->hasMany(Image::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($car) {
            $car->images()->delete();
        });
    }

}
