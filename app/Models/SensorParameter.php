<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SensorParameter extends Model
{
    protected $fillable = [
        'sensor_id',
        'parameter_nama',
        'unit'
    ];

    public function sensor()
    {
        return $this->belongsTo(Sensor::class);
    }

    public function logs()
    {
        return $this->hasMany(SensorParameterLog::class, 'parameter_id');
    }
}
