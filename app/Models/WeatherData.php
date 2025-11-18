<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeatherData extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'weather_data';

    /**
     * The attributes that are mass assignable.
     *
     * This is a security feature. It's a whitelist of columns 
     * that you allow to be saved when using the `create()` method.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'city',
        'temperature',
        'humidity',
        'weather_conditions',
    ];
}