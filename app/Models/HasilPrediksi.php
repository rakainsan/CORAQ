<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilPrediksi extends Model
{
    protected $fillable = ['user_id', 'waktu', 'volume', 'status_anomali'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
