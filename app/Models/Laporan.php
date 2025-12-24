<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $fillable = [
        'user_id',
        'lokasi_sensor_id',
        'ketinggian_air',
        'status_risiko',
        'deskripsi',
        'foto_bukti'
    ];
        // Relasi ke User
        public function user()
        {
            return $this->belongsTo(User::class);
        }
    
        // Relasi ke LokasiSensor
        public function lokasiSensor()
        {
            return $this->belongsTo(LokasiSensor::class);
        }
}