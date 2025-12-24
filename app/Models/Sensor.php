<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sensor extends Model
{
    protected $fillable = [
        'lokasi',
        'tinggi_air',
        'curah_hujan',
        'kelembapan_tanah',
        'status'
    ];
}