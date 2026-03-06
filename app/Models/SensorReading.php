<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SensorReading extends Model
{
    protected $fillable = [
        'sensor_id',
        'value',
        'is_anomaly'
    ];

    public function sensor()
    {
        return $this->belongsTo(Sensor::class);
    }
}
