<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiSensor extends Model
{
    protected $fillable = [
        'nama_lokasi',
        'kecamatan',
        'deskripsi'
    ];
}