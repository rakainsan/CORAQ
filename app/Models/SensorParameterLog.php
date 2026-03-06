<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SensorParameterLog extends Model
{
    protected $fillable = [
        'parameter_id',
        'value',
        'status'
    ];

    public function parameter()
    {
        return $this->belongsTo(SensorParameter::class, 'parameter_id');
    }
}
