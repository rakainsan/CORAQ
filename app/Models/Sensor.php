<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sensor extends Model
{
    protected $fillable = ['nama', 'type', 'bak', 'user_id']; // sesuaikan dengan kolom DB dan Controller

    public function readings()
    {
        return $this->hasMany(SensorReading::class);
    }

    public function parameters()
    {
        return $this->hasMany(SensorParameter::class);
    }
}